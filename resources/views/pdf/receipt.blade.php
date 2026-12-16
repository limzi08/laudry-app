<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->order_code }}</title>
    <style>
        @page { margin: 8px; }
        body { font-family: DejaVu Sans Mono, monospace; font-size: 9px; color: #000; }
        .center { text-align: center; }
        .right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        .big { font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="center">
        <div class="big">{{ config('laundry.name') }}</div>
        <div>{{ config('laundry.address') }}</div>
        <div>{{ config('laundry.phone') }}</div>
    </div>

    <div class="line"></div>

    <div>No   : {{ $order->order_code }}</div>
    <div>Tgl  : {{ $order->created_at->format('d/m/Y H:i') }}</div>
    <div>Nama : {{ $order->customer->name }}</div>
    <div>Kasir: {{ auth()->user()->name }}</div>

    <div class="line"></div>

    @foreach ($order->items as $item)
        <div>{{ $item->service->name }}</div>
        <table>
            <tr>
                <td>{{ $item->quantity + 0 }}{{ $item->service->unit }} x {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        </table>
    @endforeach

    <div class="line"></div>

    <table>
        <tr class="big">
            <td>TOTAL</td>
            <td class="right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="right">{{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div>Estimasi selesai:</div>
    <div>{{ $order->estimated_done_at?->translatedFormat('d M Y, H:i') }}</div>

    <div class="center" style="margin-top: 8px;">
        <img src="{{ $qr }}" width="90" height="90">
        <div>Scan untuk cek status cucian</div>
        <div style="margin-top: 4px;">Terima kasih!</div>
    </div>
</body>
</html>