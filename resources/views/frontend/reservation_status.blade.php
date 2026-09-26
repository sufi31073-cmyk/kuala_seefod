@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    
    <!-- Header Status -->
    <div class="p-6 text-center border-b border-gray-100 bg-gradient-to-b from-blue-50 to-white">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-blue-600">
            
        </div>
        <h1 class="text-xl font-bold text-gray-800">Status Reservasi Anda</h1>
        <p class="text-xs text-gray-500 mt-1">ID Reservasi: #{{ $reservation->id_reservation }}</p>

        <!-- Status Pill -->
        <div class="mt-4 inline-block">
            @if($reservation->status === 'menunggu')
                <span class="bg-yellow-100 text-yellow-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5 animate-pulse">
                     Menunggu Konfirmasi
                </span>
            @elseif($reservation->status === 'diterima')
                <span class="bg-green-100 text-green-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5">
                     Reservasi Diterima
                </span>
            @elseif($reservation->status === 'ditolak')
                <span class="bg-red-100 text-red-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5">
                    ❌ Reservasi Ditolak
                </span>
            @else
                <span class="bg-gray-100 text-gray-800 text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-1.5">
                    🏁 Reservasi Selesai
                </span>
            @endif
        </div>
    </div>

    <!-- Reservation Detail Section -->
    <div class="p-6 space-y-4">
        <div>
            <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Detail Reservasi</h2>
            <div class="mt-2 text-sm text-gray-700 space-y-2">
                <p><span class="font-medium text-gray-500">Nama:</span> <span class="font-bold text-gray-800">{{ $reservation->nama }}</span></p>
                <p><span class="font-medium text-gray-500">No. Telepon:</span> {{ $reservation->no_telepon }}</p>
                <p><span class="font-medium text-gray-500">Meja Reservasi:</span> {{ $reservation->table ? $reservation->table->nomor_meja : 'Tidak Diketahui' }}</p>
                <p><span class="font-medium text-gray-500">Tanggal:</span> {{ \Carbon\Carbon::parse($reservation->tanggal)->translatedFormat('d F Y') }}</p>
                <p><span class="font-medium text-gray-500">Waktu:</span> {{ \Carbon\Carbon::parse($reservation->waktu)->format('H:i') }} WIB</p>
                <p><span class="font-medium text-gray-500">Jumlah Tamu:</span> {{ $reservation->jumlah_orang }} orang</p>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="p-6 bg-gray-50 border-t border-gray-100 text-center">
        <a href="/menu" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center justify-center gap-1">
            &larr; Kembali ke Menu
        </a>
    </div>

</div>
@endsection
