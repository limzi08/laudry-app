<x-guest-layout>
    <h1 class="text-lg font-semibold mb-1">Order {{ $order->order_code }}</h1>

    <div class="mb-2"><x-status-badge :status="$order->status" /></div>
    <p class="text-sm text-gray-600 mb-6">
        Estimasi selesai: {{ $order->estimated_done_at?->translatedFormat('l, d F Y H:i') }}
    </p>

    <x-order-timeline :order="$order" />

    <a href="{{ route('track.index') }}" class="block mt-8 text-sm text-blue-600">← Cek kode lain</a>
</x-guest-layout>