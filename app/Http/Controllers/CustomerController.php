<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Get table from session if set
        $activeTable = null;
        if (session()->has('table_id')) {
            $activeTable = Table::find(session('table_id'));
        }

        // Active orders (pending, confirmed, processing, ready)
        $activeOrders = Order::with(['table', 'orderItems.menu'])
            ->where('user_id', $user->id)
            ->whereIn('order_status', ['pending', 'confirmed', 'processing', 'ready'])
            ->orderBy('id', 'desc')
            ->get();

        // Past orders (completed, cancelled)
        $pastOrders = Order::with(['table'])
            ->where('user_id', $user->id)
            ->whereIn('order_status', ['completed', 'cancelled'])
            ->orderBy('id', 'desc')
            ->paginate(5);

        // Active reservations (pending, confirmed)
        $activeReservations = Reservation::with('table')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('reservation_date', 'asc')
            ->orderBy('reservation_time', 'asc')
            ->get();

        return view('customer.dashboard', compact('user', 'activeTable', 'activeOrders', 'pastOrders', 'activeReservations'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password baru minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/customer/profile')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
