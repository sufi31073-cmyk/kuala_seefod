<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Generate Midtrans Snap Token for an Order
     */
    public function createSnapToken(Order $order)
    {
        // If snap token already exists and valid, return it
        if ($order->snap_token) {
            return $order->snap_token;
        }

        $items = [];
        foreach ($order->orderItems as $item) {
            $items[] = [
                'id' => 'MENU-' . $item->menu_id,
                'price' => (int) round($item->price),
                'quantity' => (int) $item->quantity,
                'name' => substr($item->menu->name ?? 'Menu', 0, 50),
            ];
        }

        // Add Tax if any
        if ($order->tax > 0) {
            $items[] = [
                'id' => 'TAX-PB1',
                'price' => (int) round($order->tax),
                'quantity' => 1,
                'name' => 'Pajak Restoran (PB1 10%)',
            ];
        }

        // Add Service Charge if any
        if ($order->service_charge > 0) {
            $items[] = [
                'id' => 'SVC-CHG',
                'price' => (int) round($order->service_charge),
                'quantity' => 1,
                'name' => 'Service Charge (5%)',
            ];
        }

        $customerName = $order->guest_name ?? ($order->user->name ?? 'Pelanggan');
        $customerPhone = $order->guest_phone ?? ($order->user->phone ?? '081234567890');
        $customerEmail = $order->user->email ?? 'customer@kualaseafood.com';

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) round($order->total),
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $customerName,
                'phone' => $customerPhone,
                'email' => $customerEmail,
            ],
            'callbacks' => [
                'finish' => url('/orders/track'),
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            return $snapToken;
        } catch (\Exception $e) {
            \Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check live transaction status via Midtrans API and sync local order/payment state.
     * Useful on localhost where webhooks cannot reach the app, or if a webhook was delayed.
     */
    public function checkAndSyncStatus(Order $order): Order
    {
        if ($order->payment_status === 'paid') {
            return $order;
        }

        try {
            $status = Transaction::status($order->order_number);
            if (is_object($status) && isset($status->transaction_status)) {
                $this->syncOrderStatus($order, $status);
                $order->refresh();
            }
        } catch (\Exception $e) {
            // 404 is normal when the customer has not chosen a payment channel in Snap yet.
            \Log::debug('Midtrans Status Check (' . $order->order_number . '): ' . $e->getMessage());
        }

        return $order;
    }

    /**
     * Map Midtrans transaction status payload onto Order and Payment models.
     */
    public function syncOrderStatus(Order $order, object $statusData): void
    {
        $transactionStatus = $statusData->transaction_status ?? null;
        $type = $statusData->payment_type ?? 'midtrans';
        $fraudStatus = $statusData->fraud_status ?? null;

        $paymentStatus = $order->payment_status;
        $orderStatus = $order->order_status;

        if ($transactionStatus === 'capture') {
            if ($type === 'credit_card') {
                if ($fraudStatus === 'challenge') {
                    $paymentStatus = 'unpaid';
                } else {
                    $paymentStatus = 'paid';
                }
            }
        } elseif ($transactionStatus === 'settlement') {
            $paymentStatus = 'paid';
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'unpaid';
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
            $paymentStatus = 'cancelled';
        }

        $order->update([
            'payment_status' => $paymentStatus,
            'order_status' => $orderStatus,
        ]);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_code' => 'MIDTRANS-' . ($statusData->transaction_id ?? $order->order_number),
                'payment_method' => 'midtrans_' . $type,
                'amount' => $order->total,
                'paid_at' => ($paymentStatus === 'paid') ? now() : null,
                'status' => ($paymentStatus === 'paid') ? 'confirmed' : 'pending',
                'notes' => 'Status Midtrans: ' . $transactionStatus,
            ]
        );
    }
}
