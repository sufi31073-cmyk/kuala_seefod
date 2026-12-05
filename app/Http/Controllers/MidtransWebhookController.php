<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            $notif = new Notification();

            $transactionStatus = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id; // ORD-20261004-xxx
            $fraudStatus = $notif->fraud_status;

            $order = Order::where('order_number', $orderId)->first();

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 444);
            }

            if ($transactionStatus == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        $order->update(['payment_status' => 'unpaid']);
                    } else {
                        $order->update(['payment_status' => 'paid', 'order_status' => 'processing']);
                    }
                }
            } else if ($transactionStatus == 'settlement') {
                $order->update(['payment_status' => 'paid', 'order_status' => 'processing']);
            } else if ($transactionStatus == 'pending') {
                $order->update(['payment_status' => 'unpaid']);
            } else if ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $order->update(['payment_status' => 'cancelled']);
            }

            // Sync or update payment table
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_code' => 'MIDTRANS-' . ($notif->transaction_id ?? $order->order_number),
                    'payment_method' => 'midtrans_' . $type,
                    'amount' => $order->total,
                    'paid_at' => ($order->payment_status === 'paid') ? now() : null,
                    'status' => ($order->payment_status === 'paid') ? 'confirmed' : 'pending',
                    'notes' => 'Status Midtrans: ' . $transactionStatus,
                ]
            );

            return response()->json(['status' => 'success', 'message' => 'Notification processed']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
