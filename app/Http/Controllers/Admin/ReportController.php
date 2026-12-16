<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Models\Order;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function index(ReportRequest $request)
    {
        [$from, $to] = $request->range();

        return view('admin.reports.index', [
            'from'   => $from,
            'to'     => $to,
            'totals' => $this->reports->periodTotals($from, $to),
            'top'    => $this->reports->topServices($from, $to, 10),
            'orders' => Order::with('customer')
                ->createdBetween($from, $to)
                ->latest()
                ->paginate(20)
                ->withQueryString(), // supaya filter tanggal tidak hilang di halaman 2
        ]);
    }

    public function excel(ReportRequest $request)
    {
        [$from, $to] = $request->range();

        return Excel::download(new OrdersExport($from, $to), $this->filename($from, $to, 'xlsx'));
    }

    public function pdf(ReportRequest $request)
    {
        [$from, $to] = $request->range();

        return Pdf::loadView('pdf.report', [
            'from'   => $from,
            'to'     => $to,
            'totals' => $this->reports->periodTotals($from, $to),
            'top'    => $this->reports->topServices($from, $to, 10),
            // DomPDF memuat semuanya ke memori, jadi dibatasi 500 baris
            'orders' => Order::with('customer')->createdBetween($from, $to)->orderBy('created_at')->limit(500)->get(),
        ])->setPaper('a4')->download($this->filename($from, $to, 'pdf'));
    }

    private function filename($from, $to, string $ext): string
    {
        return 'laporan-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.' . $ext;
    }
}