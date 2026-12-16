<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Input Order Kasir</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4">
        <x-order-form :services="$services" :action="route('admin.orders.store')"
                      default-pickup="walk_in" submit-label="Simpan Order">

            {{-- Ini masuk ke {{ $slot }} di component --}}
            <div class="space-y-3 p-4 bg-gray-50 rounded">
                <div>
                    <label class="block font-medium mb-1">Pelanggan terdaftar</label>
                    <select name="customer_id" class="border rounded w-full p-2">
                        <option value="">-- Pelanggan baru (isi di bawah) --</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>
                                {{ $c->name }} {{ $c->phone ? '- ' . $c->phone : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm mb-1">Nama pelanggan baru</label>
                        <input name="new_name" value="{{ old('new_name') }}" class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">No. HP</label>
                        <input name="new_phone" value="{{ old('new_phone') }}" class="border rounded w-full p-2">
                    </div>
                </div>
            </div>
        </x-order-form>
    </div>
</x-app-layout>