<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Kuala Seafood</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            background: #fff;
            width: 280px; /* standard 80mm roll size */
            margin: 0 auto;
            padding: 10px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        .header { margin-bottom: 12px; }
        .header h1 { font-size: 15px; margin: 0 0 4px 0; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 10px; }
        .metadata p { margin: 3px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 3px 0; vertical-align: top; }
        .footer { margin-top: 15px; font-size: 10px; }
        @media print {
            .no-print { display: none !important; }
            body { width: 100%; margin: 0; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Print control -->
    <div class="no-print" style="margin-bottom: 20px; background: #f4f4f5; padding: 12px; text-align: center; border-radius: 8px; border: 1px solid #e4e4e7; font-family: sans-serif;">
        <span style="display: block; font-size: 10px; color: #71717a; margin-bottom: 8px; font-weight: bold; uppercase;">Pratinjau Struk Kasir</span>
        <button onclick="window.print()" style="padding: 6px 16px; font-weight: bold; background: #09090b; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Cetak Struk</button>
    </div>

    <!-- Receipt Head -->
    <div class="header text-center">
        <h1>Kuala Seafood</h1>
        <p>Jl. Pantai Kuala Indah No. 100</p>
        <p>Sumatera Utara | Telp: 081234567890</p>
    </div>

    <div class="divider"></div>

    <!-- Metadata -->
    <div class="metadata">
        <p>No: <span class="bold">{{ $order->order_number }}</span></p>
        <p>Meja: <span class="bold">{{ $order->table->table_number ?? '-' }}</span></p>
        <p>Pelanggan: {{ $order->user->name ?? 'Guest' }}</p>
        <p>Waktu: {{ date('d-m-Y H:i', strtotime($order->ordered_at)) }} WIB</p>
        <p>Kasir: {{ auth()->user()->name }}</p>
        @if($order->payment)
            <p>Metode: {{ strtoupper($order->payment->payment_method) }}</p>
        @endif
    </div>

    <div class="divider"></div>

    <!-- Items table -->
    <table>
        @foreach($order->orderItems as $item)
            <tr>
                <td colspan="2" class="bold">{{ $item->menu->name }}</td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($item->notes)
                <tr>
                    <td colspan="2" style="font-style: italic; font-size: 9px; color: #555;">&nbsp;&nbsp;* {{ $item->notes }}</td>
                </tr>
            @endif
        @endforeach
    </table>

    <div class="divider"></div>

    <!-- Financial details -->
    <table>
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pajak (10%):</td>
            <td class="text-right">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Service (5%):</td>
            <td class="text-right">Rp {{ number_format($order->service_charge, 0, ',', '.') }}</td>
        </tr>
        <tr class="bold">
            <td>TOTAL:</td>
            <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Receipt Footer -->
    <div class="footer text-center">
        <p class="bold">Terima Kasih Atas Kunjungan Anda</p>
        <p>Kuala Seafood - Segar & Nikmat</p>
        <p>Kritik & Saran: info@kualaseafood.com</p>
    </div>

</body>
</html>
