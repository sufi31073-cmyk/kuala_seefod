<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function showPayForm($id)
    {
        $order = Order::with('payment')->findOrFail($id);

        if (Auth::user()->role === 'customer' && $order->user_id !== Auth::user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk membayar pesanan ini.');
        }

        if ($order->payment_status === 'paid') {
            return redirect('/customer/orders/' . $order->id)->with('error', 'Pesanan ini sudah dibayar.');
        }

        return view('customer.pay_form', compact('order'));
    }

    public function processPay(Request $request, $id)
    {
        $order = Order::with('payment')->findOrFail($id);

        if (Auth::user()->role === 'customer' && $order->user_id !== Auth::user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk membayar pesanan ini.');
        }

        if ($order->payment_status === 'paid') {
            return redirect('/customer/orders/' . $order->id)->with('error', 'Pesanan ini sudah dibayar.');
        }

        $request->validate([
            'payment_method' => 'required|in:cash,transfer,qris',
            'receipt' => 'required_if:payment_method,transfer,qris|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'receipt.required_if' => 'Bukti transfer/pembayaran wajib diunggah untuk transfer/QRIS.',
            'receipt.image' => 'Bukti pembayaran harus berupa gambar.',
            'receipt.mimes' => 'Format gambar yang diperbolehkan: jpeg, png, jpg, gif.',
            'receipt.max' => 'Ukuran gambar maksimal adalah 2 MB.',
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            // Store file under public/receipts
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }

        $paymentCode = 'PAY-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        // Create or update payment
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_code' => $paymentCode,
                'payment_method' => $request->payment_method,
                'amount' => $order->total,
                'paid_at' => null, // cashier will set this
                'status' => 'pending',
                'notes' => $receiptPath, // store receipt path here
            ]
        );

        return redirect('/customer/orders/' . $order->id)->with('success', 'Bukti pembayaran telah berhasil dikirim! Menunggu verifikasi dari kasir.');
    }
}
