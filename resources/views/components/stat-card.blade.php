@props(['label', 'value', 'hint' => null])

<div class="bg-white shadow rounded p-4">
    <p class="text-xs text-gray-500">{{ $label }}</p>
    <p class="text-2xl font-semibold mt-1">{{ $value }}</p>
    @if ($hint)
        <p class="text-xs text-gray-400 mt-1">{{ $hint }}</p>
    @endif
</div>