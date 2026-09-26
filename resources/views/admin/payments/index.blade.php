@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Verifikasi Pembayaran</h1>
        <p class="text-slate-400 text-xs mt-1">Daftar konfirmasi pembayaran transfer, QRIS, dan tunai dari pelanggan</p>
    </div>

    <!-- Search & Filter box -->
    <div class="bg-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80">
        <form action="/admin/payments" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pembayaran, nomor pesanan, nama customer..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <div class="sm:w-48">
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Disetujui)</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="/admin/payments" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Kode Bayar</th>
                        <th class="py-3.5 px-6">Nomor Pesanan</th>
                        <th class="py-3.5 px-6">Metode</th>
                        <th class="py-3.5 px-6">Jumlah Tagihan</th>
                        <th class="py-3.5 px-6">Struk / Bukti</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-mono font-bold text-slate-900 text-xs">{{ $payment->payment_code }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block text-xs">{{ $payment->order->order_number ?? '-' }}</span>
                                <span class="text-[10px] text-slate-400 font-semibold mt-1">Customer: {{ $payment->order->user->name ?? 'Guest' }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-50 text-blue-900 font-extrabold px-2.5 py-0.5 rounded-lg text-[9px] uppercase tracking-wider">
                                    {{ $payment->payment_method }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-blue-900 font-black text-xs md:text-sm">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6">
                                @if($payment->notes && (str_contains($payment->notes, '.jpg') || str_contains($payment->notes, '.png') || str_contains($payment->notes, '.jpeg')))
                                    <!-- Modal/Preview anchor link for receipt image -->
                                    <a href="{{ asset('storage/' . $payment->notes) }}" target="_blank" class="text-blue-600 font-bold hover:text-blue-700 transition flex items-center gap-1">
                                        <i class="fa-solid fa-image"></i> Buka Bukti
                                    </a>
                                @else
                                    <span class="text-slate-400 italic text-[10px]">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block
                                    @if($payment->status === 'pending') bg-amber-50 text-amber-800
                                    @elseif($payment->status === 'paid') bg-emerald-50 text-emerald-700
                                    @else bg-rose-50 text-rose-700 @endif">
                                    {{ $payment->status === 'pending' ? 'Pending' : ($payment->status === 'paid' ? 'Lunas' : 'Dibatalkan') }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($payment->status === 'pending')
                                        <!-- Approve Payment button -->
                                        <form action="/admin/payments/{{ $payment->id }}/status" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="paid">
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[9px] px-2.5 py-1.5 rounded-lg shadow-sm transition uppercase tracking-wider">
                                                Setujui
                                            </button>
                                        </form>
 
                                        <!-- Cancel Payment button -->
                                        <form action="/admin/payments/{{ $payment->id }}/status" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[9px] px-2.5 py-1.5 rounded-lg transition uppercase tracking-wider">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-[10px] italic">Selesai</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada konfirmasi pembayaran masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $payments->links() }}
    </div>
</div>
@endsection
