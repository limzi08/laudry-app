<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Order {{ $order->order_code }}</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 grid md:grid-cols-2 gap-6">
        @if (session('success'))
            <div class="md:col-span-2 bg-green-100 text-green-800 p-3 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded p-6 space-y-3">
            <x-status-badge :status="$order->status" />
            <p class="text-sm text-gray-600">
                Estimasi selesai: {{ $order->estimated_done_at?->translatedFormat('l, d F Y H:i') }}
            </p>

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

            <p class="text-sm text-gray-500">
                <div class="border-t pt-4">
                    <a href="{{ route('orders.invoice', $order) }}"
                    class="inline-block text-sm text-blue-600 underline">
                        ⬇ Unduh invoice (PDF)
                    </a>
                    @if ($order->payment_status === 'paid')
                        <span class="px-2 py-1 rounded text-xs font-medium bg-emerald-100 text-emerald-800">✓ Lunas</span>
                    @else
                        <p class="text-sm mb-2">Pembayaran: <b>Belum dibayar</b></p>

                        <button id="pay-button" type="button"
                                class="bg-blue-600 text-white px-4 py-2 rounded w-full">
                            Bayar Sekarang
                        </button>

                        <form id="sync-form" method="POST" action="{{ route('orders.payment.sync', $order) }}" class="mt-2">
                            @csrf
                            <button class="text-sm text-blue-600 underline">Sudah bayar? Cek status pembayaran</button>
                        </form>

                        @if (session('error'))
                            <p class="text-sm text-red-600 mt-2">{{ session('error') }}</p>
                        @endif
                    @endif
                </div>
                Link lacak:
                <a class="text-blue-600 underline" href="{{ route('track.show', $order->order_code) }}">
                    {{ route('track.show', $order->order_code) }}
                </a>
            </p>
        </div>

        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold mb-4">Status Cucian</h3>
            <x-order-timeline :order="$order" />
        </div>
    </div>
    @if ($order->payment_status !== 'paid')
    <script src="{{ config('services.midtrans.is_production')
                    ? 'https://app.midtrans.com/snap/snap.js'
                    : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        document.getElementById('pay-button').addEventListener('click', async () => {
            const res = await fetch('{{ route('orders.pay', $order) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });

            if (! res.ok) {
                alert('Gagal membuat pembayaran. Coba lagi.');
                return;
            }

            const { token } = await res.json();
            const syncForm = document.getElementById('sync-form');

            window.snap.pay(token, {
                onSuccess: () => syncForm.submit(),
                onPending: () => syncForm.submit(),
                onError:   () => alert('Pembayaran gagal.'),
            });
        });
    </script>
@endif
@if ($order->payment_status !== 'paid')
    <script src="{{ config('services.midtrans.is_production')
                    ? 'https://app.midtrans.com/snap/snap.js'
                    : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        document.getElementById('pay-button').addEventListener('click', async () => {
            const res = await fetch('{{ route('orders.pay', $order) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });

            if (! res.ok) {
                alert('Gagal membuat pembayaran. Coba lagi.');
                return;
            }

            const { token } = await res.json();
            const syncForm = document.getElementById('sync-form');

            window.snap.pay(token, {
                onSuccess: () => syncForm.submit(),
                onPending: () => syncForm.submit(),
                onError:   () => alert('Pembayaran gagal.'),
            });
        });
    </script>
@endif
</x-app-layout>