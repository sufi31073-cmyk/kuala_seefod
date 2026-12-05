<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Kitchen dashboard index listing active orders
    public function index()
    {
        // Get all active orders that are PAID and not yet completed or cancelled
        $orders = Order::with(['table', 'orderItems.menu'])
            ->where('payment_status', 'paid')
            ->whereIn('order_status', ['pending', 'confirmed', 'processing', 'ready'])
            ->orderBy('ordered_at', 'asc') // First-in, first-out prep sorting!
            ->get();

        return view('kitchen.dashboard', compact('orders'));
    }

    // Update order status from kitchen
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,ready,completed,cancelled'
        ]);

        $order = Order::with('table')->findOrFail($id);
        $order->update(['order_status' => $request->order_status]);

        // If completed or cancelled, release the table
        if (in_array($request->order_status, ['completed', 'cancelled'])) {
            if ($order->table) {
                $order->table->update(['status' => 'available']);
            }
        }

        return redirect('/dapur/dashboard')->with('success', 'Status pesanan ' . $order->order_number . ' diperbarui menjadi ' . $request->order_status . '.');
    }
}
