<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4 space-y-6">

        {{-- Kartu statistik --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <x-stat-card label="Pendapatan hari ini"
                :value="'Rp ' . number_format($summary['revenue_today'], 0, ',', '.')" />

            <x-stat-card label="Pendapatan bulan ini"
                :value="'Rp ' . number_format($summary['revenue_month'], 0, ',', '.')" />

            <x-stat-card label="Order hari ini"
                :value="$summary['orders_today']"
                :hint="$summary['orders_month'] . ' order bulan ini'" />

            <x-stat-card label="Belum lunas"
                :value="$summary['unpaid_count']"
                :hint="'Rp ' . number_format($summary['unpaid_total'], 0, ',', '.')" />

            <x-stat-card label="Order aktif"
                :value="$summary['active_orders']"
                hint="belum berstatus Selesai" />
        </div>

        {{-- Grafik --}}
        <div class="grid md:grid-cols-3 gap-4">
            <div class="md:col-span-2 bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-3">Pendapatan 7 hari terakhir</h3>
                <div class="relative h-64">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>

            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-3">Layanan terlaris bulan ini</h3>
                <div class="relative h-64">
                    <canvas id="topChart"></canvas>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.reports.index') }}" class="inline-block text-blue-600">Lihat laporan lengkap →</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
        const daily  = @js($daily);
        const topData   = @js($top);

        new Chart(document.getElementById('dailyChart'), {
            type: 'line',
            data: {
                labels: daily.labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: daily.values,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.15)',
                    fill: true,
                    tension: 0.3,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => rupiah(ctx.parsed.y) } },
                },
                scales: { y: { beginAtZero: true, ticks: { callback: (v) => rupiah(v) } } },
            },
        });

        new Chart(document.getElementById('topChart'), {
            type: 'bar',
            data: {
                labels: topData.labels,
                datasets: [{ label: 'Pendapatan', data: topData.values, backgroundColor: '#10b981' }],
            },
            options: {
                indexAxis: 'y',           // batang horizontal agar nama layanan terbaca
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => rupiah(ctx.parsed.x) } },
                },
                scales: { x: { beginAtZero: true, ticks: { callback: (v) => rupiah(v) } } },
            },
        });
    </script>
</x-app-layout>