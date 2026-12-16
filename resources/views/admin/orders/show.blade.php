<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Order {{ $order->order_code }}</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 grid md:grid-cols-2 gap-6">
        @if (session('success'))
            <div class="md:col-span-2 bg-green-100 text-green-800 p-3 rounded">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="md:col-span-2 bg-red-100 text-red-800 p-3 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white shadow rounded p-6 space-y-4">
            <div>
                <p class="font-semibold">{{ $order->customer?->name ?? 'Pelanggan' }}</p>
                <p class="text-sm text-gray-500">{{ $order->customer?->phone ?? '-' }}</p>
                @if ($order->address)
                    <p class="text-sm mt-1">📍 {{ $order->address }}</p>
                @endif
                @if ($order->notes)
                    <p class="text-sm mt-1 italic">"{{ $order->notes }}"</p>
                @endif
            </div>

            <table class="w-full text-sm">
                @foreach ($order->items as $item)
                    <tr class="border-t">
                        <td class="py-2">{{ $item->service->name }} × {{ $item->quantity + 0 }}</td>
                        <td class="py-2 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="border-t font-semibold">
                    <td class="py-2">Total</td>
                    <td class="py-2 text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            </table>

            <div class="border-t pt-4 space-y-3">
                <p class="text-sm font-medium">
                    Pembayaran:
                    @if ($order->payment_status === 'paid')
                        <span class="text-emerald-700">✓ Lunas</span>
                    @else
                        <span class="text-red-600">Belum dibayar</span>
                    @endif
                </p>

                @if ($order->payment_status !== 'paid')
                    <form method="POST" action="{{ route('admin.orders.pay-cash', $order) }}"
                        onsubmit="return confirm('Konfirmasi: uang tunai sudah diterima?')">
                        @csrf
                        <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded w-full">
                            Tandai lunas (tunai)
                        </button>
                    </form>
                @endif

                <div class="flex gap-2">
                    <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank"
                        class="flex-1 text-center bg-gray-800 text-white px-4 py-2 rounded">
                        🖨 Cetak struk
                    </a>
                    <a href="{{ route('orders.invoice', $order) }}"
                        class="flex-1 text-center border px-4 py-2 rounded">
                        ⬇ Invoice A4
                    </a>
                </div>

                <p class="text-sm font-medium">Status sekarang: <x-status-badge :status="$order->status" /></p>

                @if ($order->status->next())
                    <form method="POST" action="{{ route('admin.orders.advance', $order) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">
                            Lanjut ke "{{ $order->status->next()->label() }}" →
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="border rounded p-2 flex-1">
                        @foreach (\App\Enums\OrderStatus::cases() as $s)
                            <option value="{{ $s->value }}" @selected($order->status === $s)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded">Set manual</button>
                </form>
            </div>
        </div>

        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold mb-4">Timeline</h3>
            <x-order-timeline :order="$order" />

            <h4 class="font-medium mt-8 mb-2 text-sm">Riwayat perubahan (audit log)</h4>
            <ul class="text-sm text-gray-600 space-y-1">
                @foreach ($order->statusLogs as $log)
                    <li>
                        {{ $log->created_at->format('d/m H:i') }} -
                        {{ $log->status->label() }}
                        <span class="text-gray-400">oleh {{ $log->user?->name ?? 'sistem' }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>