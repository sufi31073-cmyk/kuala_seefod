<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - Kuala Seafood</title>
    <!-- Google Fonts: Plus Jakarta Sans for clean modern UI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    <main class="flex-grow p-6 md:p-8 overflow-y-auto max-w-6xl w-full space-y-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Pemantauan Statistik Bisnis</h1>
                <p class="text-slate-400 text-xs mt-1">Data pendapatan, reservasi, dan performa penjualan kuala seafood</p>
            </div>
            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-white border border-slate-200/60 px-3.5 py-1.5 rounded-xl shadow-xs">
                {{ date('d F Y') }}
            </div>
        </div>

        <!-- Read-Only Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 flex items-center gap-4 hover:border-slate-200 transition">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-sm flex-shrink-0 shadow-sm">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block font-bold uppercase tracking-wider">Total Pendapatan</span>
                    <strong class="text-slate-900 text-sm md:text-base font-black mt-0.5 block">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 flex items-center gap-4 hover:border-slate-200 transition">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-sm flex-shrink-0 shadow-sm">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block font-bold uppercase tracking-wider">Transaksi Lunas</span>
                    <strong class="text-slate-900 text-sm md:text-base font-black mt-0.5 block">{{ $stats['total_transactions'] }} Transaksi</strong>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80 flex items-center gap-4 hover:border-slate-200 transition">
                <div class="w-10 h-10 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-sm flex-shrink-0 shadow-sm">
                    <i class="fa-solid fa-chair"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block font-bold uppercase tracking-wider">Total Reservasi</span>
                    <strong class="text-slate-900 text-sm md:text-base font-black mt-0.5 block">{{ $stats['total_reservations'] }} Booking</strong>
                </div>
            </div>
        </div>

        <!-- Charts Block -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Weekly line sales -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 lg:col-span-2 space-y-4">
                <h3 class="font-bold text-slate-800 text-xs uppercase tracking-wider"><i class="fa-solid fa-chart-line text-sky-500 mr-1"></i> Tren Pendapatan 7 Hari Terakhir</h3>
                <div class="h-64 relative">
                    <canvas id="ownerSalesChart"></canvas>
                </div>
            </div>

            <!-- Best Sellers List -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 space-y-4 h-fit">
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i class="fa-solid fa-crown text-amber-500 mr-1"></i> Menu Terlaris
                </h3>
                <div class="space-y-3 divide-y divide-slate-50">
                    @forelse($bestSellers as $item)
                        @if($item->menu)
                            <div class="py-2.5 flex justify-between items-center text-xs">
                                <div>
                                    <strong class="text-slate-900 block leading-snug font-bold text-xs">{{ $item->menu->name }}</strong>
                                    <span class="text-[10px] text-slate-400 mt-1 block">{{ $item->menu->category->name }}</span>
                                </div>
                                <span class="font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg text-[10px]">{{ $item->total_qty }} Porsi</span>
                            </div>
                        @endif
                    @empty
                        <div class="py-4 text-center text-slate-400 text-xs">Belum ada transaksi.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <!-- Chart script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('ownerSalesChart').getContext('2d');
            const salesData = @json($dailySales);
            
            const labels = salesData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
            });
            const totals = salesData.map(item => item.total);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: totals,
                        borderColor: '#0284c7',
                        backgroundColor: 'rgba(2, 132, 199, 0.04)',
                        borderWidth: 3.5,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#0284c7',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                },
                                font: { size: 9 }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 9 } }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
