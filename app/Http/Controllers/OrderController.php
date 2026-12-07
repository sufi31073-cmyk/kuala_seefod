<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    // Customer orders history (requires login)
    public function index()
    {
        $user = Auth::user();
        $orders = Order::with('table')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('customer.orders_index', compact('orders'));
    }

    // ── Guest / Member Checkout ─────────────────────────────────────
    public function store(Request $request)
    {
        $tableId = session('table_id');
        if (!$tableId) {
            return redirect('/menu')->with('error', 'Silakan scan QR Code meja terlebih dahulu sebelum memesan.');
        }

        $table = Table::findOrFail($tableId);
        $cart  = session('cart', []);

        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // ── Determine guest vs member ─────────────────────────────────
        $isGuest = !Auth::check() || Auth::user()->role !== 'customer';

        if ($isGuest) {
            $request->validate([
                'guest_name'  => 'required|string|max:100',
                'guest_phone' => 'required|string|max:20',
            ], [
                'guest_name.required'  => 'Nama pemesan wajib diisi.',
                'guest_phone.required' => 'Nomor WhatsApp wajib diisi.',
            ]);
        }

        // ── Server-side cart validation ───────────────────────────────
        $subtotal       = 0;
        $orderItemsData = [];

        foreach ($cart as $itemId => $item) {
            $menu = Menu::where('id', $item['menu_id'])->where('status', 'active')->first();
            if (!$menu) {
                return redirect('/cart')->with('error', 'Menu "' . $item['name'] . '" tidak tersedia saat ini.');
            }

            $itemSubtotal     = $menu->price * $item['quantity'];
            $subtotal        += $itemSubtotal;
            $orderItemsData[] = [
                'menu_id'  => $menu->id,
                'quantity' => $item['quantity'],
                'price'    => $menu->price,
                'subtotal' => $itemSubtotal,
                'notes'    => $item['notes'] ?? null,
            ];
        }

        $tax           = $subtotal * 0.10;
        $serviceCharge = $subtotal * 0.05;
        $discount      = 0.00;
        $total         = $subtotal + $tax + $serviceCharge - $discount;
        $orderNumber   = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id'        => Auth::id(),
                'guest_name'     => $isGuest ? $request->guest_name  : null,
                'guest_phone'    => $isGuest ? $request->guest_phone : null,
                'table_id'       => $table->id,
                'order_number'   => $orderNumber,
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'service_charge' => $serviceCharge,
                'discount'       => $discount,
                'total'          => $total,
                'order_status'   => 'pending',
                'payment_status' => 'unpaid',
                'notes'          => $request->notes,
                'ordered_at'     => now(),
            ]);

            foreach ($orderItemsData as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            $table->update(['status' => 'occupied']);
            session()->forget('cart');

            DB::commit();

            // Generate Midtrans Snap Token
            $snapToken = $this->midtransService->createSnapToken($order);

            // Save order ID in session so customer/guest is redirected to live order tracker
            session(['guest_order_id' => $order->id, 'guest_order_token' => $order->order_number]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'snap_token' => $snapToken,
                    'order_id' => $order->id,
                    'redirect_url' => url('/orders/track')
                ]);
            }

            return redirect('/orders/track')->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran via Midtrans di bawah.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses pesanan: ' . $e->getMessage()
                ], 422);
            }

            return redirect('/cart')->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }

    }

    // ── Order Tracker (guest or logged in) ──────────────────────────
    public function track()
    {
        $orderId = session('guest_order_id');

        if (!$orderId && Auth::check()) {
            $latestOrder = Order::where('user_id', Auth::id())->latest()->first();
            if ($latestOrder) {
                $orderId = $latestOrder->id;
            }
        }

        if (!$orderId) {
            return redirect('/menu')->with('error', 'Tidak ada sesi pesanan aktif. Silakan lakukan pemesanan terlebih dahulu.');
        }

        $order = Order::with(['table', 'orderItems.menu'])->find($orderId);

        if (!$order) {
            return redirect('/menu')->with('error', 'Pesanan tidak ditemukan.');
        }

        // Sync payment status directly with Midtrans API (handles localhost without webhooks)
        if ($order->payment_status === 'unpaid') {
            $order = $this->midtransService->checkAndSyncStatus($order);
        }

        // Ensure snap token exists if still unpaid
        if ($order->payment_status === 'unpaid' && !$order->snap_token) {
            $this->midtransService->createSnapToken($order);
            $order->refresh();
        }

        return view('frontend.order_track', compact('order'));
    }

    // ── Member order detail ──────────────────────────────────────────
    public function show($id)
    {
        $order = Order::with(['table', 'orderItems.menu', 'payment'])->findOrFail($id);

        if (Auth::check() && Auth::user()->role === 'customer' && $order->user_id !== Auth::user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
        }

        // Sync payment status directly with Midtrans API if unpaid
        if ($order->payment_status === 'unpaid') {
            $order = $this->midtransService->checkAndSyncStatus($order);
        }

        // Ensure snap token exists if still unpaid
        if ($order->payment_status === 'unpaid' && !$order->snap_token) {
            $this->midtransService->createSnapToken($order);
            $order->refresh();
        }

        return view('frontend.order_track', compact('order'));
    }
}
