<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Laporan - Kuala Seafood</title>
    <!-- Google Fonts: Plus Jakarta Sans for clean modern UI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            900: '#0a111e',
                            950: '#060a12',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col md:flex-row" x-data="{ sidebarOpen: false }">

    <!-- Mobile Header -->
    <header class="bg-navy-900 text-white p-4 flex justify-between items-center md:hidden w-full shadow-md z-50 border-b border-white/5">
        <span class="font-extrabold text-sm tracking-wide flex items-center gap-1.5">
            <span class="w-7 h-7 bg-orange-600 rounded-lg flex items-center justify-center shadow-md">
                <i class="fa-solid fa-shrimp text-white text-xs"></i>
            </span> Kuala Seafood Staf
        </span>
        <button @click="sidebarOpen = !sidebarOpen" class="text-white focus:outline-none w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/5">
            <i class="fa-solid fa-bars text-lg" x-show="!sidebarOpen"></i>
            <i class="fa-solid fa-xmark text-lg" x-show="sidebarOpen" x-cloak></i>
        </button>
    </header>

    <!-- Sidebar Navigation for Owner -->
    <aside class="bg-navy-950 text-slate-400 w-64 h-screen flex flex-col flex-shrink-0 z-40 fixed md:sticky md:top-0 transition-all duration-300 transform md:transform-none"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'" x-cloak>
        
        <div class="p-5 border-b border-white/5 flex items-center gap-2.5">
            <span class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center shadow-md shadow-orange-600/30">
                <i class="fa-solid fa-shrimp text-white text-xs"></i>
            </span>
            <span class="text-base font-extrabold text-white tracking-tight uppercase">
                Kuala <span class="text-orange-500 font-bold">Seafood</span>
            </span>
        </div>

        <div class="px-5 py-4 bg-navy-900/40 border-b border-white/5 text-[10px]">
            <span class="text-slate-500 block font-bold uppercase tracking-wider">Staf Aktif</span>
            <strong class="text-white block mt-0.5 text-xs font-bold leading-tight">{{ auth()->user()->name }}</strong>
            <span class="bg-emerald-600/20 text-emerald-400 border border-emerald-500/20 text-[9px] px-2 py-0.5 rounded font-black uppercase mt-1.5 inline-block tracking-wider">
                {{ auth()->user()->role }}
            </span>
        </div>

        <nav class="flex-grow p-4 space-y-2 overflow-y-auto no-scrollbar text-[11px] font-bold tracking-wide">
            <a href="/owner/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('owner/dashboard') ? 'bg-orange-600 text-white shadow-md shadow-orange-600/10' : 'text-slate-400' }}">
                <i class="fa-solid fa-chart-line w-4 text-xs"></i> Dashboard Pemilik
            </a>
            <a href="/owner/reports" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('owner/reports*') ? 'bg-orange-600 text-white shadow-md shadow-orange-600/10' : 'text-slate-400' }}">
                <i class="fa-solid fa-file-invoice-dollar w-4 text-xs"></i> Laporan Keuangan
            </a>
        </nav>

        <div class="p-4 border-t border-white/5 space-y-2 text-[10px] font-bold">
            <a href="/logout" class="flex items-center gap-2 text-rose-400 hover:text-rose-300 py-1.5 transition">
                <i class="fa-solid fa-power-off text-xs"></i> Logout Pemilik
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow p-6 md:p-8 overflow-y-auto max-w-6xl w-full space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Laporan Keuangan & Reservasi</h1>
                <p class="text-slate-400 text-xs mt-1">Laporan rekapitulasi keuangan dan booking meja untuk pemilik</p>
            </div>
            <!-- Print Action -->
            <a href="/admin/reports/print?period={{ $period }}&start_date={{ $startDate ? $startDate->toDateString() : '' }}&end_date={{ $endDate ? $endDate->toDateString() : '' }}" target="_blank" class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-orange-600/10 transition flex items-center gap-2 uppercase tracking-wider">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </a>
        </div>

        <!-- Filter Form -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80" x-data="{ period: '{{ $period }}' }">
            <form action="/owner/reports" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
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

                <div class="space-y-1.5" x-show="period === 'custom'" x-cloak>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Mulai Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                </div>

                <div class="space-y-1.5" x-show="period === 'custom'" x-cloak>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                </div>

                <div>
                    <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold py-3 rounded-xl shadow transition uppercase tracking-wider">
                        Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Omzet Keuangan</span>
                <strong class="text-blue-900 text-base md:text-lg font-black mt-1 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                <span class="text-[9px] text-emerald-600 font-bold mt-1 inline-block bg-emerald-50 px-2 py-0.5 rounded-full"><i class="fa-solid fa-circle-check text-[7px] mr-1"></i> Transaksi Lunas</span>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Pesanan Pelanggan</span>
                <strong class="text-slate-900 text-base md:text-lg font-black mt-1 block">{{ $ordersCount }} Pesanan</strong>
                <span class="text-[9px] text-slate-400 block font-semibold">{{ $itemsSold }} porsi terjual</span>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Reservasi</span>
                <strong class="text-slate-900 text-base md:text-lg font-black mt-1 block">{{ $totalReservations }} Booking</strong>
                <span class="text-[9px] text-emerald-600 font-bold mt-1 inline-block bg-emerald-50 px-2 py-0.5 rounded-full">{{ $confirmedReservations }} disetujui | {{ $completedReservations }} selesai</span>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 space-y-2 hover:border-slate-200 transition">
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Booking Batal/Tolak</span>
                <strong class="text-slate-900 text-base md:text-lg font-black mt-1 block">{{ $cancelledReservations + $rejectedReservations }} Booking</strong>
                <span class="text-[9px] text-rose-600 font-bold mt-1 inline-block bg-rose-50 px-2 py-0.5 rounded-full">{{ $cancelledReservations }} batal | {{ $rejectedReservations }} ditolak</span>
            </div>
        </div>

        <!-- Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Best sellers -->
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
                        <div class="py-6 text-center text-slate-400 text-xs">Belum ada menu terjual.</div>
                    @endforelse
                </div>
            </div>

            <!-- Orders Table (2/3 width) -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 lg:col-span-2 space-y-4">
                <h3 class="font-bold text-slate-800 text-xs uppercase tracking-wider border-b border-slate-100 pb-3"><i class="fa-solid fa-receipt text-navy-900 mr-1"></i> Detail Transaksi Penjualan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                               <th class="py-2.5 px-3">No. Transaksi</th>
                                <th class="py-2.5 px-3">Pelanggan (Meja)</th>
                                <th class="py-2.5 px-3">Waktu</th>
                                <th class="py-2.5 px-3">Total</th>
                                <th class="py-2.5 px-3">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-slate-600">
                            @forelse($orders as $ord)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-2.5 px-3 font-mono font-bold text-slate-900 text-xs">{{ $ord->order_number }}</td>
                                    <td class="py-2.5 px-3 font-medium text-slate-700">{{ $ord->user->name ?? 'Guest' }} (Meja {{ $ord->table->table_number ?? '-' }})</td>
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
                                    <td colspan="5" class="py-6 text-center text-slate-400">Tidak ada transaksi di periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
