<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(ReportService $reports)
    {
        $daily = $reports->dailyRevenue(today()->subDays(6), today());
        $top   = $reports->topServices(now()->startOfMonth(), now()->endOfDay());

        return view('admin.dashboard', [
            'summary' => $reports->summary(),
            'daily'   => [
                'labels' => $daily->keys()->map(fn ($d) => Carbon::parse($d)->translatedFormat('d M'))->values(),
                'values' => $daily->values(),
            ],
            'top'     => [
                'labels' => $top->pluck('name')->values(),
                'values' => $top->pluck('revenue')->map(fn ($v) => (float) $v)->values(),
            ],
        ]);
    }
}