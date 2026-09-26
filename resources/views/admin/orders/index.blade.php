@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Kelola Pesanan Dapur</h1>
        <p class="text-slate-400 text-xs mt-1">Daftar semua transaksi pesanan makanan dan minuman dari meja</p>
    </div>

    <!-- Search & Filter box -->
    <div class="bg-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.01)] border border-slate-100/80">
        <form action="/admin/orders" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor pesanan, nama customer..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>

            <div class="sm:w-48">
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Siap Saji</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>

            <button type="submit" class="bg-navy-900 hover:bg-navy-950 text-white text-xs font-bold px-6 py-2 rounded-xl shadow transition uppercase tracking-wider">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="/admin/orders" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center justify-center transition uppercase tracking-wider">Clear</a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Nomor Pesanan</th>
                        <th class="py-3.5 px-6">Customer / Meja</th>
                        <th class="py-3.5 px-6">Waktu Pesan</th>
                        <th class="py-3.5 px-6">Total Harga</th>
                        <th class="py-3.5 px-6">Status Pesanan</th>
                        <th class="py-3.5 px-6">Pembayaran</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-mono font-bold text-slate-900 text-xs">{{ $order->order_number }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block text-xs">{{ $order->user->name ?? 'Guest' }}</span>
                                <span class="text-[10px] text-orange-500 font-black mt-1"><i class="fa-solid fa-utensils text-[8px] mr-1"></i> Meja {{ $order->table->table_number ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                <div class="font-semibold text-slate-700">{{ date('d M Y', strtotime($order->ordered_at)) }}</div>
                                <div class="text-[10px] mt-1 text-slate-400 font-bold">{{ date('H:i', strtotime($order->ordered_at)) }} WIB</div>
                            </td>
                            <td class="py-4 px-6 text-blue-900 font-black text-xs md:text-sm">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block
                                    @if($order->order_status === 'pending') bg-amber-50 text-amber-800
                                    @elseif($order->order_status === 'confirmed') bg-blue-50 text-blue-700
                                    @elseif($order->order_status === 'processing') bg-indigo-50 text-indigo-700
                                    @elseif($order->order_status === 'ready') bg-emerald-50 text-emerald-700
                                    @elseif($order->order_status === 'completed') bg-green-50 text-green-700
                                    @else bg-rose-50 text-rose-700 @endif">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase inline-block
                                    @if($order->payment_status === 'paid') bg-emerald-50 text-emerald-700
                                    @elseif($order->payment_status === 'unpaid') bg-amber-50 text-amber-700
                                    @else bg-rose-50 text-rose-700 @endif">
                                    {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'unpaid' ? 'Belum Bayar' : 'Batal') }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center">
                                    <a href="/admin/orders/{{ $order->id }}" class="bg-slate-50 hover:bg-blue-50 hover:text-blue-900 text-slate-500 font-bold px-3 py-2 rounded-xl border border-slate-100 transition uppercase tracking-wider text-[9px]" title="View details and update status">
                                        Rincian <i class="fa-solid fa-arrow-right text-[8px] ml-1"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data pesanan hidangan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-2">
        {{ $orders->links() }}
    </div>
</div>
@endsection
