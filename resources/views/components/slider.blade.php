@php
    $values = $initialValues();
    $fallbackLabel = $attributes->get('aria-label');
    $rootAttributes = $attributes->except('aria-label');
@endphp
<div data-slot="slider" data-orientation="{{ $orientation }}" data-disabled="{{ $disabled ? 'true' : 'false' }}"
    @if ($id) id="{{ $id }}" @endif
    x-data="{{ $alpine('uiSlider', ['values' => $values, 'min' => $min + 0, 'max' => $max + 0, 'step' => $step + 0, 'orientation' => $orientation, 'disabled' => $disabled]) }}"
    x-on:pointerdown="onPointerDown($event)"
    x-on:pointermove="onPointerMove($event)"
    x-on:pointerup="onPointerUp($event)"
    x-on:pointercancel="onPointerUp($event)"
    {{ $rootAttributes->twMerge(['relative flex w-full touch-none items-center select-none data-disabled:opacity-50 data-vertical:h-full data-vertical:min-h-40 data-vertical:w-auto data-vertical:flex-col']) }}>
    <div data-slot="slider-track" data-orientation="{{ $orientation }}" x-ref="track"
        class="relative grow overflow-hidden rounded-full bg-muted data-horizontal:h-1 data-horizontal:w-full data-vertical:h-full data-vertical:w-1">
        <div data-slot="slider-range" data-orientation="{{ $orientation }}" x-bind:style="rangeStyle"
            class="absolute bg-primary select-none data-horizontal:h-full data-vertical:w-full"></div>
    </div>

    @foreach ($values as $index => $initialValue)
        <div data-slot="slider-thumb" data-orientation="{{ $orientation }}" data-index="{{ $index }}"
            role="slider" tabindex="{{ $disabled ? -1 : 0 }}"
            aria-label="{{ $labelFor($index, $fallbackLabel) }}"
            aria-valuemin="{{ $min }}" aria-valuemax="{{ $max }}" aria-valuenow="{{ $initialValue }}"
            aria-orientation="{{ $orientation }}" aria-disabled="{{ $disabled ? 'true' : 'false' }}"
            x-bind:aria-valuenow="values[{{ $index }}]"
            x-bind:style="thumbStyle({{ $index }})"
            x-on:keydown="onThumbKeydown($event, {{ $index }})"
            class="group/slider-thumb absolute z-10 block size-3 shrink-0 cursor-pointer rounded-full border border-ring bg-white ring-ring/50 transition-[color,box-shadow] select-none after:absolute after:-inset-2 hover:ring-3 focus-visible:ring-3 focus-visible:outline-hidden active:cursor-grabbing active:ring-3 disabled:pointer-events-none disabled:opacity-50"></div>
    @endforeach

    @if ($name)
        @foreach ($values as $index => $initialValue)
            <input type="hidden" data-slot="slider-input"
                name="{{ $name }}{{ count($values) > 1 ? '[]' : '' }}"
                x-bind:value="values[{{ $index }}]" value="{{ $initialValue }}" />
        @endforeach
    @endif
</div>
