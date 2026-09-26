@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Rincian Transaksi Pesanan</h1>
            <p class="text-slate-400 text-xs mt-1">Detail pesanan dan status pemrosesan dapur</p>
        </div>
        <a href="/admin/orders" class="text-xs text-blue-600 hover:text-blue-700 font-extrabold flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Order items list -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
                <h2 class="text-xs font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3 flex items-center gap-2 uppercase tracking-wider">
                    <i class="fa-solid fa-utensils text-navy-900"></i> Hidangan yang Dipesan
                </h2>
                <div class="divide-y divide-slate-100">
                    @foreach($order->orderItems as $item)
                        <div class="py-4 flex gap-4 items-center text-xs">
                            <div class="w-10 h-10 bg-slate-50 rounded-lg overflow-hidden border border-slate-100 flex-shrink-0 flex items-center justify-center text-slate-300">
                                @php
                                    $itemSmartImg = getSmartMenuImage($item->menu->name ?? '', $item->menu->image ?? null);
                                    $itemFallback = getSmartMenuImage($item->menu->name ?? '', null);
                                @endphp
                                <img src="{{ $itemSmartImg }}" onerror="this.onerror=null; this.src='{{ $itemFallback }}';" alt="{{ $item->menu->name ?? 'Menu' }}" class="w-full h-full object-cover">
                             </div>
                            <div class="flex-grow">
                                <h4 class="font-bold text-slate-900 text-xs">{{ $item->menu->name }}</h4>
                                <span class="text-slate-400 block mt-1 font-semibold">{{ $item->quantity }} Porsi x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                @if($item->notes)
                                    <span class="text-[10px] text-orange-600 block mt-1 font-bold"><i class="fa-solid fa-note-sticky mr-1"></i> Catatan: {{ $item->notes }}</span>
                                @endif
                            </div>
                            <span class="font-black text-blue-900 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Notes -->
            @if($order->notes)
                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 text-xs space-y-3">
                    <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Catatan Tambahan Pelanggan</h2>
                    <p class="text-slate-600 bg-slate-50 p-4 rounded-xl border border-slate-100/50 leading-relaxed font-light">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Right: Status Update Form & Invoicing info -->
        <div class="space-y-6">
            <!-- Preparation Status Update block -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 space-y-4">
                <h2 class="text-xs font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2 uppercase tracking-wider">
                    <i class="fa-solid fa-circle-play text-navy-900"></i> Update Status Pesanan
                </h2>
                
                <form action="/admin/orders/{{ $order->id }}/status" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Dapur</label>
                        <select name="order_status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                            <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending (Dibuat)</option>
                            <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed (Dikonfirmasi)</option>
                            <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing (Diproses)</option>
                            <option value="ready" {{ $order->order_status === 'ready' ? 'selected' : '' }}>Ready (Siap Saji)</option>
                            <option value="completed" {{ $order->order_status === 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                            <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-navy-900 hover:bg-navy-950 text-white font-bold py-3 rounded-xl text-xs shadow-md transition uppercase tracking-wider">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Invoice Summary Card -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 space-y-6 text-xs text-slate-650">
                <h2 class="text-xs font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2 uppercase tracking-wider">
                    <i class="fa-solid fa-receipt text-navy-900"></i> Ringkasan Pembayaran
                </h2>
                <div class="space-y-3.5">
                    <div class="flex justify-between">
                        <span>No. Transaksi:</span>
                        <strong class="text-slate-950 font-mono font-bold">{{ $order->order_number }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Waktu Pesan:</span>
                        <strong class="text-slate-950 font-semibold">{{ date('d M Y, H:i', strtotime($order->ordered_at)) }} WIB</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Meja Makan:</span>
                        <strong class="text-orange-500 font-extrabold"><i class="fa-solid fa-utensils"></i> Meja {{ $order->table->table_number ?? '-' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Status Bayar:</span>
                        <span class="font-bold uppercase text-[9px] px-2.5 py-0.5 rounded-full inline-block
                            @if($order->payment_status === 'paid') bg-emerald-50 text-emerald-700
                            @elseif($order->payment_status === 'unpaid') bg-amber-50 text-amber-700
                            @else bg-rose-50 text-rose-700 @endif">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 space-y-3.5">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <strong class="text-slate-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak (10%):</span>
                        <strong class="text-slate-900">Rp {{ number_format($order->tax, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Service Charge (5%):</span>
                        <strong class="text-slate-900">Rp {{ number_format($order->service_charge, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between border-t border-slate-100 pt-3.5 text-sm">
                        <span class="font-bold text-slate-950">Total Akhir:</span>
                        <strong class="text-blue-900 font-black text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Receipt preview link -->
                @if($order->payment_status === 'paid')
                    <div class="pt-4 border-t border-slate-100">
                        <a href="/cashier/orders/{{ $order->id }}/receipt" target="_blank" class="w-full bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold py-3 rounded-xl shadow-xs transition block text-center uppercase tracking-wider text-[10px]">
                            <i class="fa-solid fa-print mr-1"></i> Buka/Cetak Struk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
