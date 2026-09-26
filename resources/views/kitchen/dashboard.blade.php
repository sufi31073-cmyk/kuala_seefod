@extends('layouts.dapur')

@section('dapur_content')
<div class="space-y-7">

    {{-- ── Header ────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-navy-900 tracking-tight flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-orange-500/10 text-orange-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-fire-burner"></i>
                </span>
                Papan Dapur (Kitchen Display System)
            </h1>
            <p class="text-xs text-slate-500 mt-1 font-normal">Antrian pesanan masak real-time — otomatis diperbarui tiap 30 detik</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 text-xs text-slate-600 bg-white border border-slate-200 px-4 py-2 rounded-xl font-medium shadow-xs">
                <i class="fa-regular fa-calendar text-orange-500"></i>
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </div>
            <div class="flex items-center gap-1.5 text-xs bg-orange-50 border border-orange-200 text-orange-700 px-3.5 py-2 rounded-xl font-bold">
                <i class="fa-solid fa-rotate animate-spin text-orange-500" style="animation-duration:4s"></i>
                Refresh 30s
            </div>
        </div>
    </div>

    {{-- ── KPI Summary Cards ──────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-slate-900 text-white border border-slate-800 rounded-2xl p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-fire-burner"></i>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Antrian Aktif</p>
                <p class="text-xl font-bold text-white mt-0.5">{{ $orders->count() }} <span class="text-xs font-normal text-slate-400">Order</span></p>
            </div>
        </div>

        <div class="bg-slate-900 text-white border border-slate-800 rounded-2xl p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Pending</p>
                <p class="text-xl font-bold text-amber-400 mt-0.5">{{ $orders->where('order_status','pending')->count() }}</p>
            </div>
        </div>

        <div class="bg-slate-900 text-white border border-slate-800 rounded-2xl p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Dimasak</p>
                <p class="text-xl font-bold text-indigo-400 mt-0.5">{{ $orders->whereIn('order_status',['confirmed','processing'])->count() }}</p>
            </div>
        </div>

        <div class="bg-slate-900 text-white border border-slate-800 rounded-2xl p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Siap Saji</p>
                <p class="text-xl font-bold text-emerald-400 mt-0.5">{{ $orders->where('order_status','ready')->count() }}</p>
            </div>
        </div>
    </div>

    {{-- ── Order Cards Section ──────────────────────────────────── --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-orange-500"></i>
                    Daftar Pesanan Masak
                    <span class="bg-orange-100 text-orange-800 text-[10px] px-2.5 py-0.5 rounded-full font-bold">
                        {{ $orders->count() }} Aktif
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Klik tombol status untuk memperbarui progres memasak</p>
            </div>
        </div>

        @if($orders->isEmpty())
            {{-- Empty State --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-16 text-center space-y-4 shadow-xs">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-2xl border border-emerald-100">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="space-y-1">
                    <p class="text-base font-bold text-slate-900">Dapur Bersih! Tidak Ada Antrian Masak</p>
                    <p class="text-xs text-slate-500 leading-relaxed">Pesanan dari meja pelanggan akan muncul secara otomatis di sini.</p>
                </div>
            </div>
        @else
            {{-- KDS Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($orders as $order)
                    @php
                        $tableName = $order->table ? $order->table->table_number : '-';
                        if (\Illuminate\Support\Str::startsWith($tableName, 'Meja')) {
                            $displayTable = $tableName;
                        } else {
                            $displayTable = 'Meja ' . $tableName;
                        }

                        $createdAt = $order->created_at ?? $order->ordered_at;
                        $minutesAgo = abs((int) round(now()->diffInMinutes($createdAt)));
                        $timeFormatted = date('H:i', strtotime($createdAt));

                        $accentClass = match($order->order_status) {
                            'pending'    => 'border-amber-300',
                            'confirmed'  => 'border-sky-300',
                            'processing' => 'border-indigo-300',
                            'ready'      => 'border-emerald-300',
                            default      => 'border-slate-200',
                        };

                        $headerBg = match($order->order_status) {
                            'pending'    => 'bg-amber-50/70',
                            'confirmed'  => 'bg-sky-50/70',
                            'processing' => 'bg-indigo-50/70',
                            'ready'      => 'bg-emerald-50/70',
                            default      => 'bg-slate-50',
                        };

                        $badgeClass = match($order->order_status) {
                            'pending'    => 'bg-amber-100 text-amber-800 border-amber-200',
                            'confirmed'  => 'bg-sky-100 text-sky-800 border-sky-200',
                            'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            'ready'      => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            default      => 'bg-slate-100 text-slate-700 border-slate-200',
                        };

                        $statusLabel = match($order->order_status) {
                            'pending'    => 'Pending',
                            'confirmed'  => 'Dikonfirmasi',
                            'processing' => 'Dimasak',
                            'ready'      => 'Siap Saji',
                            default      => $order->order_status,
                        };
                    @endphp

                    <div class="bg-white border-2 {{ $accentClass }} rounded-2xl overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-all duration-200">

                        {{-- Card Header --}}
                        <div class="{{ $headerBg }} px-5 py-4 border-b border-slate-100 flex justify-between items-start">
                            <div>
                                <span class="font-mono text-[10px] text-slate-500 font-bold tracking-wider block">{{ $order->order_number }}</span>
                                <strong class="text-slate-900 text-lg font-bold block mt-0.5">
                                    <i class="fa-solid fa-utensils text-orange-500 mr-1.5 text-sm"></i>
                                    {{ $displayTable }}
                                </strong>
                            </div>
                            <div class="text-right space-y-1">
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full border uppercase inline-block {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                                <p class="text-[10px] text-slate-500 font-medium block">
                                    {{ $timeFormatted }} &middot; {{ $minutesAgo }} mnt lalu
                                </p>
                            </div>
                        </div>

                        {{-- Food Items List --}}
                        <div class="p-5 flex-grow space-y-2.5">
                            @foreach($order->orderItems as $item)
                                <div class="bg-slate-50 border border-slate-200/70 p-3 rounded-xl flex justify-between items-center gap-3">
                                    <div class="space-y-0.5 min-w-0 flex-1">
                                        <strong class="text-slate-900 text-xs block leading-snug font-bold truncate">{{ $item->menu->name ?? 'Menu' }}</strong>
                                        @if(!empty($item->notes))
                                            <span class="text-[10px] text-orange-600 font-semibold block flex items-start gap-1">
                                                <i class="fa-solid fa-note-sticky text-[9px] mt-0.5 shrink-0"></i>
                                                {{ $item->notes }}
                                            </span>
                                        @endif
                                    </div>
                                    <span style="background-color: #E8541A;" class="text-white font-black px-2.5 py-1 rounded-lg text-xs shrink-0 shadow-xs">
                                        x{{ $item->quantity }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Action Button Footer --}}
                        <div class="px-5 pb-5 pt-1">
                            @if($order->order_status === 'pending')
                                <form action="/dapur/orders/{{ $order->id }}/status" method="POST">
                                    @csrf
                                    <input type="hidden" name="order_status" value="confirmed">
                                    <button type="submit" style="background-color: #E8541A;" class="w-full hover:bg-orange-700 text-white text-xs font-bold py-3 rounded-xl shadow-xs transition duration-200 uppercase tracking-wider flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-check text-xs"></i> Terima & Konfirmasi
                                    </button>
                                </form>
                            @elseif($order->order_status === 'confirmed')
                                <form action="/dapur/orders/{{ $order->id }}/status" method="POST">
                                    @csrf
                                    <input type="hidden" name="order_status" value="processing">
                                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-3 rounded-xl shadow-xs transition duration-200 uppercase tracking-wider flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-fire-burner text-xs"></i> Mulai Memasak
                                    </button>
                                </form>
                            @elseif($order->order_status === 'processing')
                                <form action="/dapur/orders/{{ $order->id }}/status" method="POST">
                                    @csrf
                                    <input type="hidden" name="order_status" value="ready">
                                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-3 rounded-xl shadow-xs transition duration-200 uppercase tracking-wider flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-circle-check text-xs"></i> Selesai / Siap Saji
                                    </button>
                                </form>
                            @elseif($order->order_status === 'ready')
                                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs py-3 px-4 rounded-xl text-center font-bold uppercase tracking-wider flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Siap Saji — Menunggu Pelayan / Kasir
                                </div>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
