@php
    $initial = $initialPosition();
    $horizontal = $orientation !== 'vertical';
    $options = [
        'position' => $initial,
        'orientation' => $horizontal ? 'horizontal' : 'vertical',
        'disabled' => $disabled,
    ];
@endphp
<div data-slot="before-after" data-orientation="{{ $horizontal ? 'horizontal' : 'vertical' }}"
    x-data="{{ $alpine('uiBeforeAfter', $options) }}"
    x-on:pointerdown="onPointerDown($event)"
    x-on:pointermove="onPointerMove($event)"
    x-on:pointerup="onPointerUp($event)"
    x-on:pointercancel="onPointerUp($event)"
    {{ $attributes->twMerge(['relative w-full overflow-hidden rounded-xl border border-border bg-muted select-none']) }}>
    <div class="relative aspect-video w-full" x-ref="frame"
        style="touch-action: {{ $horizontal ? 'pan-y' : 'pan-x' }}">
        <img src="{{ $after }}" alt="{{ $afterAlt }}"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover select-none" draggable="false" />
        <div data-slot="before-after-before" class="pointer-events-none absolute inset-0" x-bind:style="beforeStyle">
            <img src="{{ $before }}" alt="{{ $beforeAlt }}"
                class="h-full w-full object-cover select-none" draggable="false" />
        </div>
        <div data-slot="before-after-divider" class="pointer-events-none absolute z-[5] bg-background shadow-sm"
            x-bind:style="dividerStyle"></div>
        <button type="button" role="slider" data-slot="before-after-handle" x-ref="handle"
            aria-label="{{ $label }}"
            aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $initial }}"
            x-bind:aria-valuenow="Math.round(position)"
            x-bind:aria-valuetext="Math.round(position) + '%'"
            x-on:keydown="onKeydown($event)"
            @disabled($disabled)
            class="absolute z-10 inline-flex size-9 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-border bg-background text-foreground shadow-md transition-shadow hover:shadow-lg focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
            x-bind:style="handleStyle">
            <x-ui::icon :name="$horizontal ? 'chevrons-left-right' : 'chevrons-up-down'" class="size-5" />
        </button>
        @if ($beforeLabel)
            <span data-slot="before-after-label-before"
                class="pointer-events-none absolute top-3 left-3 z-10 rounded-md bg-background/80 px-2 py-1 text-xs font-medium text-foreground backdrop-blur-sm">{{ $beforeLabel }}</span>
        @endif
        @if ($afterLabel)
            <span data-slot="before-after-label-after"
                class="pointer-events-none absolute top-3 right-3 z-10 rounded-md bg-background/80 px-2 py-1 text-xs font-medium text-foreground backdrop-blur-sm">{{ $afterLabel }}</span>
        @endif
    </div>
    <span class="sr-only" data-slot="before-after-live" role="status" aria-live="polite" x-text="announcement"></span>
</div>
