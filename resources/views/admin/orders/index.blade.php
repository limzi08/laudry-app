<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Kelola Order</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.orders.create') }}"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded mb-4">+ Order Baru</a>

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Pelanggan</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Bayar</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr class="border-t">
                            <td class="p-3 font-mono">{{ $order->order_code }}</td>
                            <td class="p-3">{{ $order->customer->name }}</td>
                            <td class="p-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="p-3"><x-status-badge :status="$order->status" /></td>
                            <td class="p-3">{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum' }}</td>
                            <td class="p-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600">Kelola</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-app-layout>