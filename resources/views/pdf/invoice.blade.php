<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_code }}</title>
    <style>
        @page { margin: 30px 35px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .muted { color: #6b7280; }
        .right { text-align: right; }
        .header td { vertical-align: top; }
        .items { margin-top: 20px; }
        .items th { background: #f3f4f6; text-align: left; padding: 7px; border-bottom: 1px solid #d1d5db; }
        .items td { padding: 7px; border-bottom: 1px solid #eee; }
        .total td { font-weight: bold; font-size: 13px; border-top: 2px solid #222; padding: 8px 7px; }
        .badge { display: inline-block; padding: 3px 8px; font-size: 10px; font-weight: bold; }
        .paid   { background: #d1fae5; color: #065f46; }
        .unpaid { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 30px; font-size: 10px; color: #6b7280; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <h1>{{ config('laundry.name') }}</h1>
                <div class="muted">{{ config('laundry.address') }}</div>
                <div class="muted">Telp: {{ config('laundry.phone') }}</div>
            </td>
            <td class="right">
                <img src="{{ $qr }}" width="85" height="85">
                <div class="muted" style="font-size: 9px;">Scan untuk cek status</div>
            </td>
        </tr>
    </table>

    <hr style="border: 0; border-top: 1px solid #ddd; margin: 14px 0;">

    <table>
        <tr>
            <td>
                <div class="muted">INVOICE</div>
                <b style="font-size: 14px;">{{ $order->order_code }}</b>
                <div class="muted">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</div>
            </td>
            <td class="right">
                <div class="muted">Pelanggan</div>
                <b>{{ $order->customer->name }}</b>
                @if ($order->customer->phone)
                    <div>{{ $order->customer->phone }}</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Layanan</th>
                <th class="right">Jumlah</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->service->name }}</td>
                    <td class="right">{{ $item->quantity + 0 }} {{ $item->service->unit }}</td>
                    <td class="right">Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="3" class="right">TOTAL</td>
                <td class="right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table style="margin-top: 16px;">
        <tr>
            <td>
                @if ($order->payment_status === 'paid')
                    <span class="badge paid">LUNAS</span>
                    @if ($paidPayment)
                        <span class="muted">
                            via {{ $paidPayment->method }}, {{ $paidPayment->paid_at?->translatedFormat('d M Y H:i') }}
                        </span>
                    @endif
                @else
                    <span class="badge unpaid">BELUM DIBAYAR</span>
                @endif
            </td>
            <td class="right muted">
                Estimasi selesai: {{ $order->estimated_done_at?->translatedFormat('d M Y, H:i') }}
            </td>
        </tr>
    </table>

    @if ($order->notes)
        <p class="muted"><i>Catatan: {{ $order->notes }}</i></p>
    @endif

    <div class="footer">
        Simpan invoice ini sebagai bukti pemesanan. Terima kasih telah mempercayakan cucian Anda kepada kami.
    </div>
</body>
</html>