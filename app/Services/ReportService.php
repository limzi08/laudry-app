<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class ReportService
{
    /** Angka-angka untuk kartu dashboard (hanya 4 query) */
    public function summary(): array
    {
        $todayStart = today();
        $monthStart = today()->startOfMonth();

        // Pendapatan hari ini + bulan ini dalam SATU query (conditional aggregation)
        $revenue = Payment::query()
            ->where('status', 'paid')
            ->where('paid_at', '>=', $monthStart)
            ->selectRaw('COALESCE(SUM(amount), 0) AS month_total')
            ->selectRaw('COALESCE(SUM(CASE WHEN paid_at >= ? THEN amount ELSE 0 END), 0) AS today_total', [$todayStart])
            ->first();

        $orders = Order::query()
            ->where('created_at', '>=', $monthStart)
            ->selectRaw('COUNT(*) AS month_count')
            ->selectRaw('COUNT(CASE WHEN created_at >= ? THEN 1 END) AS today_count', [$todayStart])
            ->first();

        $unpaid = Order::query()
            ->where('payment_status', 'unpaid')
            ->selectRaw('COUNT(*) AS cnt, COALESCE(SUM(total_price), 0) AS total')
            ->first();

        $active = Order::where('status', '!=', OrderStatus::Done->value)->count();

        return [
            'revenue_today'  => (float) $revenue->today_total,
            'revenue_month'  => (float) $revenue->month_total,
            'orders_today'   => (int) $orders->today_count,
            'orders_month'   => (int) $orders->month_count,
            'unpaid_count'   => (int) $unpaid->cnt,
            'unpaid_total'   => (float) $unpaid->total,
            'active_orders'  => $active,
        ];
    }

    /**
     * Pendapatan per hari. Hari tanpa transaksi tetap muncul dengan nilai 0,
     * supaya grafik tidak "melompat".
     *
     * @return Collection<string, float>  contoh: ['2026-12-09' => 35000.0, ...]
     */
    public function dailyRevenue(CarbonInterface $from, CarbonInterface $to): Collection
    {
        $start = $from->copy()->startOfDay();
        $end   = $to->copy()->endOfDay();

        $rows = Payment::query()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$start, $end])
            ->selectRaw('DATE(paid_at) AS day, SUM(amount) AS total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $result = collect();

        foreach (CarbonPeriod::create($start, $end->copy()->startOfDay()) as $date) {
            $key = $date->toDateString();
            $result[$key] = (float) ($rows[$key] ?? 0);
        }

        return $result;
    }

    /** Layanan terlaris berdasarkan pendapatan (satuan kg dan pcs tidak bisa dijumlahkan) */
    public function topServices(CarbonInterface $from, CarbonInterface $to, int $limit = 5): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('services', 'services.id', '=', 'order_items.service_id')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('services.name, COUNT(*) AS times, SUM(order_items.subtotal) AS revenue')
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get();
    }

    /** Ringkasan satu periode untuk halaman laporan */
    public function periodTotals(CarbonInterface $from, CarbonInterface $to): array
    {
        return [
            'revenue' => (float) Payment::where('status', 'paid')
                ->whereBetween('paid_at', [$from, $to])
                ->sum('amount'),
            'orders'  => Order::createdBetween($from, $to)->count(),
            'unpaid'  => Order::createdBetween($from, $to)->where('payment_status', 'unpaid')->count(),
        ];
    }
}