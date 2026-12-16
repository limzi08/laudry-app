<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Buat Pesanan</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4">
        <x-order-form :services="$services" :action="route('orders.store')" />
    </div>
</x-app-layout>