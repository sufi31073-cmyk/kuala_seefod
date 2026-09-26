<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Kuala Seafood</title>
    <!-- Google Fonts: Inter for clean modern UI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AlpineJS CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Poppins"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            900: '#0e1b2b',
                            950: '#070d15',
                        },
                        gold: {
                            DEFAULT: '#c2a478',
                            50: '#fbf9f6',
                            100: '#f5efe4',
                            600: '#ab8b5e',
                            700: '#8c6e45',
                        },
                        coral: {
                            50: '#fdf6f4',
                            500: '#d96e52',
                            600: '#c85c3f',
                            700: '#a7492f',
                        },
                        emerald: {
                            50: '#f4f8f6',
                            400: '#46a378',
                            500: '#2d8b5c',
                            600: '#23734a',
                            700: '#1b5a3a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f4f0;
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
        /* Smooth Page Fade-In Transition */
        @keyframes fadeInAdminPage {
            0% { opacity: 0; transform: translateY(8px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        main {
            animation: fadeInAdminPage 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        /* Smooth micro-interactions */
        a, button, tr {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="bg-[#f5f4f0] text-slate-800 font-sans min-h-screen flex flex-col md:flex-row" x-data="{ sidebarOpen: false }">

    <!-- Mobile Header -->
    <header class="bg-navy-900 text-white p-4 flex justify-between items-center md:hidden w-full shadow-md z-50 border-b border-navy-950/60">
        <span class="font-extrabold text-sm tracking-wide flex items-center gap-1.5">
            <span class="w-7 h-7 bg-coral-600 rounded-lg flex items-center justify-center shadow-md">
                <i class="fa-solid fa-shrimp text-white text-xs"></i>
            </span> Kuala Seafood Staf
        </span>
        <button @click="sidebarOpen = !sidebarOpen" class="text-white focus:outline-none w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/5">
            <i class="fa-solid fa-bars text-lg" x-show="!sidebarOpen"></i>
            <i class="fa-solid fa-xmark text-lg" x-show="sidebarOpen" x-cloak></i>
        </button>
    </header>

    <!-- Sidebar Navigation -->
    <aside class="bg-navy-950 text-slate-400 w-64 h-screen flex flex-col flex-shrink-0 z-40 fixed md:sticky md:top-0 transition-all duration-300 transform md:transform-none"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'" x-cloak>
        
        <!-- Sidebar Brand Title -->
        <div class="p-5 border-b border-white/5 flex items-center gap-2.5">
            <span class="w-8 h-8 bg-coral-600 rounded-lg flex items-center justify-center shadow-md shadow-coral-600/10">
                <i class="fa-solid fa-shrimp text-white text-xs"></i>
            </span>
            <span class="text-base font-extrabold text-white tracking-tight uppercase">
                Kuala <span class="text-gold font-bold">Seafood</span>
            </span>
        </div>

        <!-- Logged-in Staff details -->
        <div class="px-5 py-4 bg-navy-900/40 border-b border-white/5 text-[10px]">
            <span class="text-slate-500 block font-bold uppercase tracking-wider">Staf Aktif</span>
            <strong class="text-white block mt-0.5 text-xs font-bold leading-tight">{{ auth()->user()->name }}</strong>
            <span class="bg-blue-600/20 text-blue-400 border border-blue-500/20 text-[9px] px-2 py-0.5 rounded font-black uppercase mt-1.5 inline-block tracking-wider">
                {{ auth()->user()->role }}
            </span>
        </div>

        <!-- Sidebar Navigation Menu links -->
        <nav class="flex-grow p-4 space-y-4 overflow-y-auto no-scrollbar text-[11px] font-bold tracking-wide">
            
            <!-- Dashboard Main Link -->
            <div class="space-y-1">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/dashboard') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-chart-line w-4 text-xs"></i> Dashboard
                </a>
            </div>

            <!-- Operations Group -->
            <div class="space-y-1">
                <span class="block px-3 text-[9px] font-black uppercase tracking-widest text-slate-650">Operations</span>
                <a href="/admin/orders" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/orders*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-receipt w-4 text-xs"></i> Orders
                </a>
                <a href="/admin/reservations" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/reservations*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-calendar-check w-4 text-xs"></i> Reservations
                </a>
                <a href="/admin/tables" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/tables*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-chair w-4 text-xs"></i> Meja Restoran
                </a>
                <a href="/admin/qr-codes" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/qr-codes*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-qrcode w-4 text-xs"></i> QR Code Meja
                </a>
            </div>

            <!-- Catalog Group -->
            <div class="space-y-1">
                <span class="block px-3 text-[9px] font-black uppercase tracking-widest text-slate-650">Catalog</span>
                <a href="/admin/menus" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/menus*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-utensils w-4 text-xs"></i> Menu Hidangan
                </a>
                <a href="/admin/categories" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/categories*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-tags w-4 text-xs"></i> Kategori Menu
                </a>
            </div>

            <!-- Finance Group -->
            <div class="space-y-1">
                <span class="block px-3 text-[9px] font-black uppercase tracking-widest text-slate-650">Finance</span>
                <a href="/admin/payments" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/payments*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-money-bill-wave w-4 text-xs"></i> Payments Verification
                </a>
                <a href="/admin/reports" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/reports*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-4 text-xs"></i> Reports
                </a>
            </div>

            <!-- System Group -->
            <div class="space-y-1">
                <span class="block px-3 text-[9px] font-black uppercase tracking-widest text-slate-650">System</span>
                <a href="/admin/users" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/users*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-users w-4 text-xs"></i> Users Management
                </a>
                <a href="/admin/settings" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 hover:text-white transition {{ request()->is('admin/settings*') ? 'bg-white/5 text-gold border-r-2 border-gold' : 'text-slate-400' }}">
                    <i class="fa-solid fa-gears w-4 text-xs"></i> Settings
                </a>
            </div>
        </nav>

        <!-- Sidebar footer links -->
        <div class="p-4 border-t border-white/5 space-y-2 text-[10px] font-bold">
            <a href="/" class="flex items-center gap-2 text-slate-500 hover:text-white py-1.5 transition">
                <i class="fa-solid fa-globe text-xs"></i> Kunjungi Web Utama
            </a>
            <a href="/logout" class="flex items-center gap-2 text-rose-450 hover:text-rose-350 py-1.5 transition">
                <i class="fa-solid fa-power-off text-xs"></i> Logout Staf
            </a>
        </div>
    </aside>

    <!-- Main Content Container -->
    <main class="flex-grow p-6 md:p-8 overflow-y-auto max-w-6xl w-full">
        @if(session('success'))
            <div class="bg-emerald-50/65 border border-emerald-500/10 text-emerald-800 p-4 rounded-xl shadow-xs mb-6 flex items-start gap-3" role="alert">
                <i class="fa-solid fa-circle-check text-emerald-500 mt-1"></i>
                <div>
                    <p class="font-bold text-xs">Berhasil!</p>
                    <p class="text-[11px] mt-0.5 leading-relaxed">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50/65 border border-rose-500/10 text-rose-800 p-4 rounded-xl shadow-xs mb-6 flex items-start gap-3" role="alert">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 mt-1"></i>
                <div>
                    <p class="font-bold text-xs">Gagal!</p>
                    <p class="text-[11px] mt-0.5 leading-relaxed">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-sky-50/65 border border-sky-400/20 text-sky-800 p-4 rounded-xl shadow-xs mb-6 flex items-start gap-3" role="alert">
                <i class="fa-solid fa-circle-info text-sky-500 mt-1"></i>
                <div>
                    <p class="font-bold text-xs">Informasi</p>
                    <p class="text-[11px] mt-0.5 leading-relaxed">{{ session('info') }}</p>
                </div>
            </div>
        @endif

        @yield('admin_content')
    </main>

</body>
</html>
