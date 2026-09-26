@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    
    <!-- Header Status -->
    <div class="p-6 text-center border-b border-gray-100 bg-gradient-to-b from-blue-50 to-white">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-blue-600">
            🍽️
        </div>
        <h1 class="text-xl font-bold text-gray-800">Status Pesanan Anda</h1>
        <p class="text-xs text-gray-500 mt-1">ID Pesanan: #{{ $order->id_order }}</p>

        <!-- Status Pill -->
        <div class="mt-4 inline-block">
            @if($order->status === 'diproses')
                <span class="bg-yellow-100 text-yellow-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5 animate-pulse">
                    ⏳ Diproses Admin
                </span>
            @elseif($order->status === 'selesai')
                <span class="bg-green-100 text-green-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5">
                    ✅ Selesai disajikan
                </span>
            @else
                <span class="bg-red-100 text-red-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5">
                    ❌ Dibatalkan
                </span>
            @endif
        </div>
    </div>

    <!-- Order Detail Section -->
    <div class="p-6 space-y-4">
        <div>
            <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Detail Pelanggan</h2>
            <div class="mt-2 text-sm text-gray-700 space-y-1">
                <p><span class="font-medium text-gray-500">Nama:</span> {{ $order->nama_pelanggan }}</p>
                <p><span class="font-medium text-gray-500">Nomor Meja:</span> {{ $order->table ? $order->table->nomor_meja : 'Tidak Diketahui' }}</p>
                <p><span class="font-medium text-gray-500">Tanggal:</span> {{ \Carbon\Carbon::parse($order->tanggal)->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Item Pesanan</h2>
            <ul class="divide-y divide-gray-100">
                @foreach($order->orderDetails as $detail)
                    <li class="py-3 flex justify-between items-center text-sm">
                        <div>
                            <p class="font-bold text-gray-800">{{ $detail->menu->nama_menu }}</p>
                            <p class="text-xs text-gray-500">Rp {{ number_format($detail->harga, 0, ',', '.') }} x {{ $detail->jumlah }}</p>
                        </div>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Total Price -->
        <div class="border-t border-gray-100 pt-4 flex justify-between items-center">
            <span class="text-base font-extrabold text-gray-800">Total Pembayaran</span>
            <span class="text-lg font-black text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Back to Menu Button -->
    <div class="p-6 bg-gray-50 border-t border-gray-100 text-center">
        <a href="/menu" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center justify-center gap-1">
            &larr; Kembali ke Menu
        </a>
    </div>

</div>
@endsection
