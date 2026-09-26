@extends('layouts.kasir')

@section('kasir_content')
<div class="space-y-6">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Proses Pembayaran Pesanan</h1>
            <p class="text-slate-400 text-xs mt-1">Konfirmasi pelunasan tagihan porsi pesanan meja pelanggan</p>
        </div>
        <a href="/kasir/dashboard" class="text-xs text-blue-600 hover:text-blue-700 font-extrabold flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke List
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Order items list (2/3 width) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items list -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
                <h2 class="text-xs font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3 flex items-center gap-2 uppercase tracking-wider">
                    <i class="fa-solid fa-utensils text-navy-900"></i> Rincian Hidangan Porsi
                </h2>
                <div class="divide-y divide-slate-50">
                    @foreach($order->orderItems as $item)
                        <div class="py-3.5 flex justify-between items-center text-xs">
                            <div>
                                <span class="font-bold text-slate-900 text-xs block">{{ $item->menu->name }}</span>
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

            <!-- Customer uploaded receipt preview -->
            @if($order->payment && $order->payment->notes && (str_contains($order->payment->notes, '.jpg') || str_contains($order->payment->notes, '.png') || str_contains($order->payment->notes, '.jpeg')))
                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 space-y-3">
                    <h2 class="text-xs font-bold text-slate-900 flex items-center gap-2 uppercase tracking-wider">
                        <i class="fa-solid fa-image text-navy-900"></i> Bukti Bayar Unggahan Pelanggan
                    </h2>
                    <div class="bg-slate-50 p-2.5 rounded-2xl border border-slate-150 max-w-xs overflow-hidden">
                        <img src="{{ asset('storage/' . $order->payment->notes) }}" alt="Bukti Transfer" class="w-full h-auto rounded-xl">
                    </div>
                    <p class="text-[10px] text-slate-400 font-light leading-relaxed">Silakan periksa nominal transfer mutasi rekening bank Anda untuk kecocokan.</p>
                </div>
            @endif
        </div>

        <!-- Right: Invoicing summary & confirm form (1/3 width) -->
        <div class="space-y-6">
            <!-- Receipt/Total payment summary -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100 h-fit space-y-6 text-xs text-slate-650">
                <h2 class="text-xs font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2 uppercase tracking-wider">
                    <i class="fa-solid fa-receipt text-navy-900"></i> Ringkasan Invoice
                </h2>
                <div class="space-y-3.5">
                    <div class="flex justify-between">
                        <span>No. Transaksi:</span>
                        <strong class="text-slate-950 font-mono font-bold">{{ $order->order_number }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Meja:</span>
                        <strong class="text-orange-500 font-extrabold">Meja {{ $order->table->table_number ?? '-' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Customer:</span>
                        <strong class="text-slate-950 font-semibold">{{ $order->user->name ?? 'Guest' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Metode Pilih:</span>
                        <strong class="text-slate-950 uppercase">{{ $order->payment->payment_method ?? 'Cash (Default)' }}</strong>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 space-y-3.5">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak (10%):</span>
                        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Service Charge (5%):</span>
                        <span>Rp {{ number_format($order->service_charge, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-100 pt-3.5 text-sm">
                        <span class="font-bold text-slate-950">Total Tagihan:</span>
                        <strong class="text-blue-900 font-black text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Payment approval action -->
                @if($order->payment_status === 'unpaid')
                    <form action="/kasir/orders/{{ $order->id }}/pay" method="POST" class="pt-4 border-t border-slate-100 space-y-4">
                        @csrf
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Metode Pembayaran</label>
                            <select name="payment_method" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                                <option value="cash" {{ ($order->payment->payment_method ?? 'cash') === 'cash' ? 'selected' : '' }}>Cash / Tunai</option>
                                <option value="transfer" {{ ($order->payment->payment_method ?? '') === 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="qris" {{ ($order->payment->payment_method ?? '') === 'qris' ? 'selected' : '' }}>QRIS</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3.5 rounded-xl text-xs shadow-md shadow-emerald-650/20 transition duration-200 flex items-center justify-center gap-1.5 uppercase tracking-wider">
                            <i class="fa-solid fa-circle-check"></i> Konfirmasi Lunas
                        </button>
                    </form>
                @else
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3.5 text-center text-[10px] font-black uppercase tracking-wider">
                        <i class="fa-solid fa-circle-check text-emerald-500 mr-0.5"></i> Pembayaran Lunas
                    </div>
                    <a href="/kasir/orders/{{ $order->id }}/receipt" target="_blank" class="w-full bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold py-3 rounded-xl shadow-xs transition block text-center uppercase tracking-wider text-[10px]">
                        <i class="fa-solid fa-print mr-1"></i> Cetak Struk
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
