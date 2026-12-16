<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class InvoiceController extends Controller
{
    public function __construct(private QrCodeService $qr) {}

    /** Invoice A4: pelanggan (pemilik order) dan staff */
    public function invoice(Order $order)
    {
        Gate::authorize('view', $order); // OrderPolicy: pelanggan hanya boleh milik sendiri

        return Pdf::loadView('pdf.invoice', $this->data($order))
            ->setPaper('a4')
            ->download("invoice-{$order->order_code}.pdf");
    }

    /** Struk thermal 80mm: khusus admin/kasir (dijaga middleware di route) */
    public function receipt(Order $order)
    {
        // 80mm ≈ 226,77 pt. Tinggi 600 pt cukup untuk sekitar 10 item.
        return Pdf::loadView('pdf.receipt', $this->data($order))
            ->setPaper([0, 0, 226.77, 600])
            ->stream("struk-{$order->order_code}.pdf");
    }

    private function data(Order $order): array
    {
        $order->load(['customer', 'items.service', 'payments']);

        return [
            'order'       => $order,
            'qr'          => $this->qr->dataUri(route('track.show', $order->order_code)),
            'paidPayment' => $order->payments->firstWhere('status', 'paid'),
        ];
    }
}