@extends('layouts.app')

@section('content')
<div class="space-y-8">
    
    <!-- Welcome Header Banner -->
    <div class="bg-navy-900 text-white rounded-xl p-6 md:p-8 border border-gold/25 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm">
        <div>
            <h1 class="text-xl md:text-2xl font-normal font-serif text-white">Selamat Datang, {{ $user->name }}!</h1>
            <p class="text-xs text-slate-400 mt-1 font-light">Kelola pesanan masakan laut dan reservasi meja Anda di panel pelanggan Kuala Seafood</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="/menu" class="bg-coral-600 hover:bg-coral-700 text-white text-xs font-bold px-5 py-3 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 uppercase tracking-wider">
                <i class="fa-solid fa-utensils mr-1"></i> Pesan Makanan
            </a>
            <a href="/reservation" class="bg-white/10 hover:bg-white/20 text-white text-xs font-bold px-5 py-3 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 uppercase tracking-wider hover:text-gold">
                <i class="fa-solid fa-chair mr-1"></i> Booking Meja
            </a>
        </div>
    </div>

    <!-- Active Table & Session Info -->
    @if($activeTable)
        <div class="bg-gold-50/20 border border-gold/15 text-gold-900 rounded-xl p-4.5 shadow-xs flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 bg-gold text-navy-900 rounded-full flex items-center justify-center text-[10px] shadow-sm animate-pulse">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="text-xs text-gold-950 font-light">
                    <span class="font-bold">Meja Makan Terhubung:</span> Anda sedang menggunakan <strong class="font-bold">{{ $activeTable->table_number }}</strong> (Lokasi: {{ $activeTable->location ?? 'Area Utama' }}).
                </div>
            </div>
            <a href="/menu" class="text-xs text-gold font-bold underline hover:no-underline uppercase tracking-widest">Pesan Hidangan</a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Active Orders & Reservations (2/3 width) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Active Orders -->
            <div class="bg-white rounded-xl p-6 border border-slate-200/40 shadow-xs">
                <h2 class="text-xs font-bold text-navy-900 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3 uppercase tracking-widest">
                    <i class="fa-solid fa-clock-rotate-left text-gold"></i> Pesanan Hidangan Aktif
                </h2>
                
                @forelse($activeOrders as $order)
                    <div class="p-5 bg-[#fbfbf9] border border-slate-200/40 rounded-xl mb-4 space-y-5">
                        <div class="flex justify-between items-start text-xs">
                            <div>
                                <span class="font-mono font-bold text-navy-900 text-sm block">{{ $order->order_number }}</span>
                                <span class="text-slate-400 block mt-1 font-light">Meja: {{ $order->table->table_number }} | {{ date('d M Y, H:i', strtotime($order->ordered_at)) }} WIB</span>
                            </div>
                            <div class="text-right space-y-1">
                                <span class="font-bold text-coral-600 text-sm block">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block border
                                    @if($order->payment_status === 'paid') bg-green-50 text-green-700 border-green-200/50
                                    @elseif($order->payment_status === 'unpaid') bg-amber-50 text-amber-705 border-amber-200/50
                                    @else bg-red-50 text-red-700 border-red-200/50 @endif">
                                    {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'unpaid' ? 'Belum Bayar' : 'Batal') }}
                                </span>
                            </div>
                        </div>

                        <!-- Progress Bar/Indicator -->
                        <div class="pt-4 border-t border-slate-200/30">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mb-4">Progress Persiapan Dapur</span>
                            <div class="grid grid-cols-5 text-center text-[9px] font-bold text-slate-400 relative">
                                <!-- Line background -->
                                <div class="absolute top-2.5 left-8 right-8 h-0.5 bg-slate-200 -z-10"></div>
                                
                                @php 
                                    $states = ['pending', 'confirmed', 'processing', 'ready', 'completed'];
                                    $currentIdx = array_search($order->order_status, $states);
                                @endphp

                                @foreach(['Pesan', 'Diterima', 'Dimasak', 'Siap Saji', 'Selesai'] as $idx => $label)
                                    <div class="flex flex-col items-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center border-2 mb-1.5 transition duration-300
                                            @if($idx <= $currentIdx) bg-gold border-gold text-navy-900 @else bg-white border-slate-300 text-slate-300 @endif">
                                            @if($idx < $currentIdx) <i class="fa-solid fa-check text-[7px] font-bold"></i> @else <span class="text-[7px] font-bold">{{ $idx+1 }}</span> @endif
                                        </div>
                                        <span class="text-[8px] tracking-wider uppercase @if($idx <= $currentIdx) text-navy-900 font-bold @else text-slate-400 @endif">{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-3 border-t border-slate-200/30 text-xs">
                            <a href="/customer/orders/{{ $order->id }}" class="text-gold font-bold hover:text-gold-700 transition flex items-center gap-1 uppercase tracking-widest text-[10px]">
                                <i class="fa-solid fa-circle-info text-[9px]"></i> Rincian Pesanan
                            </a>
                            
                            @if($order->payment_status === 'unpaid' && !$order->payment)
                                <a href="/customer/orders/{{ $order->id }}/pay" class="bg-coral-600 hover:bg-coral-700 text-white font-bold px-4 py-2 rounded-lg transition-all duration-300 transform hover:-translate-y-0.5 text-[10px] uppercase tracking-wider">
                                    <i class="fa-solid fa-wallet"></i> Bayar
                                </a>
                            @elseif($order->payment_status === 'unpaid' && $order->payment && $order->payment->status === 'pending')
                                <span class="text-[10px] text-gold-700 font-bold flex items-center gap-1 uppercase tracking-widest"><i class="fa-solid fa-spinner fa-spin"></i> Menunggu Verifikasi Staf</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-slate-400 text-xs space-y-2">
                        <i class="fa-solid fa-receipt text-2xl text-slate-300 block"></i>
                        <span class="block font-light">Belum ada transaksi pesanan makanan aktif saat ini.</span>
                    </div>
                @endforelse
            </div>

            <!-- Active Reservations -->
            <div class="bg-white rounded-xl p-6 border border-slate-200/40 shadow-xs">
                <h2 class="text-xs font-bold text-navy-900 mb-6 flex items-center gap-2 border-b border-slate-100 pb-3 uppercase tracking-widest">
                    <i class="fa-solid fa-chair text-gold"></i> Reservasi Meja Aktif
                </h2>
                
                @forelse($activeReservations as $resv)
                    <div class="p-4 bg-[#fbfbf9] border border-slate-200/40 rounded-xl mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs">
                        <div class="space-y-1">
                            <span class="font-mono font-bold text-navy-900 block text-sm">{{ $resv->reservation_code }}</span>
                            <span class="text-slate-400 block font-light">Meja: {{ $resv->table->table_number }} | Tamu: {{ $resv->guest_count }} Orang</span>
                            <span class="text-slate-550 block font-semibold"><i class="fa-solid fa-calendar mr-1 text-slate-450"></i> Jadwal: {{ date('d-m-Y', strtotime($resv->reservation_date)) }} jam {{ $resv->reservation_time }} WIB</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase border
                                @if($resv->status === 'pending') bg-amber-50 text-amber-700 border-amber-200/50
                                @elseif($resv->status === 'confirmed') bg-green-50 text-green-700 border-green-200/50
                                @else bg-slate-50 text-slate-600 border-slate-200/50 @endif">
                                {{ $resv->status === 'pending' ? 'Menunggu Konfirmasi' : ($resv->status === 'confirmed' ? 'Disetujui' : $resv->status) }}
                            </span>
                            @if($resv->status === 'pending')
                                <form action="/customer/reservations/{{ $resv->id }}/cancel" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?');">
                                    @csrf
                                    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 font-bold px-3 py-1.5 rounded-lg transition text-[9px] uppercase tracking-wider border border-red-200/30">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-slate-400 text-xs space-y-2">
                        <i class="fa-solid fa-calendar text-2xl text-slate-300 block"></i>
                        <span class="block font-light">Belum ada reservasi meja aktif saat ini.</span>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Past History Quick list & Profile (1/3 width) -->
        <div class="space-y-8">
            <!-- Customer Profile Card -->
            <div class="bg-white rounded-xl p-6 border border-slate-200/40 shadow-xs text-center">
                <div class="w-16 h-16 bg-navy-900 border border-gold/25 text-gold rounded-xl flex items-center justify-center text-2xl font-black mx-auto mb-4 shadow-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3 class="font-bold text-navy-900 text-xs uppercase tracking-widest leading-snug">{{ $user->name }}</h3>
                <span class="text-[11px] text-slate-400 block mt-0.5 font-light">{{ $user->email }}</span>
                <span class="text-[11px] text-slate-500 block mt-1.5 font-bold"><i class="fa-solid fa-phone mr-1 text-slate-400"></i> {{ $user->phone }}</span>
                <div class="mt-6 border-t border-slate-100 pt-4">
                    <a href="/customer/profile" class="text-[10px] text-gold hover:text-gold-700 font-bold uppercase tracking-widest flex items-center justify-center gap-1">
                        <i class="fa-solid fa-user-pen text-[9px]"></i> Edit Profil Akun
                    </a>
                </div>
            </div>

            <!-- Past Orders history list -->
            <div class="bg-white rounded-xl p-6 border border-slate-200/40 shadow-xs space-y-4">
                <h2 class="text-xs font-bold text-navy-900 border-b border-slate-100 pb-3 flex items-center justify-between uppercase tracking-widest">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-receipt text-gold"></i> Riwayat Transaksi</span>
                    <a href="/customer/orders" class="text-[9px] text-gold font-bold hover:underline">Semua</a>
                </h2>
                
                <div class="divide-y divide-slate-100">
                    @forelse($pastOrders as $order)
                        <a href="/customer/orders/{{ $order->id }}" class="py-3 block hover:bg-slate-50 rounded-xl px-2 transition text-xs">
                            <div class="flex justify-between items-center">
                                <strong class="text-navy-900 font-mono font-bold">{{ $order->order_number }}</strong>
                                <span class="font-bold text-coral-650">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[10px] text-slate-400 mt-1">
                                <span class="font-semibold font-light">{{ date('d/m/Y', strtotime($order->ordered_at)) }}</span>
                                <span class="uppercase font-bold text-[8px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded">{{ $order->order_status }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="py-4 text-center text-slate-450 text-xs">
                            Belum ada riwayat pesanan.
                        </div>
                    @endforelse
                </div>
                
                <div class="pt-2">
                    {{ $pastOrders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
