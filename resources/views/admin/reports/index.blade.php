<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Laporan</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4 space-y-6">

        {{-- Filter dan tombol ekspor --}}
        <form method="GET" class="flex flex-wrap gap-3 items-end bg-white p-4 shadow rounded">
            <div>
                <label class="block text-sm mb-1">Dari</label>
                <input type="date" name="from" value="{{ $from->toDateString() }}" class="border rounded p-2">
            </div>
            <div>
                <label class="block text-sm mb-1">Sampai</label>
                <input type="date" name="to" value="{{ $to->toDateString() }}" class="border rounded p-2">
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Tampilkan</button>

            @php $q = ['from' => $from->toDateString(), 'to' => $to->toDateString()]; @endphp
            <a href="{{ route('admin.reports.excel', $q) }}" class="border px-4 py-2 rounded">⬇ Excel</a>
            <a href="{{ route('admin.reports.pdf', $q) }}" class="border px-4 py-2 rounded">⬇ PDF</a>

            @error('from') <p class="w-full text-red-600 text-sm">{{ $message }}</p> @enderror
            @error('to')   <p class="w-full text-red-600 text-sm">{{ $message }}</p> @enderror
        </form>

        <div class="grid grid-cols-3 gap-4">
            <x-stat-card label="Pendapatan periode (berdasarkan tanggal bayar)"
                :value="'Rp ' . number_format($totals['revenue'], 0, ',', '.')" />
            <x-stat-card label="Jumlah order" :value="$totals['orders']" />
            <x-stat-card label="Order belum lunas" :value="$totals['unpaid']" />
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            {{-- Layanan terlaris --}}
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-3">Layanan terlaris</h3>
                <table class="w-full text-sm">
                    @forelse ($top as $row)
                        <tr class="border-t">
                            <td class="py-2">
                                {{ $row->name }}
                                <span class="text-gray-400">({{ $row->times }}×)</span>
                            </td>
                            <td class="py-2 text-right">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="py-2 text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                </table>
            </div>

            {{-- Daftar order --}}
            <div class="md:col-span-2 bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-3">Daftar order</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2">Kode</th>
                                <th class="p-2">Tanggal</th>
                                <th class="p-2">Pelanggan</th>
                                <th class="p-2">Status</th>
                                <th class="p-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr class="border-t">
                                    <td class="p-2 font-mono">{{ $order->order_code }}</td>
                                    <td class="p-2">{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td class="p-2">{{ $order->customer->name }}</td>
                                    <td class="p-2"><x-status-badge :status="$order->status" /></td>
                                    <td class="p-2 text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada order pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>