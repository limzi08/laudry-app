<x-app-layout>
    <div class="py-6 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('admin.services.store') }}">
            @csrf
            @include('admin.services._form')
        </form>
    </div>
</x-app-layout>