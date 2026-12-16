@props(['status'])

@php
    $class = match ($status) {
        \App\Enums\OrderStatus::WaitingPickup => 'bg-gray-100 text-gray-700',
        \App\Enums\OrderStatus::Received      => 'bg-blue-100 text-blue-700',
        \App\Enums\OrderStatus::Washing       => 'bg-cyan-100 text-cyan-700',
        \App\Enums\OrderStatus::Ironing       => 'bg-orange-100 text-orange-700',
        \App\Enums\OrderStatus::Ready         => 'bg-green-100 text-green-700',
        \App\Enums\OrderStatus::Done          => 'bg-emerald-200 text-emerald-800',
    };
@endphp

<span {{ $attributes->merge(['class' => "px-2 py-1 rounded text-xs font-medium $class"]) }}>
    {{ $status->label() }}
</span>