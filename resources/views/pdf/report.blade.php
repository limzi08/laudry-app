<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan</title>
    <style>
        @page { margin: 30px 35px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        h1 { font-size: 18px; margin: 0; }
        h2 { font-size: 12px; margin: 18px 0 6px; }
        .muted { color: #6b7280; }
        .right { text-align: right; }
        th { background: #f3f4f6; text-align: left; padding: 6px; border-bottom: 1px solid #d1d5db; }
        td { padding: 6px; border-bottom: 1px solid #eee; }
        .box td { border: 1px solid #d1d5db; text-align: center; padding: 10px; }
        .big { font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ config('laundry.name') }}</h1>
    <div class="muted">Laporan {{ $from->translatedFormat('d F Y') }} s/d {{ $to->translatedFormat('d F Y') }}</div>

    <h2>Ringkasan</h2>
    <table class="box">
        <tr>
            <td><div class="muted">Pendapatan</div><div class="big">Rp {{ number_format($totals['revenue'], 0, ',', '.') }}</div></td>
            <td><div class="muted">Jumlah order</div><div class="big">{{ $totals['orders'] }}</div></td>
            <td><div class="muted">Belum lunas</div><div class="big">{{ $totals['unpaid'] }}</div></td>
        </tr>
    </table>

    <h2>Layanan terlaris</h2>
    <table>
        <thead><tr><th>Layanan</th><th class="right">Dipesan</th><th class="right">Pendapatan</th></tr></thead>
        <tbody>
            @foreach ($top as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    <td class="right">{{ $row->times }}×</td>
                    <td class="right">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Daftar order</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th>Bayar</th><th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->status->label() }}</td>
                    <td>{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum' }}</td>
                    <td class="right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>