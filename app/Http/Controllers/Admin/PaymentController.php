<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Payment::with('order.user');

        if ($search) {
            $query->where('payment_code', 'like', '%' . $search . '%')
                  ->orWhereHas('order', function($qo) use ($search) {
                      $qo->where('order_number', 'like', '%' . $search . '%')
                         ->orWhereHas('user', function($qu) use ($search) {
                             $qu->where('name', 'like', '%' . $search . '%');
                         });
                  });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $payments = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,cancelled'
        ]);

        $payment = Payment::with('order')->findOrFail($id);

        DB::beginTransaction();
        try {
            $payment->update([
                'status' => $request->status,
                'paid_at' => $request->status === 'paid' ? now() : null
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => $request->status === 'paid' ? 'paid' : ($request->status === 'cancelled' ? 'cancelled' : 'unpaid')
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui status pembayaran: ' . $e->getMessage());
        }
    }
}
