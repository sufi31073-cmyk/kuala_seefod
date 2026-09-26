<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuala Seafood - Restoran Seafood Premium & Pemesanan Digital</title>
    <!-- Google Fonts: Inter for clean UI & Playfair Display for premium titles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for premium vector icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AlpineJS CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Poppins"', 'system-ui', '-apple-system', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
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
        .font-serif-premium {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col justify-between" x-data="{ isOpen: false }">

    <!-- Header / Navbar -->
    <header class="bg-white/80 backdrop-blur-md text-navy-900 sticky top-0 z-50 shadow-sm border-b border-slate-200/50">
        <div class="container mx-auto px-4 md:px-6 py-4 flex justify-between items-center max-w-6xl">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 bg-coral-600 rounded-xl flex items-center justify-center shadow-md shadow-coral-600/10 group-hover:scale-105 transition duration-300">
                    <i class="fa-solid fa-shrimp text-white text-base"></i>
                </span>
                <span class="text-xl font-extrabold tracking-tight font-serif-premium text-navy-900 flex items-center gap-1">
                    Kuala <span class="text-gold font-sans font-bold text-lg tracking-wide uppercase">Seafood</span>
                </span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold uppercase tracking-wider">
                <a href="/" class="hover:text-gold transition duration-200 {{ request()->is('/') ? 'text-navy-900 font-bold border-b-2 border-gold pb-1' : 'text-slate-600' }}">Home</a>
                <a href="/menu" class="hover:text-gold transition duration-200 {{ request()->is('menu*') ? 'text-navy-900 font-bold border-b-2 border-gold pb-1' : 'text-slate-600' }}">Menu</a>
                @if(!auth()->check())
                    <a href="/reservation" class="hover:text-gold transition duration-200 {{ request()->is('reservation*') ? 'text-navy-900 font-bold border-b-2 border-gold pb-1' : 'text-slate-600' }}">Reservasi</a>
                @endif

                {{-- Meja badge (for all users with active table session) --}}
                @if(session()->has('table_id'))
                    @php $tbl = \App\Models\Table::find(session('table_id')); @endphp
                    @if($tbl)
                        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200/50 px-3 py-1 rounded-full text-[10px] font-bold flex items-center gap-1.5 uppercase animate-pulse">
                            <i class="fa-solid fa-circle text-[6px]"></i> Meja {{ $tbl->table_number }}
                        </span>
                    @endif
                @endif

                {{-- Cart icon — visible to guests only (no login) --}}
                @if(!auth()->check())
                    @php $cartCount = count(session('cart', [])); @endphp
                    <a href="/cart" class="relative flex items-center hover:text-gold transition duration-200
                                          {{ request()->is('cart*') ? 'text-navy-900' : 'text-slate-600' }}">
                        <i class="fa-solid fa-cart-shopping text-sm"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2.5 bg-coral-600 text-white text-[8px]
                                         w-4 h-4 rounded-full flex items-center justify-center font-extrabold shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                @endif

                @auth
                    {{-- Staf yang tidak sengaja di halaman frontend: hanya tampilkan logout kecil --}}
                    <a href="/logout" class="text-slate-400 hover:text-rose-500 transition" title="Keluar dari sesi staf">
                        <i class="fa-solid fa-right-from-bracket text-sm"></i>
                    </a>
                @endauth
            </nav>


            <!-- Mobile Hamburger Button -->
            <button class="md:hidden text-navy-900 focus:outline-none w-8 h-8 rounded-lg flex items-center justify-center hover:bg-slate-100 transition" @click="isOpen = !isOpen">
                <i class="fa-solid fa-bars text-lg" x-show="!isOpen"></i>
                <i class="fa-solid fa-xmark text-lg" x-show="isOpen" x-cloak></i>
            </button>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div class="md:hidden bg-white border-t border-slate-200/50" x-show="isOpen" x-cloak @click.away="isOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2">
            <div class="px-5 pt-3 pb-6 space-y-3 font-semibold text-xs flex flex-col uppercase tracking-wider">
                <a href="/" class="block py-2.5 border-b border-slate-100 text-slate-600 hover:text-gold transition">Home</a>
                <a href="/menu" class="block py-2.5 border-b border-slate-100 text-slate-600 hover:text-gold transition">Menu</a>
                <a href="/reservation" class="block py-2.5 border-b border-slate-100 text-slate-600 hover:text-gold transition">Reservasi</a>

                @if(session()->has('table_id'))
                    @php $tbl = \App\Models\Table::find(session('table_id')); @endphp
                    @if($tbl)
                        <div class="py-2">
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-500/10 px-3.5 py-1.5 rounded-full text-[10px] font-black inline-flex items-center gap-1.5 shadow-sm uppercase">
                                <i class="fa-solid fa-circle text-[5px]"></i> Meja {{ $tbl->table_number }}
                            </span>
                        </div>
                    @endif
                @endif

                @auth
                    {{-- Staf di halaman frontend: hanya logout --}}
                    <a href="/logout" class="block py-2.5 text-red-600 font-bold transition flex items-center gap-1">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar dari Sesi Staf
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow container mx-auto px-4 md:px-6 py-8 max-w-6xl">
        @if(session('success'))
            <div class="bg-emerald-50/65 border border-emerald-500/10 text-emerald-800 p-4 rounded-xl shadow-xs mb-8 flex items-start gap-3.5" role="alert">
                <div class="w-5 h-5 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-xs">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <p class="font-bold text-xs uppercase tracking-wider text-emerald-950">Transaksi Berhasil</p>
                    <p class="text-[11px] text-emerald-800/90 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50/65 border border-rose-500/10 text-rose-800 p-4 rounded-xl shadow-xs mb-8 flex items-start gap-3.5" role="alert">
                <div class="w-5 h-5 bg-rose-100 text-rose-700 rounded-full flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-xs">
                    <i class="fa-solid fa-exclamation-triangle"></i>
                </div>
                <div>
                    <p class="font-bold text-xs uppercase tracking-wider text-rose-950">Terjadi Kesalahan</p>
                    <p class="text-[11px] text-rose-800/90 mt-0.5 leading-relaxed">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navy-900 text-slate-400 border-t border-navy-950 py-10 mt-16 text-xs">
        <div class="container mx-auto px-4 md:px-6 max-w-6xl grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
            <div class="space-y-3">
                <span class="text-white font-extrabold text-lg font-serif-premium flex items-center gap-1.5">
                    <i class="fa-solid fa-shrimp text-gold"></i> Kuala Seafood
                </span>
                <p class="text-[11px] leading-relaxed text-slate-400">
                    Menyajikan kelezatan hidangan laut segar khas Sumatera Utara dengan pelayanan digital nirkontak berbasis QR Code.
                </p>
            </div>
            
            <div class="space-y-3 md:text-center">
                <h4 class="text-white font-bold uppercase tracking-wider text-[10px] text-slate-300">Tautan Pintar</h4>
                <div class="flex flex-col md:items-center gap-2">
                    <a href="/menu" class="hover:text-gold transition w-fit">Menu Hidangan</a>
                    <a href="/reservation" class="hover:text-gold transition w-fit">Reservasi Meja Online</a>
                    <a href="/login" class="hover:text-gold transition w-fit">Portal Staf Internal</a>
                </div>
            </div>

            <div class="space-y-3 md:text-right">
                <h4 class="text-white font-bold uppercase tracking-wider text-[10px] text-slate-300">Kontak Restoran</h4>
                <p class="leading-relaxed text-[11px]">
                    Jl. Pantai Kuala Indah No. 100, Sumatera Utara<br>
                    WhatsApp: <strong class="text-slate-200">0812-3456-7890</strong><br>
                    Email: <strong class="text-slate-200">info@kualaseafood.com</strong>
                </p>
            </div>
        </div>
        <div class="container mx-auto px-4 md:px-6 max-w-6xl border-t border-white/5 mt-8 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-[10px] text-slate-500 font-semibold tracking-wider uppercase">
            <span>&copy; {{ date('Y') }} Kuala Seafood Restaurant. All Rights Reserved.</span>
            <span>Akademik TA: Rancang Bangun Sistem Informasi Restoran</span>
        </div>
    </footer>

</body>
</html>
