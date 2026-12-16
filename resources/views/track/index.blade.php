<x-guest-layout>
    <h1 class="text-lg font-semibold mb-4">Lacak Cucian</h1>

    <form method="POST" action="{{ route('track.search') }}" class="space-y-3">
        @csrf
        <input name="order_code" value="{{ old('order_code') }}"
               placeholder="Contoh: LDR-261215-AB12" class="border rounded w-full p-2">
        @error('order_code') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">Cari</button>
    </form>
</x-guest-layout>