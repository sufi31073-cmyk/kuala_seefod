<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Kuala Seafood</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; color: black; }
        }
    </style>
</head>
<body class="bg-white p-8 text-xs font-sans text-slate-800" onload="window.print()">

    <!-- Print control bar -->
    <div class="no-print mb-8 bg-slate-100 p-4 rounded-xl flex justify-between items-center">
        <span class="font-bold text-slate-600">Pratinjau cetak laporan. Siap untuk dicetak.</span>
        <button onclick="window.print()" class="bg-navy-900 text-white font-bold px-4 py-2 rounded-lg text-xs shadow">
            Cetak Sekarang
        </button>
    </div>

    <!-- Letterhead -->
    <div class="text-center border-b-2 border-slate-900 pb-4 mb-6">
        <h1 class="text-2xl font-black uppercase tracking-wide text-slate-900">Kuala Seafood</h1>
        <p class="text-[10px] text-slate-500 mt-1">Jl. Pantai Kuala Indah No. 100, Sumatera Utara | Telp: 081234567890</p>
        <h2 class="text-sm font-bold mt-3 uppercase underline text-slate-800">Laporan Penjualan & Reservasi</h2>
        <p class="text-[10px] text-slate-400 mt-1">Periode: 
            <strong>
                {{ date('d/m/Y', strtotime($startDate)) }} s/d {{ date('d/m/Y', strtotime($endDate)) }}
            </strong>
        </p>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-4 gap-4 mb-8 text-center">
        <div class="border border-slate-300 p-3 rounded-lg">
            <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Pendapatan</span>
            <strong class="text-sm font-extrabold text-slate-900 block mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
        </div>
        <div class="border border-slate-300 p-3 rounded-lg">
            <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Pesanan</span>
            <strong class="text-sm font-extrabold text-slate-900 block mt-1">{{ $ordersCount }} Pesanan</strong>
        </div>
        <div class="border border-slate-300 p-3 rounded-lg">
            <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Reservasi</span>
            <strong class="text-sm font-extrabold text-slate-900 block mt-1">{{ $totalReservations }} Booking</strong>
        </div>
        <div class="border border-slate-300 p-3 rounded-lg">
            <span class="text-[10px] uppercase font-bold text-slate-400 block">Reservasi Batal/Tolak</span>
            <strong class="text-sm font-extrabold text-slate-900 block mt-1">{{ $cancelledReservations + $rejectedReservations }} Booking</strong>
        </div>
    </div>

    <!-- Best Sellers -->
    <div class="mb-8">
        <h3 class="font-bold text-slate-900 text-xs uppercase mb-3 border-b pb-1">5 Menu Terlaris di Periode Ini</h3>
        <table class="w-full text-left text-[11px] border border-slate-200">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-300 text-slate-600 font-bold">
                    <th class="py-2 px-3">Nama Menu</th>
                    <th class="py-2 px-3">Kategori</th>
                    <th class="py-2 px-3">Harga</th>
                    <th class="py-2 px-3 text-center">Jumlah Terjual</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($bestSellers as $item)
                    @if($item->menu)
                        <tr>
                            <td class="py-2 px-3 font-bold text-slate-900">{{ $item->menu->name }}</td>
                            <td class="py-2 px-3 text-slate-500">{{ $item->menu->category->name }}</td>
                            <td class="py-2 px-3">Rp {{ number_format($item->menu->price, 0, ',', '.') }}</td>
                            <td class="py-2 px-3 text-center font-bold">{{ $item->total_qty }} Porsi</td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="4" class="py-4 text-center text-slate-400">Tidak ada data porsi terjual.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Detailed Transactions -->
    <div class="mb-8 page-break">
        <h3 class="font-bold text-slate-900 text-xs uppercase mb-3 border-b pb-1">Detail Rincian Transaksi Penjualan</h3>
        <table class="w-full text-left text-[10px] border border-slate-200">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-300 text-slate-600 font-bold">
                    <th class="py-2 px-3">Nomor Pesanan</th>
                    <th class="py-2 px-3">Pelanggan (Meja)</th>
                    <th class="py-2 px-3">Waktu Pesan</th>
                    <th class="py-2 px-3">Total</th>
                    <th class="py-2 px-3">Status Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($orders as $ord)
                    <tr>
                        <td class="py-2 px-3 font-mono font-bold text-slate-900">{{ $ord->order_number }}</td>
                        <td class="py-2 px-3">{{ $ord->user->name ?? 'Guest' }} (Meja {{ $ord->table->table_number ?? '-' }})</td>
                        <td class="py-2 px-3">{{ date('d/m/Y H:i', strtotime($ord->ordered_at)) }}</td>
                        <td class="py-2 px-3 font-bold">Rp {{ number_format($ord->total, 0, ',', '.') }}</td>
                        <td class="py-2 px-3 uppercase font-bold">{{ $ord->payment_status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-slate-400">Tidak ada transaksi pesanan terdaftar di periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer sign off -->
    <div class="mt-12 flex justify-between items-center text-[10px]">
        <div>
            <span>Tanggal Cetak: {{ date('d-m-Y H:i') }} WIB</span>
        </div>
        <div class="text-center w-48">
            <span class="block">Disetujui Oleh,</span>
            <span class="block mt-12 font-bold underline">Manajer Kuala Seafood</span>
            <span class="text-[9px] text-slate-400 block">Staf Administrator</span>
        </div>
    </div>

</body>
</html>
