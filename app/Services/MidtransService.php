<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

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
}
