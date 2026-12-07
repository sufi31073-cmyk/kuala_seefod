<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Reservation::with(['user', 'table']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('reservation_code', 'like', '%' . $search . '%')
                  ->orWhere('guest_name', 'like', '%' . $search . '%')
                  ->orWhere('guest_phone', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('table', function($qt) use ($search) {
                      $qt->where('table_number', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $reservations = $query->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled,rejected'
        ]);

        $reservation = Reservation::with('table')->findOrFail($id);
        $table = $reservation->table;

        if ($request->status === 'confirmed' && $table && $table->status !== 'available' && $reservation->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Meja ' . $table->table_number . ' sedang terisi dan tidak dapat disetujui untuk reservasi lain.');
        }

        DB::transaction(function () use ($reservation, $table, $request) {
            $reservation->update(['status' => $request->status]);

            if (!$table) {
                return;
            }

            if ($request->status === 'confirmed') {
                $table->update(['status' => 'occupied']);
                return;
            }

            if (in_array($request->status, ['completed', 'cancelled', 'rejected'], true)) {
                $hasOtherConfirmedReservation = Reservation::where('table_id', $table->id)
                    ->where('id', '!=', $reservation->id)
                    ->where('status', 'confirmed')
                    ->exists();

                $hasActiveOrder = $table->orders()
                    ->whereIn('order_status', ['pending', 'confirmed', 'processing', 'ready'])
                    ->exists();

                if (!$hasOtherConfirmedReservation && !$hasActiveOrder) {
                    $table->update(['status' => 'available']);
                }
            }
        });

        return redirect()->back()->with('success', 'Status reservasi ' . $reservation->reservation_code . ' berhasil diubah menjadi ' . $request->status . '.');
    }
}
