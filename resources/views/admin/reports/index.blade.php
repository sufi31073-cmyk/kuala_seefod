@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Laporan Transaksi & Reservasi</h1>
            <p class="text-slate-400 text-xs mt-1">Pantau performa penjualan dan kedatangan tamu Kuala Seafood</p>
        </div>
        <!-- Print Button linking to printable route -->
        <a href="/admin/reports/print?period={{ $period }}&start_date={{ $startDate ? $startDate->toDateString() : '' }}&end_date={{ $endDate ? $endDate->toDateString() : '' }}" target="_blank" class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-orange-600/10 transition flex items-center gap-2 uppercase tracking-wider">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </a>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80" x-data="{ period: '{{ $period }}' }">
        <form action="/admin/reports" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Period select -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Periode Laporan</label>
                <select name="period" x-model="period" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="today">Hari Ini</option>
                    <option value="yesterday">Kemarin</option>
                    <option value="this_week">Minggu Ini</option>
                    <option value="this_month">Bulan Ini</option>
                    <option value="custom">Rentang Tanggal Custom</option>
                </select>
            </div>

            <!-- Start Date -->
            <div class="space-y-1.5" x-show="period === 'custom'" x-cloak>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Mulai Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <!-- End Date -->
            <div class="space-y-1.5" x-show="period === 'custom'" x-cloak>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <!-- Filter Button -->
            <div>
                <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold py-3 rounded-xl shadow transition uppercase tracking-wider">
                    Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Metrics Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Revenue Card -->
        <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Pendapatan</span>
            <strong class="text-blue-900 text-base md:text-lg font-black mt-1 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            <span class="text-[9px] text-emerald-600 font-bold mt-1 inline-block bg-emerald-50 px-2 py-0.5 rounded-full"><i class="fa-solid fa-circle-check text-[7px] mr-1"></i> Transaksi Lunas</span>
        </div>

        <!-- Orders Card -->
        <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Jumlah Pesanan</span>
            <strong class="text-slate-900 text-base md:text-lg font-black mt-1 block">{{ $ordersCount }} Pesanan</strong>
            <span class="text-[9px] text-slate-400 block font-semibold">{{ $itemsSold }} porsi makanan terjual</span>
        </div>

        <!-- Reservations Card -->
        <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Booking</span>
            <strong class="text-slate-900 text-base md:text-lg font-black mt-1 block">{{ $totalReservations }} Reservasi</strong>
            <span class="text-[9px] text-emerald-600 font-bold mt-1 inline-block bg-emerald-50 px-2 py-0.5 rounded-full">{{ $confirmedReservations }} disetujui | {{ $completedReservations }} selesai</span>
        </div>

        <!-- Cancelled / Rejected Reservations -->
        <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Batal & Tolak Booking</span>
            <strong class="text-slate-900 text-base md:text-lg font-black mt-1 block">{{ $cancelledReservations + $rejectedReservations ?? 0 }} Booking</strong>
            <span class="text-[9px] text-rose-600 font-bold mt-1 inline-block bg-rose-50 px-2 py-0.5 rounded-full">{{ $cancelledReservations }} dibatalkan | {{ $pendingReservations }} pending</span>
        </div>
    </div>

    <!-- Two-column section: Best sellers & details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Best sellers in period -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 h-fit space-y-4">
            <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider border-b border-slate-100 pb-3"><i class="fa-solid fa-crown text-amber-500 mr-1"></i> Menu Terlaris</h3>
            <div class="space-y-3 divide-y divide-slate-50">
                @forelse($bestSellers as $item)
                    @if($item->menu)
                        <div class="flex justify-between items-center py-2 text-xs">
                            <div>
                                <strong class="text-slate-900 block text-xs">{{ $item->menu->name }}</strong>
                                <span class="text-slate-400 text-[10px]">{{ $item->menu->category->name }}</span>
                            </div>
                            <span class="font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg text-[10px]">{{ $item->total_qty }} Porsi</span>
                        </div>
                    @endif
                @empty
                    <div class="py-6 text-center text-slate-400 text-xs">Belum ada data porsi terjual.</div>
                @endforelse
            </div>
        </div>

        <!-- Orders detailed log (2/3 width) -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 lg:col-span-2 space-y-4">
            <h3 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-3"><i class="fa-solid fa-receipt text-navy-900 mr-1"></i> Log Transaksi</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                            <th class="py-2.5 px-3">No. Transaksi</th>
                            <th class="py-2.5 px-3">Customer</th>
                            <th class="py-2.5 px-3">Tanggal</th>
                            <th class="py-2.5 px-3">Total</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-slate-600">
                        @forelse($orders as $ord)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-2.5 px-3 font-mono font-bold text-slate-900 text-xs">{{ $ord->order_number }}</td>
                                <td class="py-2.5 px-3 font-medium text-slate-700">{{ $ord->user->name ?? 'Guest' }} ({{ $ord->table->table_number ?? '-' }})</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-400">{{ date('d/m/Y H:i', strtotime($ord->ordered_at)) }} WIB</td>
                                <td class="py-2.5 px-3 font-black text-blue-900 text-xs">Rp {{ number_format($ord->total, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="text-[9px] font-bold px-2 py-0.5 rounded-full uppercase
                                        {{ $ord->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $ord->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">Tidak ada transaksi pesanan terdaftar di periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
