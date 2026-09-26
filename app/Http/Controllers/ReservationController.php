<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
const RESERVATION_BUFFER_HOURS = 2; // Buffer duration in hours to avoid overlapping bookings
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    // Customer's reservations list
    public function index()
    {
        $user = Auth::user();
        $reservations = Reservation::with('table')
            ->where('user_id', $user->id)
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->paginate(10);

        return view('customer.reservations_index', compact('reservations'));
    }

    // Reservation creation page
    public function create(Request $request)
    {
        $date = $request->input('reservation_date');
        $time = $request->input('reservation_time');
        $guests = $request->input('guest_count');

        $availableTables = collect();
        $searched = false;

        if ($date && $time && $guests) {
            $searched = true;

            // Validate search parameters
            $request->validate([
                'reservation_date' => 'required|date|after_or_equal:today',
                'reservation_time' => 'required',
                'guest_count' => 'required|integer|min:1',
            ]);

            // Query conflicting reservations
            $startTime = date('H:i:s', strtotime($time . ' -' . RESERVATION_BUFFER_HOURS . ' hours'));
            $endTime = date('H:i:s', strtotime($time . ' +' . RESERVATION_BUFFER_HOURS . ' hours'));

            $conflictingTableIds = Reservation::where('reservation_date', $date)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->whereBetween('reservation_time', [$startTime, $endTime]);
                })
                ->pluck('table_id')
                ->toArray();

            // Find tables with capacity >= guests and no conflict
            $availableTables = Table::where('capacity', '>=', $guests)
                ->whereNotIn('id', $conflictingTableIds)
                ->where('status', 'available')
                ->get();
        }

        $user = Auth::user();

        return view('frontend.reservation', compact('availableTables', 'searched', 'date', 'time', 'guests', 'user'));
    }

    // Store reservation
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu untuk melakukan reservasi.');
        }

        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'guest_count' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ], [
            'table_id.required' => 'Silakan pilih meja yang tersedia.',
            'table_id.exists' => 'Meja tidak valid.',
            'reservation_date.required' => 'Tanggal reservasi wajib diisi.',
            'reservation_date.after_or_equal' => 'Tanggal reservasi tidak boleh tanggal yang sudah lewat.',
            'reservation_time.required' => 'Waktu reservasi wajib diisi.',
            'guest_count.required' => 'Jumlah tamu wajib diisi.',
            'guest_count.min' => 'Jumlah tamu minimal 1 orang.',
        ]);

        $table = Table::findOrFail($request->table_id);

        // Double check conflict before storing (prevent race conditions)
        $date = $request->reservation_date;
        $time = $request->reservation_time;
        $startTime = date('H:i:s', strtotime($time . ' -' . RESERVATION_BUFFER_HOURS . ' hours'));
        $endTime = date('H:i:s', strtotime($time . ' +' . RESERVATION_BUFFER_HOURS . ' hours'));

        $conflictExists = Reservation::where('table_id', $table->id)
            ->where('reservation_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('reservation_time', [$startTime, $endTime]);
            })
            ->exists();

        if ($conflictExists) {
            return redirect()->back()->with('error', 'Meja tersebut sudah dipesan oleh orang lain pada waktu yang berdekatan. Silakan pilih meja lain.');
        }

        $reservationCode = 'RESV-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'reservation_code' => $reservationCode,
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'guest_count' => $request->guest_count,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect('/customer/reservations')->with('success', 'Reservasi berhasil dikirim! Menunggu konfirmasi admin dengan kode: ' . $reservationCode);
    }

    // Cancel reservation
    public function cancel($id)
    {
        $reservation = Reservation::findOrFail($id);

        if (Auth::user()->role === 'customer' && $reservation->user_id !== Auth::user()->id) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya reservasi berstatus pending yang dapat dibatalkan.');
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Reservasi Anda berhasil dibatalkan.');
    }
}
