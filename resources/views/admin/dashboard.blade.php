@extends('layouts.admin')

@section('admin_content')
@php
    $revGrowth = $stats['revenue_yesterday'] > 0
        ? round((($stats['revenue_today'] - $stats['revenue_yesterday']) / $stats['revenue_yesterday']) * 100, 1)
        : 0;
    $ordGrowth = $stats['orders_yesterday'] > 0
        ? round((($stats['orders_today'] - $stats['orders_yesterday']) / $stats['orders_yesterday']) * 100, 1)
        : 0;
@endphp

<div class="space-y-7">

    {{-- ── Header ────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-bold text-navy-900 tracking-tight">Dashboard</h1>
            <p class="text-xs text-slate-400 mt-0.5 font-light">Ringkasan performa restoran Kuala Seafood hari ini</p>
        </div>
        <div class="flex items-center gap-2 text-[10px] text-slate-500 bg-white border border-slate-200/60 px-4 py-2 rounded-lg font-semibold">
            <i class="fa-regular fa-calendar text-gold"></i>
            {{ now()->isoFormat('dddd, D MMMM Y') }}
        </div>
    </div>

    {{-- ── KPI Cards Row 1 ────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Revenue Today --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <span class="text-[9px] font-bold px-2 py-0.5 rounded-full {{ $revGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {{ $revGrowth >= 0 ? '+' : '' }}{{ $revGrowth }}%
                </span>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Omzet Hari Ini</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">vs kemarin Rp {{ number_format($stats['revenue_yesterday'], 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Orders Today --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <span class="text-[9px] font-bold px-2 py-0.5 rounded-full {{ $ordGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {{ $ordGrowth >= 0 ? '+' : '' }}{{ $ordGrowth }}%
                </span>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Pesanan Hari Ini</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">{{ $stats['orders_today'] }} Order</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">kemarin {{ $stats['orders_yesterday'] }} order</p>
            </div>
        </div>

        {{-- Active Processing --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-fire-burner"></i>
                </div>
                @if($stats['orders_processing'] > 0)
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse mt-1"></span>
                @endif
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Sedang Diproses</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">{{ $stats['orders_processing'] }} Order</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">Antrian dapur aktif</p>
            </div>
        </div>

        {{-- Revenue Month --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-5 flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-chart-column"></i>
                </div>
                <span class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-violet-50 text-violet-700">
                    {{ now()->isoFormat('MMM') }}
                </span>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Omzet Bulan Ini</p>
                <p class="text-lg font-bold text-navy-900 mt-1 leading-none">Rp {{ number_format($stats['revenue_month'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-light">Transaksi lunas terkonfirmasi</p>
            </div>
        </div>
    </div>

    {{-- ── KPI Cards Row 2 — secondary metrics ────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-navy-900 text-white border border-white/5 rounded-xl px-5 py-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/10 text-gold flex items-center justify-center text-xs shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider">Pelanggan</p>
                <p class="text-base font-bold">{{ $stats['total_users'] }}</p>
            </div>
        </div>
        <div class="bg-navy-900 text-white border border-white/5 rounded-xl px-5 py-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/10 text-gold flex items-center justify-center text-xs shrink-0">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <div>
                <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider">Menu Aktif</p>
                <p class="text-base font-bold">{{ $stats['total_menus'] }}</p>
            </div>
        </div>
        <div class="bg-navy-900 text-white border border-white/5 rounded-xl px-5 py-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/10 text-gold flex items-center justify-center text-xs shrink-0">
                <i class="fa-solid fa-chair"></i>
            </div>
            <div>
                <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider">Terisi / Total Meja</p>
                <p class="text-base font-bold">{{ $stats['tables_occupied'] }} / {{ $stats['total_tables'] }}</p>
            </div>
        </div>
        <div class="bg-navy-900 text-white border border-white/5 rounded-xl px-5 py-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/10 text-gold flex items-center justify-center text-xs shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider">Reservasi Pending</p>
                <p class="text-base font-bold">{{ $stats['reservations_pending'] }}</p>
            </div>
        </div>
    </div>

    {{-- ── Charts Row 1: Main Sales + Hourly ──────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Daily Sales — 14 days (2/3) --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/60 rounded-xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider">Grafik Omzet Penjualan</h3>
                    <p class="text-[10px] text-slate-400 font-light mt-0.5">14 hari terakhir (transaksi lunas)</p>
                </div>
                <div class="flex items-center gap-1.5 text-[9px] font-bold text-slate-400">
                    <span class="w-3 h-0.5 bg-gold inline-block rounded"></span> Omzet (Rp)
                    <span class="w-3 h-0.5 bg-sky-400 inline-block rounded ml-2"></span> Order
                </div>
            </div>
            <div class="h-56">
                <canvas id="chartSales"></canvas>
            </div>
        </div>

        {{-- Hourly Orders Today (1/3) --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-6 space-y-4">
            <div>
                <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider">Pesanan per Jam</h3>
                <p class="text-[10px] text-slate-400 font-light mt-0.5">Distribusi order hari ini (08:00–22:00)</p>
            </div>
            <div class="h-56">
                <canvas id="chartHourly"></canvas>
            </div>
        </div>
    </div>

    {{-- ── Charts Row 2: Category Revenue + Order Status + Payment ─── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        {{-- Revenue by Category (bar) --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-6 space-y-4">
            <div>
                <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider">Omzet per Kategori</h3>
                <p class="text-[10px] text-slate-400 font-light mt-0.5">Kontribusi kategori menu terhadap total pendapatan</p>
            </div>
            <div class="h-52">
                <canvas id="chartCategory"></canvas>
            </div>
        </div>

        {{-- Order Status Donut --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-6 space-y-4">
            <div>
                <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider">Status Pesanan</h3>
                <p class="text-[10px] text-slate-400 font-light mt-0.5">Distribusi semua transaksi order</p>
            </div>
            <div class="h-52">
                <canvas id="chartOrderStatus"></canvas>
            </div>
        </div>

        {{-- Payment Methods Donut --}}
        <div class="bg-white border border-slate-200/60 rounded-xl p-6 space-y-4">
            <div>
                <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider">Metode Pembayaran</h3>
                <p class="text-[10px] text-slate-400 font-light mt-0.5">Distribusi metode bayar pelanggan</p>
            </div>
            <div class="h-52">
                <canvas id="chartPayment"></canvas>
            </div>
        </div>
    </div>

    {{-- ── Bottom: Best Sellers + Recent Orders ───────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Best Sellers Table --}}
        <div class="bg-white border border-slate-200/60 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-crown text-gold text-sm"></i> Menu Terlaris
                    </h3>
                    <p class="text-[10px] text-slate-400 font-light mt-0.5">Berdasarkan total porsi terjual</p>
                </div>
                <a href="/admin/menus" class="text-[9px] text-gold hover:text-gold-700 font-bold uppercase tracking-wider transition">Kelola Menu →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="text-[9px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <th class="px-5 py-3 text-left">#</th>
                            <th class="px-5 py-3 text-left">Menu</th>
                            <th class="px-5 py-3 text-right">Terjual</th>
                            <th class="px-5 py-3 text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($bestSellers as $i => $item)
                            @if($item->menu)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5 font-bold text-slate-400">
                                        @if($i === 0) <span class="text-gold">🥇</span>
                                        @elseif($i === 1) <span>🥈</span>
                                        @elseif($i === 2) <span>🥉</span>
                                        @else <span class="text-slate-300">{{ $i+1 }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-navy-900 text-xs">{{ $item->menu->name }}</p>
                                        <p class="text-[9px] text-slate-400 mt-0.5">{{ $item->menu->category->name ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <span class="bg-emerald-50 text-emerald-700 text-[9px] font-bold px-2 py-0.5 rounded-full">
                                            {{ $item->total_qty }} porsi
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-bold text-navy-900 text-xs">
                                        Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-400 text-xs">Belum ada data penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Orders Feed --}}
        <div class="bg-white border border-slate-200/60 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-sky-500 text-sm"></i> Pesanan Terbaru
                    </h3>
                    <p class="text-[10px] text-slate-400 font-light mt-0.5">8 transaksi masuk paling terkini</p>
                </div>
                <a href="/admin/orders" class="text-[9px] text-gold hover:text-gold-700 font-bold uppercase tracking-wider transition">Semua Order →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($recentOrders as $order)
                    <a href="/admin/orders/{{ $order->id }}"
                       class="flex items-center justify-between px-6 py-3.5 hover:bg-slate-50/60 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold shrink-0">
                                {{ substr($order->user->name ?? 'G', 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-navy-900 truncate">{{ $order->user->name ?? 'Guest' }}</p>
                                <p class="text-[9px] text-slate-400 font-mono mt-0.5">{{ $order->order_number }}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0 ml-3">
                            <p class="text-xs font-bold text-navy-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            <span class="text-[8px] font-bold px-2 py-0.5 rounded-full inline-block mt-0.5
                                @if($order->payment_status === 'paid') bg-emerald-50 text-emerald-700
                                @elseif($order->payment_status === 'unpaid') bg-amber-50 text-amber-700
                                @else bg-rose-50 text-rose-700 @endif">
                                {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'unpaid' ? 'Belum Bayar' : 'Batal') }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Belum ada pesanan masuk.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Weekly Progress Bar ─────────────────────────────────────── --}}
    <div class="bg-white border border-slate-200/60 rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <h3 class="text-xs font-bold text-navy-900 uppercase tracking-wider">Progres Omzet Mingguan</h3>
                <p class="text-[10px] text-slate-400 font-light mt-0.5">Perbandingan minggu ini vs minggu lalu</p>
            </div>
            <div class="flex items-center gap-3 text-xs">
                <span class="flex items-center gap-1.5 text-slate-500 font-light">
                    <span class="w-3 h-1 bg-slate-200 rounded inline-block"></span> Minggu lalu
                    <strong class="text-slate-700 font-bold ml-1">Rp {{ number_format($stats['weekly_last'], 0, ',', '.') }}</strong>
                </span>
                <span class="flex items-center gap-1.5 text-slate-500 font-light">
                    <span class="w-3 h-1 bg-navy-900 rounded inline-block"></span> Minggu ini
                    <strong class="text-navy-900 font-bold ml-1">Rp {{ number_format($stats['weekly_this'], 0, ',', '.') }}</strong>
                </span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $stats['weekly_growth'] >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {{ $stats['weekly_growth'] >= 0 ? '+' : '' }}{{ $stats['weekly_growth'] }}%
                </span>
            </div>
        </div>
        @php
            $maxWeekly = max($stats['weekly_this'], $stats['weekly_last'], 1);
            $thisW = ($stats['weekly_this'] / $maxWeekly) * 100;
            $lastW = ($stats['weekly_last'] / $maxWeekly) * 100;
        @endphp
        <div class="space-y-3">
            <div class="flex items-center gap-3">
                <span class="text-[9px] w-20 text-right text-slate-400 font-semibold shrink-0">Minggu Ini</span>
                <div class="flex-1 bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="h-full bg-navy-900 rounded-full transition-all duration-700" style="width: {{ $thisW }}%"></div>
                </div>
                <span class="text-[9px] font-bold text-navy-900 w-28 shrink-0">Rp {{ number_format($stats['weekly_this'], 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[9px] w-20 text-right text-slate-400 font-semibold shrink-0">Minggu Lalu</span>
                <div class="flex-1 bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="h-full bg-slate-300 rounded-full transition-all duration-700" style="width: {{ $lastW }}%"></div>
                </div>
                <span class="text-[9px] font-bold text-slate-500 w-28 shrink-0">Rp {{ number_format($stats['weekly_last'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- CHART.JS SCRIPTS                                              --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Shared theme ── */
    const NAVY   = '#0e1b2b';
    const GOLD   = '#c2a478';
    const SKY    = '#38bdf8';
    const CORAL  = '#c85c3f';
    const VIOLET = '#8b5cf6';
    const SLATE  = '#94a3b8';
    const GRID   = '#f1f5f9';

    const fontDef = { family: 'Inter, sans-serif', size: 9 };

    Chart.defaults.font = fontDef;
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.plugins.legend.display = false;

    /* ── 1. Daily Sales — dual axis line + bar ── */
    const salesRaw   = @json($salesFilled);
    const salesCtx   = document.getElementById('chartSales').getContext('2d');

    const gradientSales = salesCtx.createLinearGradient(0, 0, 0, 200);
    gradientSales.addColorStop(0, 'rgba(194,164,120,0.15)');
    gradientSales.addColorStop(1, 'rgba(194,164,120,0)');

    new Chart(salesCtx, {
        data: {
            labels: salesRaw.map(d => {
                const dt = new Date(d.date);
                return dt.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
            }),
            datasets: [
                {
                    type: 'line',
                    label: 'Omzet (Rp)',
                    data: salesRaw.map(d => d.total),
                    borderColor: GOLD,
                    backgroundColor: gradientSales,
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: GOLD,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    yAxisID: 'yRevenue',
                },
                {
                    type: 'bar',
                    label: 'Jumlah Order',
                    data: salesRaw.map(d => d.order_count),
                    backgroundColor: 'rgba(56,189,248,0.20)',
                    borderColor: SKY,
                    borderWidth: 1.5,
                    borderRadius: 4,
                    yAxisID: 'yOrders',
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top', align: 'end',
                    labels: { boxWidth: 10, font: fontDef, padding: 12 } },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.datasetIndex === 0
                            ? ' Rp ' + ctx.raw.toLocaleString('id-ID')
                            : ' ' + ctx.raw + ' order'
                    }
                }
            },
            scales: {
                yRevenue: {
                    type: 'linear', position: 'left',
                    grid: { color: GRID },
                    beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : v.toLocaleString('id-ID')), font: fontDef }
                },
                yOrders: {
                    type: 'linear', position: 'right',
                    grid: { display: false },
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: fontDef }
                },
                x: { grid: { display: false }, ticks: { font: fontDef } }
            }
        }
    });

    /* ── 2. Hourly Orders ── */
    const hourlyRaw = @json($hourlyData);
    new Chart(document.getElementById('chartHourly'), {
        type: 'bar',
        data: {
            labels: hourlyRaw.map(d => d.hour),
            datasets: [{
                data: hourlyRaw.map(d => d.count),
                backgroundColor: hourlyRaw.map(d => d.count > 0 ? 'rgba(14,27,43,0.85)' : GRID),
                borderRadius: 5,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { tooltip: { callbacks: { label: ctx => ' ' + ctx.raw + ' order' } } },
            scales: {
                y: { beginAtZero: true, grid: { color: GRID }, ticks: { stepSize: 1, font: fontDef } },
                x: { grid: { display: false }, ticks: { font: { size: 8 } } }
            }
        }
    });

    /* ── 3. Revenue by Category (horizontal bar) ── */
    const catRaw = @json($categoryRevenue);
    new Chart(document.getElementById('chartCategory'), {
        type: 'bar',
        data: {
            labels: catRaw.map(d => d.name),
            datasets: [{
                data: catRaw.map(d => d.total),
                backgroundColor: [NAVY, GOLD, SKY, CORAL, VIOLET, SLATE],
                borderRadius: 5,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            plugins: {
                tooltip: { callbacks: { label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID') } }
            },
            scales: {
                x: {
                    beginAtZero: true, grid: { color: GRID },
                    ticks: { callback: v => v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : v.toLocaleString('id-ID'), font: fontDef }
                },
                y: { grid: { display: false }, ticks: { font: fontDef } }
            }
        }
    });

    /* ── 4. Order Status Donut ── */
    const orderStatusRaw = @json($ordersByStatus);
    const statusColors = {
        pending: '#f59e0b', confirmed: '#38bdf8',
        processing: '#8b5cf6', ready: '#10b981',
        completed: NAVY, cancelled: '#ef4444'
    };
    new Chart(document.getElementById('chartOrderStatus'), {
        type: 'doughnut',
        data: {
            labels: orderStatusRaw.map(d => d.order_status.charAt(0).toUpperCase() + d.order_status.slice(1)),
            datasets: [{
                data: orderStatusRaw.map(d => d.count),
                backgroundColor: orderStatusRaw.map(d => statusColors[d.order_status] || SLATE),
                borderWidth: 2, borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: true, position: 'bottom', labels: { boxWidth: 9, font: fontDef, padding: 10 } }
            }
        }
    });

    /* ── 5. Payment Methods Donut ── */
    const payRaw = @json($paymentMethods);
    const payColors = { cash: NAVY, transfer: GOLD, qris: SKY };
    const payLabels = { cash: 'Tunai/Cash', transfer: 'Bank Transfer', qris: 'QRIS' };
    new Chart(document.getElementById('chartPayment'), {
        type: 'doughnut',
        data: {
            labels: payRaw.map(d => payLabels[d.payment_method] || d.payment_method),
            datasets: [{
                data: payRaw.map(d => d.count),
                backgroundColor: payRaw.map(d => payColors[d.payment_method] || SLATE),
                borderWidth: 2, borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: true, position: 'bottom', labels: { boxWidth: 9, font: fontDef, padding: 10 } },
                tooltip: {
                    callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw + ' transaksi' }
                }
            }
        }
    });

});
</script>
@endsection
