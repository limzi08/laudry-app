<?php

namespace App\Exports;

use App\Models\Order;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(
        private CarbonInterface $from,
        private CarbonInterface $to,
    ) {}

    /** FromQuery membaca data per potongan (chunk), hemat memori untuk data besar */
    public function query(): Builder
    {
        return Order::query()
            ->with('customer')
            ->createdBetween($this->from, $this->to)
            ->orderBy('created_at');
    }

    public function headings(): array
    {
        return ['Kode Order', 'Tanggal', 'Pelanggan', 'Status', 'Pembayaran', 'Total (Rp)'];
    }

    /** Mengubah satu Order menjadi satu baris Excel */
    public function map($order): array
    {
        return [
            $order->order_code,
            $order->created_at->format('d/m/Y H:i'),
            $order->customer?->name ?? '-',
            $order->status->label(),
            $order->payment_status === 'paid' ? 'Lunas' : 'Belum bayar',
            (float) $order->total_price,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]]; // baris 1 (judul kolom) dicetak tebal
    }
}