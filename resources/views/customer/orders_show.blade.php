@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900"><i class="fa-solid fa-receipt text-blue-900"></i> Rincian Pesanan</h1>
            <p class="text-slate-500 text-xs mt-1">Detail porsi pesanan dan status pembayaran Anda</p>
        </div>
        <a href="/customer/orders" class="text-xs text-blue-600 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Riwayat Pesanan
        </a>
    </div>

    <!-- Progress Timeline Block -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 space-y-4">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider text-slate-400">Progress Dapur Restoran</h2>
        
        <div class="grid grid-cols-5 text-center text-[10px] font-bold text-slate-400 relative pt-4">
            <!-- Line background -->
            <div class="absolute top-6 left-12 right-12 h-1 bg-slate-200 -z-10"></div>
            
            @php 
                $states = ['pending', 'confirmed', 'processing', 'ready', 'completed'];
                $currentIdx = array_search($order->order_status, $states);
            @endphp

            @foreach(['Pesanan Dibuat', 'Dikonfirmasi', 'Diproses', 'Siap Saji', 'Selesai'] as $idx => $label)
                <div class="flex flex-col items-center">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center border-2 mb-2
                        @if($idx <= $currentIdx) bg-blue-900 border-blue-900 text-white @else bg-white border-slate-300 text-slate-300 @endif">
                        @if($idx < $currentIdx) <i class="fa-solid fa-check text-[9px]"></i> @else <span class="text-[9px]">{{ $idx+1 }}</span> @endif
                    </div>
                    <span class="@if($idx <= $currentIdx) text-blue-900 font-bold @else text-slate-400 @endif">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Items list -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i class="fa-solid fa-utensils text-blue-900"></i> Hidangan yang Dipesan
                </h2>
                <div class="divide-y divide-slate-100">
                    @foreach($order->orderItems as $item)
                        <div class="py-4 flex gap-4 items-center">
                            <!-- Mini Image -->
                            <div class="w-12 h-12 bg-slate-50 rounded-lg overflow-hidden border border-slate-100 flex-shrink-0 flex items-center justify-center">
                                @php
                                    $itemSmartImg = getSmartMenuImage($item->menu->name ?? '', $item->menu->image ?? null);
                                    $itemFallback = getSmartMenuImage($item->menu->name ?? '', null);
                                @endphp
                                <img src="{{ $itemSmartImg }}" onerror="this.onerror=null; this.src='{{ $itemFallback }}';" alt="{{ $item->menu->name ?? 'Menu' }}" class="w-full h-full object-cover">
                            </div>
                            <!-- Item Text -->
                            <div class="flex-grow text-xs">
                                <h4 class="font-bold text-slate-900">{{ $item->menu->name }}</h4>
                                <span class="text-slate-400 block mt-0.5">{{ $item->quantity }} Porsi x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                @if(!empty($item->notes))
                                    <span class="text-[10px] text-orange-600 block mt-0.5"><i class="fa-solid fa-note-sticky mr-1"></i> Catatan: {{ $item->notes }}</span>
                                @endif
                            </div>
                            <span class="font-black text-blue-900 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right: Invoice & Payment Details -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 space-y-6 text-xs text-slate-600">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-900"></i> Metadata Transaksi
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span>No. Transaksi:</span>
                        <strong class="text-slate-900 font-mono">{{ $order->order_number }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Waktu Pesan:</span>
                        <strong class="text-slate-900">{{ date('d M Y, H:i', strtotime($order->ordered_at)) }} WIB</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Meja Restoran:</span>
                        <strong class="text-orange-500 font-bold"><i class="fa-solid fa-utensils"></i> Meja {{ $order->table->table_number ?? '-' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Status Pembayaran:</span>
                        <span class="font-bold uppercase text-[10px] px-2 py-0.5 rounded-full 
                            @if($order->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($order->payment_status === 'unpaid') bg-amber-100 text-amber-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'unpaid' ? 'Belum Bayar' : 'Batal') }}
                        </span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 space-y-3">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <strong class="text-slate-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak (10%):</span>
                        <strong class="text-slate-900">Rp {{ number_format($order->tax, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya Layanan (5%):</span>
                        <strong class="text-slate-900">Rp {{ number_format($order->service_charge, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-sm">
                        <span class="font-bold text-slate-950">Total Bayar:</span>
                        <strong class="text-blue-900 font-black text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Payment upload action block -->
                @if($order->payment_status === 'unpaid')
                    <div class="pt-4 border-t border-slate-100">
                        @if($order->payment && $order->payment->status === 'pending')
                            <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-xl p-3 text-center text-[10px]">
                                <i class="fa-solid fa-spinner fa-spin mr-1"></i> Bukti bayar ({{ strtoupper($order->payment->payment_method) }}) sudah diunggah. Menunggu konfirmasi kasir.
                            </div>
                        @else
                            <a href="/customer/orders/{{ $order->id }}/pay" class="w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-bold py-2.5 rounded-xl shadow-md transition block">
                                <i class="fa-solid fa-credit-card mr-1"></i> Unggah Bukti Pembayaran
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
