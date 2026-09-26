@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900"><i class="fa-solid fa-receipt text-blue-900"></i> Riwayat Pesanan</h1>
            <p class="text-slate-500 text-xs mt-1">Daftar semua pesanan hidangan Anda di Kuala Seafood</p>
        </div>
        <a href="/customer/dashboard" class="text-xs text-blue-600 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center text-slate-500 border border-slate-100 shadow-sm">
            <i class="fa-solid fa-ban text-4xl text-slate-300 mb-3"></i>
            <p class="text-sm font-semibold">Anda belum memiliki riwayat pesanan.</p>
            <p class="text-xs text-slate-400 mt-1">Silakan scan QR meja dan lakukan pemesanan di menu kami.</p>
            <div class="mt-6">
                <a href="/menu" class="bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold px-6 py-2.5 rounded-xl transition">
                    Lihat Daftar Menu
                </a>
            </div>
        </div>
    @else
        <!-- Orders list -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100 divide-y divide-slate-100">
            @foreach($orders as $order)
                <div class="p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:bg-slate-50 transition">
                    <div class="space-y-1 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="font-black text-slate-900 text-sm">{{ $order->order_number }}</span>
                            <span class="bg-blue-50 text-blue-950 text-[10px] font-bold px-2 py-0.5 rounded">
                                Meja: {{ $order->table->table_number ?? '-' }}
                            </span>
                        </div>
                        <span class="text-slate-400 block">{{ date('d M Y, H:i', strtotime($order->ordered_at)) }} WIB</span>
                        <div class="flex gap-2 pt-1.5">
                            <!-- Order Status badge -->
                            <span class="text-[9px] font-bold px-2 py-0.5 rounded-full uppercase
                                @if($order->order_status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->order_status === 'confirmed') bg-blue-100 text-blue-800
                                @elseif($order->order_status === 'processing') bg-indigo-100 text-indigo-800
                                @elseif($order->order_status === 'ready') bg-teal-100 text-teal-800
                                @elseif($order->order_status === 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                Status: {{ $order->order_status }}
                            </span>

                            <!-- Payment Status badge -->
                            <span class="text-[9px] font-bold px-2 py-0.5 rounded-full uppercase
                                @if($order->payment_status === 'paid') bg-green-100 text-green-800
                                @elseif($order->payment_status === 'unpaid') bg-amber-100 text-amber-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'unpaid' ? 'Belum Bayar' : 'Batal') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-6">
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 block">Total Pembayaran</span>
                            <strong class="text-blue-900 text-base font-black">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </div>
                        <a href="/customer/orders/{{ $order->id }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl transition flex items-center gap-1">
                            Detail <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
