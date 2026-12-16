<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Kelola Layanan</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.services.create') }}"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded mb-4">+ Tambah Layanan</a>

        <table class="w-full bg-white shadow rounded text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Estimasi</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr class="border-t">
                        <td class="p-3">{{ $service->name }}</td>
                        <td class="p-3">Rp {{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit }}</td>
                        <td class="p-3">{{ $service->est_duration_hours }} jam</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                  onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $services->links() }}</div>
    </div>
</x-app-layout>