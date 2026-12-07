@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Kelola Reservasi Meja</h1>
        <p class="text-slate-400 text-xs mt-1">Daftar permohonan booking meja makan pelanggan Kuala Seafood</p>
    </div>

    <!-- Search & Filter box -->
    <div class="bg-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80">
        <form action="/admin/reservations" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking, nama customer, nomor meja..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <div class="sm:w-48">
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Disetujui</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="/admin/reservations" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Kode Booking</th>
                        <th class="py-3.5 px-6">Customer</th>
                        <th class="py-3.5 px-6">Meja</th>
                        <th class="py-3.5 px-6">Jadwal Kedatangan</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($reservations as $resv)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-mono font-bold text-slate-900 text-xs">{{ $resv->reservation_code }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block text-xs">
                                    {{ $resv->user->name ?? $resv->guest_name ?? 'Tamu' }}
                                    @if(!$resv->user_id)
                                        <span class="ml-1 text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 uppercase">Tamu</span>
                                    @endif
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold mt-1"><i class="fa-solid fa-phone text-[8px] mr-1"></i> {{ $resv->user->phone ?? $resv->guest_phone ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-900 font-bold">
                                {{ $resv->table->table_number ?? '-' }}
                                <span class="text-[10px] text-slate-400 font-normal block mt-1">Tamu: {{ $resv->guest_count }} Orang</span>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                <div class="font-semibold text-slate-700">{{ date('d M Y', strtotime($resv->reservation_date)) }}</div>
                                <div class="text-[10px] mt-1 text-slate-400 font-bold"><i class="fa-solid fa-clock text-[8px] mr-1"></i> Jam {{ $resv->reservation_time }} WIB</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block
                                    @if($resv->status === 'pending') bg-amber-50 text-amber-800
                                    @elseif($resv->status === 'confirmed') bg-emerald-50 text-emerald-700
                                    @elseif($resv->status === 'completed') bg-blue-50 text-blue-800
                                    @elseif($resv->status === 'rejected') bg-rose-50 text-rose-700
                                    @else bg-slate-100 text-slate-600 @endif">
                                    {{ $resv->status === 'pending' ? 'Menunggu Konfirmasi' : ($resv->status === 'confirmed' ? 'Disetujui' : $resv->status) }}
                                </span>
                                @if($resv->notes)
                                    <span class="text-[9px] text-slate-400 block mt-1 leading-relaxed max-w-[150px] truncate" title="{{ $resv->notes }}"><i class="fa-solid fa-message mr-1 text-[8px]"></i> {{ $resv->notes }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($resv->status === 'pending')
                                        <!-- Approve button -->
                                        <form action="/admin/reservations/{{ $resv->id }}/status" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[9px] px-2.5 py-1.5 rounded-lg shadow-sm transition uppercase tracking-wider">
                                                Setuju
                                            </button>
                                        </form>
 
                                        <!-- Reject button -->
                                        <form action="/admin/reservations/{{ $resv->id }}/status" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[9px] px-2.5 py-1.5 rounded-lg transition uppercase tracking-wider">
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif($resv->status === 'confirmed')
                                        <!-- Complete button -->
                                        <form action="/admin/reservations/{{ $resv->id }}/status" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-[9px] px-2.5 py-1.5 rounded-lg shadow-sm transition uppercase tracking-wider">
                                                Selesai
                                            </button>
                                        </form>
                                        
                                        <!-- Cancel button -->
                                        <form action="/admin/reservations/{{ $resv->id }}/status" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-650 font-bold text-[9px] px-2.5 py-1.5 rounded-lg transition uppercase tracking-wider">
                                                Batal
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-[10px] italic">Tidak ada tindakan</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data reservasi meja masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $reservations->links() }}
    </div>
</div>
@endsection
