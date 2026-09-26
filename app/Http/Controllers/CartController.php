<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = $subtotal * 0.10;
        $serviceCharge = $subtotal * 0.05;
        $total = $subtotal + $tax + $serviceCharge;

        $activeTable = null;
        if (session()->has('table_id')) {
            $activeTable = Table::find(session('table_id'));
        }

        return view('frontend.cart', compact('cart', 'subtotal', 'tax', 'serviceCharge', 'total', 'activeTable'));
    }

    public function getCartJson()
    {
        $cart = session()->get('cart', []);
        $totalCount = array_sum(array_column($cart, 'quantity'));
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'cart' => array_values($cart),
            'total_count' => $totalCount,
            'subtotal' => $subtotal,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ], [
            'menu_id.exists' => 'Menu tidak ditemukan.',
            'quantity.min' => 'Jumlah minimal adalah 1.',
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        if ($menu->status !== 'active') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Menu sedang tidak tersedia.'], 400);
            }
            return redirect()->back()->with('error', 'Menu sedang tidak tersedia.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $request->quantity;
            $cart[$menu->id]['subtotal'] = $cart[$menu->id]['quantity'] * $menu->price;
            if ($request->filled('notes')) {
                $cart[$menu->id]['notes'] = $request->notes;
            }
        } else {
            $cart[$menu->id] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $request->quantity,
                'subtotal' => $menu->price * $request->quantity,
                'notes' => $request->notes,
                'image' => $menu->image
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson() || $request->ajax()) {
            $totalCount = array_sum(array_column($cart, 'quantity'));
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            return response()->json([
                'success' => true,
                'message' => $menu->name . ' berhasil ditambahkan ke keranjang.',
                'cart' => array_values($cart),
                'total_count' => $totalCount,
                'subtotal' => $subtotal,
            ]);
        }

        return redirect('/menu')->with('success', $menu->name . ' berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->menu_id])) {
            $cart[$request->menu_id]['quantity'] = $request->quantity;
            $cart[$request->menu_id]['subtotal'] = $cart[$request->menu_id]['price'] * $request->quantity;
            session()->put('cart', $cart);

            if ($request->expectsJson() || $request->ajax()) {
                $totalCount = array_sum(array_column($cart, 'quantity'));
                $subtotal = 0;
                foreach ($cart as $item) {
                    $subtotal += $item['price'] * $item['quantity'];
                }
                return response()->json([
                    'success' => true,
                    'message' => 'Jumlah pesanan berhasil diperbarui.',
                    'cart' => array_values($cart),
                    'total_count' => $totalCount,
                    'subtotal' => $subtotal,
                ]);
            }

            return redirect('/cart')->with('success', 'Jumlah pesanan berhasil diperbarui.');
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan di keranjang.'], 404);
        }

        return redirect('/cart')->with('error', 'Item tidak ditemukan di keranjang.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'menu_id' => 'required'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->menu_id])) {
            unset($cart[$request->menu_id]);
            session()->put('cart', $cart);

            if ($request->expectsJson() || $request->ajax()) {
                $totalCount = array_sum(array_column($cart, 'quantity'));
                $subtotal = 0;
                foreach ($cart as $item) {
                    $subtotal += $item['price'] * $item['quantity'];
                }
                return response()->json([
                    'success' => true,
                    'message' => 'Item berhasil dihapus dari keranjang.',
                    'cart' => array_values($cart),
                    'total_count' => $totalCount,
                    'subtotal' => $subtotal,
                ]);
            }

            return redirect('/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan di keranjang.'], 404);
        }

        return redirect('/cart')->with('error', 'Item tidak ditemukan di keranjang.');
    }

    public function clear(Request $request)
    {
        session()->forget('cart');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Keranjang belanja berhasil dikosongkan.',
                'cart' => [],
                'total_count' => 0,
                'subtotal' => 0,
            ]);
        }

        return redirect('/cart')->with('success', 'Keranjang belanja berhasil dikosongkan.');
    }

    public function checkoutForm()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $tableId = session('table_id');
        if (!$tableId) {
            return redirect('/menu')->with('error', 'Silakan scan QR Code meja terlebih dahulu sebelum melakukan pemesanan.');
        }

        $table = Table::findOrFail($tableId);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = $subtotal * 0.10;
        $serviceCharge = $subtotal * 0.05;
        $total = $subtotal + $tax + $serviceCharge;

        return view('frontend.checkout', compact('cart', 'subtotal', 'tax', 'serviceCharge', 'total', 'table'));
    }
}
