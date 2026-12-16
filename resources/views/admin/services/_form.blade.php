{{-- resources/views/admin/services/_form.blade.php --}}
<div class="space-y-4">
    <div>
        <label>Nama layanan</label>
        <input name="name" value="{{ old('name', $service->name ?? '') }}" class="border rounded w-full p-2">
        @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label>Harga</label>
        <input type="number" name="price" value="{{ old('price', $service->price ?? '') }}" class="border rounded w-full p-2">
        @error('price') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label>Satuan</label>
        <select name="unit" class="border rounded w-full p-2">
            @foreach (['kg', 'pcs'] as $u)
                <option value="{{ $u }}" @selected(old('unit', $service->unit ?? '') === $u)>{{ $u }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Estimasi (jam)</label>
        <input type="number" name="est_duration_hours" value="{{ old('est_duration_hours', $service->est_duration_hours ?? 48) }}" class="border rounded w-full p-2">
    </div>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))> Aktif
    </label>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
</div>