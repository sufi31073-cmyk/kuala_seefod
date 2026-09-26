@props([
    'orderUrl' => url('/menu'),
    'browseUrl' => url('/menu'),
    'pastaImage' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?auto=format&fit=crop&w=1200&q=85',
    'burgerImage' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=700&q=85',
    'saladImage' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=500&q=85',
])

<section
    aria-labelledby="restaurant-hero-title"
    class="relative -mt-8 -mx-4 overflow-hidden bg-[#fdf8f3] sm:-mx-6 lg:h-[calc(100svh-6.5rem)]"
>
    <div class="mx-auto grid max-w-7xl items-center lg:h-full lg:grid-cols-12 mt-8">
        <div class="relative z-10 px-6 py-14 sm:px-10 sm:py-16 lg:col-span-5 lg:flex lg:h-full lg:flex-col lg:justify-center lg:py-8">
            <p class="font-[Poppins] text-base font-medium italic text-slate-700 sm:text-lg">
                Cita rasa terbaik,
            </p>

            <h1
                id="restaurant-hero-title"
                class="mt-1 font-[Poppins] text-4xl font-extrabold leading-[1.03] tracking-tight text-slate-950 sm:text-5xl lg:text-5xl"
            >
                Diantar
                <span class="relative block w-fit text-[#e85d2a]">
                    Ke Meja Anda
                    <span aria-hidden="true" class="absolute -right-7 top-0 text-3xl font-medium sm:-right-8 sm:text-4xl">♡</span>
                </span>
            </h1>

            <p class="mt-5 max-w-md text-sm leading-6 text-slate-600 sm:text-base">
                Nikmati hidangan seafood segar dan favorit Anda, disiapkan dengan sepenuh hati lalu disajikan hangat untuk pengalaman makan terbaik.
            </p>

            <div class="mt-7 flex flex-wrap gap-3" aria-label="Aksi pemesanan">
                <a
                    href="{{ $orderUrl }}"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#e85d2a] px-6 py-3 text-sm font-bold text-white shadow-sm shadow-orange-900/20 transition hover:bg-[#ca481b] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e85d2a]"
                >
                    Pesan Sekarang
                    <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                </a>
                <a
                    href="{{ $browseUrl }}"
                    class="inline-flex min-h-12 items-center justify-center rounded-full border border-slate-300 bg-white/80 px-6 py-3 text-sm font-bold text-slate-800 transition hover:border-[#e85d2a] hover:text-[#e85d2a] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e85d2a]"
                >
                    Jelajahi Menu
                </a>
            </div>

            <div class="mt-8 flex items-center gap-3">
                <div class="flex -space-x-2" aria-hidden="true">
                    @foreach ([12, 32, 47, 49] as $avatar)
                        <img
                            src="https://i.pravatar.cc/80?img={{ $avatar }}"
                            alt=""
                            width="36"
                            height="36"
                            class="size-9 rounded-full border-2 border-[#fdf8f3] object-cover"
                        >
                    @endforeach
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">10.000+ <span class="font-normal text-slate-500">pelanggan puas</span></p>
                    <p class="mt-0.5 text-xs tracking-wide text-amber-500" aria-label="Rating lima dari lima bintang">
                        <span aria-hidden="true">★★★★★</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="relative min-h-96 overflow-hidden bg-[#eee5dc] sm:min-h-[32rem] lg:col-span-7 lg:min-h-0 lg:h-full">
            <img
                src="{{ $pastaImage }}"
                alt="Pasta seafood dengan ayam panggang"
                width="1200"
                height="900"
                fetchpriority="high"
                class="absolute inset-0 size-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#fdf8f3]/35 via-transparent to-transparent"></div>

            <img
                src="{{ $saladImage }}"
                alt=""
                width="260"
                height="260"
                class="absolute -right-7 -top-9 hidden size-44 rounded-full border-4 border-white object-cover shadow-lg sm:block lg:size-52"
            >
            <img
                src="{{ $burgerImage }}"
                alt=""
                width="400"
                height="400"
                class="absolute -bottom-11 -right-10 size-52 rounded-full border-4 border-white object-cover shadow-xl sm:size-64 lg:size-72"
            >

            <!-- <div class="absolute left-5 top-5 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-lg shadow-slate-900/10 sm:left-8 sm:top-10" role="status">
                <span class="flex size-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                    <i class="fa-solid fa-motorcycle" aria-hidden="true"></i>
                </span>
                <span>
                    <span class="block text-[11px] font-semibold text-slate-600">Pengiriman cepat</span>
                    <span class="block text-base font-extrabold leading-5 text-[#e85d2a]">30 menit</span>
                </span>
            </div>
        </div> -->
    </div>
</section>
