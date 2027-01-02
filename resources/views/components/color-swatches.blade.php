@php
    $optionsList = [];
    foreach ($options as $option) {
        if (is_string($option)) {
            $option = ['value' => $option, 'label' => $option, 'color' => $option];
        }
        if (! is_array($option)) {
            continue;
        }
        $optionValue = (string) ($option['value'] ?? '');
        $optionsList[] = [
            'value' => $optionValue,
            'label' => (string) ($option['label'] ?? $optionValue),
            'color' => (string) ($option['color'] ?? '#9ca3af'),
            'disabled' => ! empty($option['disabled']),
        ];
    }
    $initial = $value;
    if ($initial === null || ! in_array($initial, array_column($optionsList, 'value'), true)) {
        $initial = null;
    }
    $sizes = ['sm' => 'size-6', 'default' => 'size-8', 'lg' => 'size-10'];
    $swatchSize = $sizes[$size] ?? $sizes['default'];
    $shapeKey = in_array($shape, ['square', 'rounded'], true) ? $shape : 'circle';
    $shapeClass = ['circle' => 'rounded-full', 'square' => 'rounded-none', 'rounded' => 'rounded-lg'][$shapeKey];
    $options = [
        'value' => $initial,
        'disabled' => $disabled,
        'readonly' => $readonly,
        'options' => $optionsList,
    ];
@endphp
<div data-slot="color-swatches"
    x-data="{{ $alpine('uiColorSwatches', $options) }}"
    x-on:keydown="onKeydown($event)"
    role="radiogroup"
    aria-label="{{ $label }}"
    @if ($disabled) aria-disabled="true" @endif
    @if ($readonly) aria-readonly="true" @endif
    @if ($required) aria-required="true" @endif
    @if ($invalid) aria-invalid="true" @endif
    {{ $attributes->twMerge(['flex flex-wrap items-start gap-3 text-sm']) }}>
    <div class="flex flex-wrap items-start gap-3">
        @foreach ($optionsList as $i => $option)
            <div class="flex flex-col items-center gap-1">
                <button type="button" role="radio" data-slot="color-swatch" data-value="{{ $option['value'] }}"
                    aria-label="{{ $option['label'] }}"
                    title="{{ $option['label'] }}"
                    aria-checked="{{ $initial === $option['value'] ? 'true' : 'false' }}"
                    x-bind:aria-checked="value === @js($option['value']) ? 'true' : 'false'"
                    x-bind:tabindex="tabIndex === {{ $i }} ? '0' : '-1'"
                    x-bind:disabled="isDisabled(@js($option['value']))"
                    @if ($option['disabled'] || $disabled) disabled @endif
                    x-on:click="select(@js($option['value']))"
                    class="group relative inline-flex {{ $swatchSize }} items-center justify-center rounded-full focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none disabled:pointer-events-none disabled:opacity-40">
                    <span class="block h-full w-full {{ $shapeClass }} border border-border shadow-sm transition-shadow"
                        style="background-color: {{ $option['color'] }}"
                        x-bind:class="value === @js($option['value']) ? 'ring-2 ring-ring ring-offset-2 ring-offset-background' : ''"></span>
                    @if ($option['disabled'])
                        <span class="pointer-events-none absolute inset-0 overflow-hidden {{ $shapeClass }}" aria-hidden="true">
                            <span class="absolute top-1/2 left-1/2 h-[0.125rem] w-[150%] -translate-x-1/2 -translate-y-1/2 rotate-45 bg-destructive"></span>
                        </span>
                    @endif
                    @if (! $showLabels)
                        <span class="pointer-events-none absolute -top-8 left-1/2 z-10 -translate-x-1/2 rounded-md bg-foreground px-2 py-1 text-xs whitespace-nowrap text-background opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100"
                            aria-hidden="true">{{ $option['label'] }}</span>
                    @endif
                </button>
                @if ($showLabels)
                    <span class="text-xs text-muted-foreground">{{ $option['label'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
    <span class="sr-only" data-slot="color-swatches-live" role="status" aria-live="polite" x-text="announcement"></span>
    @if ($name)
        <input type="hidden" data-slot="color-swatches-input" name="{{ $name }}" value="{{ $initial }}"
            x-bind:value="value || ''" @disabled($disabled) />
    @endif
</div>
