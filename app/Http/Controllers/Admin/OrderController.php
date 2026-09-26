<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Order::with(['user', 'table']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($status) {
            $query->where('order_status', $status);
        }

        $orders = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'table', 'orderItems.menu', 'payment'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,ready,completed,cancelled'
        ]);

        $order = Order::with('table')->findOrFail($id);
        $order->update(['order_status' => $request->order_status]);

        // If completed or cancelled, we can free up the table (make it available again)
        if (in_array($request->order_status, ['completed', 'cancelled'])) {
            if ($order->table) {
                $order->table->update(['status' => 'available']);
            }
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diubah menjadi ' . $request->order_status . '.');
    }
}
