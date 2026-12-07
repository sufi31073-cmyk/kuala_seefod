<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtransService)
    {
        try {
            $notif = new Notification();
            $orderId = $notif->order_id ?? null;

            $order = $orderId ? Order::where('order_number', $orderId)->first() : null;

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            $midtransService->syncOrderStatus($order, $notif);

            return response()->json(['status' => 'success', 'message' => 'Notification processed']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
