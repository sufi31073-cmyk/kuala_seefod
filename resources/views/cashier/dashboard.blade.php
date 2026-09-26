@extends('layouts.kasir')

@section('kasir_content')
<div class="space-y-7">

    {{-- ── Header ────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-bold text-navy-900 tracking-tight">Dashboard Kasir</h1>
            <p class="text-xs text-slate-400 mt-0.5 font-light">Kelola transaksi pembayaran pelanggan Kuala Seafood</p>
        </div>
        <div class="flex items-center gap-2 text-[10px] text-slate-500 bg-white border border-slate-200/60 px-4 py-2 rounded-lg font-semibold">
            <i class="fa-regular fa-calendar text-gold"></i>
            {{ now()->isoFormat('dddd, D MMMM Y') }}
        </div>
    </div>

    {{-- ── Alert session --}}
    @if(session('success'))
        <div class="bg-emerald-50/65 border border-emerald-500/10 text-emerald-800 p-4 rounded-xl flex items-start gap-3" role="alert">
            <i class="fa-solid fa-circle-check text-emerald-500 mt-1"></i>
            <div>
                <p class="font-bold text-xs">Berhasil!</p>
                <p class="text-[11px] mt-0.5 leading-relaxed">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50/65 border border-rose-500/10 text-rose-800 p-4 rounded-xl flex items-start gap-3" role="alert">
            <i class="fa-solid fa-triangle-exclamation text-rose-500 mt-1"></i>
            <div>
                <p class="font-bold text-xs">Gagal!</p>
                <p class="text-[11px] mt-0.5 leading-relaxed">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- ── KPI Cards ────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Omzet Lunas Hari Ini --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Omzet Lunas</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">Transaksi terkonfirmasi hari ini</p>
            </div>
        </div>

        {{-- Belum Bayar --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                @if($stats['unpaid_orders'] > 0)
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse mt-1"></span>
                @endif
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Belum Bayar</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">{{ $stats['unpaid_orders'] }} Order</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">Menunggu konfirmasi kasir</p>
            </div>
        </div>

        {{-- Pending Verifikasi --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                @if($stats['pending_payments'] > 0)
                    <span class="w-2 h-2 rounded-full bg-rose-400 animate-pulse mt-1"></span>
                @endif
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Pending Verifikasi</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">{{ $stats['pending_payments'] }} Bukti</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">Bukti bayar menunggu cek</p>
            </div>
        </div>

        {{-- Total Order Hari Ini --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Total Hari Ini</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">{{ $stats['orders_today'] }} Order</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">Semua transaksi hari ini</p>
            </div>
        </div>
    </div>

    {{-- ── Daftar Transaksi ──────────────────────────────── --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xs font-bold text-navy-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-gold"></i> Daftar Transaksi Pelanggan
                </h2>
                <p class="text-[10px] text-slate-400 font-light mt-0.5">Semua pesanan pelanggan hari ini</p>
            </div>
        </div>

        {{-- Search & Filter --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-4">
            <form action="/kasir/dashboard" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-grow">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nomor pesanan, nama customer..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                </div>
                <div class="sm:w-48">
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                        <option value="">Semua Pembayaran</option>
                        <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                    </select>
                </div>
                <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="/kasir/dashboard" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white border border-slate-200/60 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-6">Nomor Pesanan</th>
                            <th class="py-3.5 px-6">Customer (Meja)</th>
                            <th class="py-3.5 px-6">Total Tagihan</th>
                            <th class="py-3.5 px-6">Pembayaran</th>
                            <th class="py-3.5 px-6">Metode</th>
                            <th class="py-3.5 px-6 text-center">Aksi Kasir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-mono font-bold text-slate-900 text-xs">{{ $order->order_number }}</td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-slate-900 block text-xs">{{ $order->user->name ?? 'Guest' }}</span>
                                    <span class="text-[10px] text-gold font-bold mt-0.5 block">
                                        <i class="fa-solid fa-utensils text-[8px] mr-1"></i> Meja {{ $order->table->table_number ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-bold text-navy-900 text-sm">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block
                                        @if($order->payment_status === 'paid') bg-emerald-50 text-emerald-700
                                        @elseif($order->payment_status === 'unpaid') bg-amber-50 text-amber-700
                                        @else bg-rose-50 text-rose-700 @endif">
                                        {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'unpaid' ? 'Belum Bayar' : 'Batal') }}
                                    </span>
                                    @if($order->payment && $order->payment->status === 'pending')
                                        <span class="bg-amber-50 text-amber-700 text-[8px] font-black px-2 py-0.5 rounded-full block mt-1.5 w-max border border-amber-200">BUKTI UNGGAH</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-[9px] font-bold text-slate-500 uppercase">
                                        {{ $order->payment->payment_method ?? 'Belum Pilih' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="/kasir/orders/{{ $order->id }}"
                                           class="bg-slate-50 border border-slate-100 hover:bg-navy-900 hover:text-white hover:border-navy-900 text-slate-600 font-bold px-3 py-1.5 rounded-lg transition text-[9px] uppercase tracking-wider">
                                            Proses <i class="fa-solid fa-chevron-right text-[8px] ml-0.5"></i>
                                        </a>
                                        @if($order->payment_status === 'paid')
                                            <a href="/kasir/orders/{{ $order->id }}/receipt" target="_blank"
                                               class="bg-slate-50 border border-slate-100 hover:bg-slate-100 text-slate-500 p-1.5 rounded-lg transition" title="Print Struk">
                                                <i class="fa-solid fa-print text-xs"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400 text-xs">
                                    <i class="fa-solid fa-inbox text-2xl mb-2 block text-slate-200"></i>
                                    Belum ada data pesanan pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
