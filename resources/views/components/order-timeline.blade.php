@props(['order'])

@php
    $steps        = \App\Enums\OrderStatus::cases();
    $currentIndex = array_search($order->status, $steps, true);
    $logs         = $order->statusLogs->keyBy(fn ($log) => $log->status->value);
@endphp

<ol class="relative border-l-2 border-gray-200 ml-3 space-y-6">
    @foreach ($steps as $i => $step)
        @php
            $log       = $logs->get($step->value);
            $done      = $i <= $currentIndex;
            $isCurrent = $i === $currentIndex;
        @endphp

        {{-- Lewati tahap yang terlewat tanpa log (misal "Menunggu dijemput" pada order walk-in) --}}
        @continue($i < $currentIndex && ! $log)

        <li class="ml-6">
            <span class="absolute -left-[11px] flex h-5 w-5 items-center justify-center rounded-full
                         {{ $done ? 'bg-blue-600' : 'bg-gray-300' }}
                         {{ $isCurrent ? 'ring-4 ring-blue-200' : '' }}">
                @if ($done) <span class="text-white text-xs">✓</span> @endif
            </span>

            <p class="font-medium {{ $done ? 'text-gray-900' : 'text-gray-400' }}">
                {{ $step->label() }}
            </p>

            @if ($log)
                <p class="text-sm text-gray-500">{{ $log->created_at->translatedFormat('d M Y, H:i') }}</p>
            @endif
        </li>
    @endforeach
</ol>