@php
    $inputId = $inputId();
    $labelId = $inputId.'-label';
    $options = [
        'disabled' => $disabled,
        'penColor' => $penColor,
        'backgroundColor' => $backgroundColor,
    ];
@endphp
<div data-slot="signature-pad" data-empty="true"
    x-data="{{ $alpine('uiSignaturePad', $options) }}"
    x-bind:data-empty="empty ? 'true' : 'false'"
    {{ $attributes->twMerge(['flex w-full flex-col gap-2']) }}>
    <div class="flex flex-col gap-2">
        <x-ui::field-label id="{{ $labelId }}">{{ $label }}</x-ui::field-label>
        <div data-slot="signature-pad-canvas-wrapper"
            class="{{ $cx(
                'relative overflow-hidden rounded-lg border bg-muted/20 dark:bg-input/30',
                $invalid ? 'border-destructive' : 'border-input',
                $disabled ? 'opacity-50' : '',
            ) }}"
            style="height: {{ $resolvedHeight() }}px">
            <canvas x-ref="canvas" data-slot="signature-pad-canvas" role="img"
                aria-labelledby="{{ $labelId }}"
                @if ($description) aria-describedby="{{ $inputId }}-description" @endif
                class="{{ $cx('block size-full text-foreground', $disabled ? 'cursor-not-allowed' : 'cursor-crosshair touch-none') }}"
                x-on:pointerdown="onPointerDown($event)"
                x-on:pointermove="onPointerMove($event)"
                x-on:pointerup="onPointerUp($event)"
                x-on:pointercancel="onPointerUp($event)"></canvas>
            <span data-slot="signature-pad-placeholder"
                class="pointer-events-none absolute inset-0 flex items-center justify-center text-sm text-muted-foreground"
                x-show="empty">{{ $placeholder }}</span>
        </div>
        <input type="hidden" x-ref="input" name="{{ $name }}" value="" />
    </div>

    @if ($description || $showActions)
        <div class="flex flex-wrap items-center justify-between gap-2">
            @if ($description)
                <p id="{{ $inputId }}-description" data-slot="field-description" class="text-sm text-muted-foreground">{{ $description }}</p>
            @else
                <span></span>
            @endif
            @if ($showActions)
                <div class="ml-auto flex items-center gap-2">
                    <x-ui::button variant="outline" size="sm" type="button" x-on:click="undo()"
                        :disabled="$disabled" x-bind:disabled="disabled || empty">
                        <x-ui::icon name="undo-2" class="size-3.5" />
                        {{ $undoLabel }}
                    </x-ui::button>
                    <x-ui::button variant="outline" size="sm" type="button" x-on:click="clear()"
                        :disabled="$disabled" x-bind:disabled="disabled || empty">
                        <x-ui::icon name="eraser" class="size-3.5" />
                        {{ $clearLabel }}
                    </x-ui::button>
                </div>
            @endif
        </div>
    @endif

    <p class="sr-only" role="status" aria-live="polite" x-text="announcement"></p>
</div>
