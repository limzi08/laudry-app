@props([
    'services',
    'action',
    'submitLabel'   => 'Buat Pesanan',
    'defaultPickup' => 'pickup_delivery',
])

@php
    $serviceData = $services->map(fn ($s) => [
        'id'    => $s->id,
        'price' => (float) $s->price,
    ])->values();
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5 bg-white p-6 shadow rounded"
      x-data="{
          services: @js($serviceData),
          pickup: @js(old('pickup_type', $defaultPickup)),
          items: @js(old('items', [['service_id' => '', 'quantity' => 1]])),
          add() { this.items.push({ service_id: '', quantity: 1 }) },
          remove(i) { this.items.splice(i, 1) },
          subtotal(item) {
              const s = this.services.find(s => s.id == item.service_id);
              return s ? s.price * item.quantity : 0;
          },
          get total() { return this.items.reduce((sum, it) => sum + this.subtotal(it), 0) },
          rupiah(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n) }
      }">
    @csrf

    {{-- Slot: tempat menyisipkan field tambahan (dipakai kasir untuk memilih pelanggan) --}}
    {{ $slot }}

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded text-sm">
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <p class="font-medium mb-1">Cara penyerahan</p>
        <label class="mr-4">
            <input type="radio" name="pickup_type" value="pickup_delivery" x-model="pickup"> Antar-jemput
        </label>
        <label>
            <input type="radio" name="pickup_type" value="walk_in" x-model="pickup"> Datang langsung
        </label>
    </div>

    <div x-show="pickup === 'pickup_delivery'">
        <label class="block font-medium mb-1">Alamat jemput</label>
        <textarea name="address" rows="2" class="border rounded w-full p-2">{{ old('address') }}</textarea>
    </div>

    <div>
        <p class="font-medium mb-2">Layanan</p>

        <template x-for="(item, index) in items" :key="index">
            <div class="flex gap-2 items-start mb-2">
                <select :name="`items[${index}][service_id]`" x-model="item.service_id"
                        class="border rounded p-2 flex-1">
                    <option value="">-- Pilih layanan --</option>
                    @foreach ($services as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->name }} (Rp {{ number_format($s->price, 0, ',', '.') }}/{{ $s->unit }})
                        </option>
                    @endforeach
                </select>

                <input type="number" step="0.1" min="0.1" x-model="item.quantity"
                       :name="`items[${index}][quantity]`" class="border rounded p-2 w-24">

                <div class="w-28 text-right pt-2 text-sm" x-text="rupiah(subtotal(item))"></div>

                <button type="button" @click="remove(index)" x-show="items.length > 1"
                        class="text-red-600 pt-2">✕</button>
            </div>
        </template>

        <button type="button" @click="add()" class="text-blue-600 text-sm">+ Tambah item</button>
    </div>

    <div>
        <label class="block font-medium mb-1">Catatan (opsional)</label>
        <textarea name="notes" rows="2" class="border rounded w-full p-2">{{ old('notes') }}</textarea>
    </div>

    <div class="flex items-center justify-between border-t pt-4">
        <p class="font-semibold">Perkiraan total: <span x-text="rupiah(total)"></span></p>
        <button class="bg-blue-600 text-white px-5 py-2 rounded">{{ $submitLabel }}</button>
    </div>
</form>