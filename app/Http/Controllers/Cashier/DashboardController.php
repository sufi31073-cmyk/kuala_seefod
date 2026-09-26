<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Dashboard index showing statistics and list of orders
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        // Cashier dashboard stats
        $stats = [
            'revenue_today' => Order::whereDate('ordered_at', today())->where('payment_status', 'paid')->sum('total'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'unpaid_orders' => Order::where('payment_status', 'unpaid')->count(),
            'orders_today' => Order::whereDate('ordered_at', today())->count(),
        ];

        $ordersQuery = Order::with(['user', 'table', 'payment']);

        if ($search) {
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($qu) use ($search) {
                      $qu->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($status) {
            $ordersQuery->where('payment_status', $status);
        }

        $orders = $ordersQuery->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('cashier.dashboard', compact('stats', 'orders'));
    }

    // View order details
    public function showOrder($id)
    {
        $order = Order::with(['user', 'table', 'orderItems.menu', 'payment'])->findOrFail($id);
        return view('cashier.orders_show', compact('order'));
    }

    // Confirm customer payment (Cash/Transfer/QRIS)
    public function confirmPayment(Request $request, $id)
    {
        $order = Order::with(['payment', 'table'])->findOrFail($id);

        DB::beginTransaction();
        try {
            // If payment record doesn't exist (e.g. paying directly with Cash at Cashier without customer requesting first)
            if (!$order->payment) {
                $paymentCode = 'PAY-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                Payment::create([
                    'order_id' => $order->id,
                    'payment_code' => $paymentCode,
                    'payment_method' => $request->input('payment_method', 'cash'),
                    'amount' => $order->total,
                    'paid_at' => now(),
                    'status' => 'paid',
                ]);
            } else {
                $order->payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    // update method if cashier overrides it
                    'payment_method' => $request->input('payment_method', $order->payment->payment_method),
                ]);
            }

            // Update order payment status and order status (completed on payment approval)
            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'completed',
            ]);

            // Release table
            if ($order->table) {
                $order->table->update(['status' => 'available']);
            }

            DB::commit();
            return redirect('/kasir/dashboard')->with('success', 'Pembayaran untuk pesanan ' . $order->order_number . ' berhasil dikonfirmasi dan pesanan ditandai selesai.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses konfirmasi pembayaran: ' . $e->getMessage());
        }
    }

    // Printable receipt layout
    public function receipt($id)
    {
        $order = Order::with(['user', 'table', 'orderItems.menu', 'payment'])->findOrFail($id);
        return view('cashier.receipt', compact('order'));
    }
}
