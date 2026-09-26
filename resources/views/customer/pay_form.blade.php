@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl p-6 md:p-8 border border-slate-200/40 shadow-xs" x-data="{ method: 'cash' }">
    <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-3">
        <h1 class="text-xl font-normal text-navy-900 font-serif"><i class="fa-solid fa-wallet text-gold mr-1.5"></i> Pembayaran Pesanan</h1>
        <a href="/customer/orders/{{ $order->id }}" class="text-xs text-gold hover:text-gold-700 hover:underline uppercase tracking-widest font-bold">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl shadow-xs mb-6 text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-[#fbfbf9] p-4 rounded-lg mb-6 text-xs leading-relaxed text-slate-600 border border-slate-200/30">
        <div class="flex justify-between mb-1">
            <span>Nomor Pesanan:</span>
            <strong class="text-navy-900 font-mono font-bold">{{ $order->order_number }}</strong>
        </div>
        <div class="flex justify-between mb-1">
            <span>Meja Restoran:</span>
            <strong class="text-navy-900 font-bold">Meja {{ $order->table->table_number }}</strong>
        </div>
        <div class="flex justify-between border-t border-slate-200 pt-2 text-sm mt-2">
            <span class="font-bold text-navy-900">Total Tagihan:</span>
            <strong class="text-coral-600 font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    </div>

    <form action="/customer/orders/{{ $order->id }}/pay/process" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <!-- Select Payment Method -->
        <div>
            <label class="block text-xs font-bold text-navy-900 uppercase mb-3 tracking-widest">Pilih Metode Pembayaran</label>
            <div class="grid grid-cols-3 gap-3">
                <!-- Cash -->
                <label class="border rounded-xl p-3 flex flex-col items-center justify-center text-center cursor-pointer transition duration-200"
                       :class="method === 'cash' ? 'border-gold bg-gold-50/20' : 'border-slate-200'">
                    <input type="radio" name="payment_method" value="cash" class="sr-only" @click="method = 'cash'" checked>
                    <i class="fa-solid fa-money-bill-wave text-xl transition" :class="method === 'cash' ? 'text-gold' : 'text-slate-400'"></i>
                    <span class="text-[10px] font-bold mt-1 text-navy-900">Cash / Tunai</span>
                </label>
                <!-- Transfer -->
                <label class="border rounded-xl p-3 flex flex-col items-center justify-center text-center cursor-pointer transition duration-200"
                       :class="method === 'transfer' ? 'border-gold bg-gold-50/20' : 'border-slate-200'">
                    <input type="radio" name="payment_method" value="transfer" class="sr-only" @click="method = 'transfer'">
                    <i class="fa-solid fa-building-columns text-xl transition" :class="method === 'transfer' ? 'text-gold' : 'text-slate-400'"></i>
                    <span class="text-[10px] font-bold mt-1 text-navy-900">Bank Transfer</span>
                </label>
                <!-- QRIS -->
                <label class="border rounded-xl p-3 flex flex-col items-center justify-center text-center cursor-pointer transition duration-200"
                       :class="method === 'qris' ? 'border-gold bg-gold-50/20' : 'border-slate-200'">
                    <input type="radio" name="payment_method" value="qris" class="sr-only" @click="method = 'qris'">
                    <i class="fa-solid fa-qrcode text-xl transition" :class="method === 'qris' ? 'text-gold' : 'text-slate-400'"></i>
                    <span class="text-[10px] font-bold mt-1 text-navy-900">QRIS Cashless</span>
                </label>
            </div>
        </div>

        <!-- Cash Instructions -->
        <div x-show="method === 'cash'" class="bg-gold-50/20 border border-gold/15 p-4 rounded-xl text-xs text-gold-950 space-y-1">
            <h4 class="font-bold mb-1"><i class="fa-solid fa-circle-info text-gold"></i> Panduan Pembayaran Cash</h4>
            <p class="text-slate-655 font-light">Silakan menuju kasir terdekat dan sebutkan nomor pesanan Anda: <strong class="font-bold text-navy-900">{{ $order->order_number }}</strong> atau nomor meja: <strong class="font-bold text-navy-900">{{ $order->table->table_number }}</strong>.</p>
        </div>

        <!-- Transfer Instructions -->
        <div x-show="method === 'transfer'" class="bg-gold-50/20 border border-gold/15 p-4 rounded-xl text-xs text-gold-950 space-y-2" x-cloak>
            <h4 class="font-bold"><i class="fa-solid fa-circle-info text-gold"></i> Nomor Rekening Bank Kuala Seafood</h4>
            <div class="space-y-1 font-light text-slate-600">
                <div>• Bank BCA: <strong class="font-bold text-navy-900">883-992-100-2</strong> (a.n. PT Kuala Seafood)</div>
                <div>• Bank Mandiri: <strong class="font-bold text-navy-900">112-0099-231-11</strong> (a.n. PT Kuala Seafood)</div>
            </div>
            <p class="text-[10px] text-gold-700 mt-2 font-semibold">Kirim sesuai total tagihan lalu unggah struk di bawah ini.</p>
        </div>

        <!-- QRIS Instructions -->
        <div x-show="method === 'qris'" class="bg-gold-50/20 border border-gold/15 p-4 rounded-xl text-xs text-gold-950 flex flex-col items-center gap-3" x-cloak>
            <h4 class="font-bold self-start"><i class="fa-solid fa-circle-info text-gold"></i> Scan Barcode QRIS Kuala Seafood</h4>
            <!-- QRIS Mock image container -->
            <div class="bg-white p-3 rounded-lg border border-slate-200 w-32 h-32 flex items-center justify-center shadow-xs">
                <i class="fa-solid fa-qrcode text-6xl text-slate-800"></i>
            </div>
            <p class="text-[10px] text-slate-500 text-center font-light">Silakan scan kode QRIS restoran di atas menggunakan aplikasi dompet digital (GoPay, OVO, Dana, LinkAja) atau M-Banking Anda.</p>
        </div>

        <!-- File Receipt Upload for non-cash -->
        <div x-show="method !== 'cash'" x-cloak>
            <label class="block text-xs font-bold text-navy-900 uppercase mb-2 tracking-widest">Unggah Bukti Pembayaran / Struk</label>
            <input type="file" name="receipt" class="w-full bg-[#fbfbf9] border border-slate-200 rounded-lg px-4 py-2.5 text-xs focus:outline-none focus:border-gold text-navy-900">
            <span class="text-[10px] text-slate-400 block mt-1">Format: JPG, JPEG, PNG. Ukuran file maksimal 2 MB.</span>
        </div>

        <button type="submit" class="w-full bg-navy-900 hover:bg-gold-700 hover:text-navy-900 text-white font-bold py-3.5 rounded-xl transition duration-300 text-xs uppercase tracking-wider shadow-sm">
            Konfirmasi & Kirim Pembayaran
        </button>
    </form>
</div>
@endsection
