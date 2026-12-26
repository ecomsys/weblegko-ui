@php
    $current = $currentValue();
    $maximum = $resolvedMax();
    $percent = $percentage();
@endphp
<div role="progressbar" aria-valuemin="0" aria-valuemax="{{ $maximum }}" aria-valuenow="{{ $current }}" data-slot="progress" data-value="{{ $current }}" data-max="{{ $maximum }}"
    x-data="{{ $alpine('uiProgress', ['value' => $current, 'max' => $maximum]) }}"
    {{ $attributes->except(['role', 'aria-valuemin', 'aria-valuemax', 'aria-valuenow', 'data-slot', 'data-value', 'data-max'])->twMerge(['relative flex h-1 w-full items-center overflow-x-hidden rounded-full bg-muted']) }}>
    <div data-slot="progress-indicator" class="size-full flex-1 bg-primary transition-all motion-reduce:transition-none" style="transform: translateX(-{{ 100 - $percent }}%)"></div>
</div>
