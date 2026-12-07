<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
const RESERVATION_BUFFER_HOURS = 2; // Buffer duration in hours to avoid overlapping bookings
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    // Customer's reservations list (authenticated route)
    public function index(Request $request)
    {
        return $this->history($request);
    }

    // Unified reservation history for logged-in customer or guest session
    public function history(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->input('search', ''));

        $query = Reservation::with('table');

        if ($user) {
            $query->where('user_id', $user->id);
            if ($search !== '') {
                $query->where('reservation_code', 'like', '%' . $search . '%');
            }
        } else {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('reservation_code', $search)
                      ->orWhere('guest_phone', $search);
                });
            } else {
                $guestIds = session('guest_reservation_ids', []);
                $query->whereIn('id', $guestIds);
            }
        }

        $reservations = $query
            ->orderBy('created_at', 'desc')
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('customer.reservations_index', compact('reservations', 'search'));
    }

    // Reservation creation page
    public function create(Request $request)
    {
        $date = $request->input('reservation_date');
        $time = $request->input('reservation_time');
        $guests = $request->input('guest_count');

        $availableTables = collect();
        $occupiedTables = collect();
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

            $occupiedTables = Table::where('capacity', '>=', $guests)
                ->where(function ($query) use ($conflictingTableIds) {
                    $query->where('status', '!=', 'available')
                          ->orWhereIn('id', $conflictingTableIds);
                })
                ->get();
        }

        $user = Auth::user();
        $historyQuery = $this->buildHistoryBaseQuery($user);
        $reservationCount = (clone $historyQuery)->count();
        $recentReservations = $historyQuery
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('frontend.reservation', compact(
            'availableTables',
            'occupiedTables',
            'searched',
            'date',
            'time',
            'guests',
            'user',
            'recentReservations',
            'reservationCount'
        ));
    }

    // Store reservation (supports both logged-in customer and guest)
    public function store(Request $request)
    {
        $user = Auth::user();
        $isGuest = !$user;

        $rules = [
            'table_id' => 'required|exists:tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'guest_count' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ];

        $messages = [
            'table_id.required' => 'Silakan pilih meja yang tersedia.',
            'table_id.exists' => 'Meja tidak valid.',
            'reservation_date.required' => 'Tanggal reservasi wajib diisi.',
            'reservation_date.after_or_equal' => 'Tanggal reservasi tidak boleh tanggal yang sudah lewat.',
            'reservation_time.required' => 'Waktu reservasi wajib diisi.',
            'guest_count.required' => 'Jumlah tamu wajib diisi.',
            'guest_count.min' => 'Jumlah tamu minimal 1 orang.',
        ];

        if ($isGuest) {
            $rules['guest_name'] = 'required|string|max:100';
            $rules['guest_phone'] = 'required|string|max:20';
            $messages['guest_name.required'] = 'Nama pemesan wajib diisi.';
            $messages['guest_phone.required'] = 'Nomor WhatsApp wajib diisi.';
        }

        $request->validate($rules, $messages);

        $table = Table::findOrFail($request->table_id);

        if ($table->status !== 'available') {
            return redirect()->back()->with('error', 'Maaf, meja tersebut sedang terisi dan tidak dapat dipilih lagi.');
        }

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
            'user_id' => $user?->id,
            'guest_name' => $isGuest ? $request->guest_name : null,
            'guest_phone' => $isGuest ? $request->guest_phone : null,
            'table_id' => $table->id,
            'reservation_code' => $reservationCode,
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'guest_count' => $request->guest_count,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        if ($isGuest) {
            $guestIds = session('guest_reservation_ids', []);
            $guestIds[] = $reservation->id;
            session(['guest_reservation_ids' => array_values(array_unique($guestIds))]);

            return redirect('/reservations/history')->with('success', 'Reservasi berhasil dikirim! Menunggu konfirmasi admin dengan kode: ' . $reservationCode);
        }

        return redirect('/customer/reservations')->with('success', 'Reservasi berhasil dikirim! Menunggu konfirmasi admin dengan kode: ' . $reservationCode);
    }

    // Cancel reservation (customer or guest session owner)
    public function cancel($id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();

        if ($user) {
            if ($user->role === 'customer' && $reservation->user_id !== $user->id) {
                abort(403);
            }
        } else {
            $guestIds = session('guest_reservation_ids', []);
            if (!in_array($reservation->id, $guestIds, true)) {
                abort(403);
            }
        }

        if ($reservation->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya reservasi berstatus pending yang dapat dibatalkan.');
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Reservasi Anda berhasil dibatalkan.');
    }

    private function buildHistoryBaseQuery($user)
    {
        $query = Reservation::with('table');

        if ($user) {
            return $query->where('user_id', $user->id);
        }

        $guestIds = session('guest_reservation_ids', []);
        return $query->whereIn('id', $guestIds);
    }
}
