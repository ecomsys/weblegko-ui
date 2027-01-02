@php
    $maxStars = $maxStars();
    $sizes = [
        'sm' => ['icon' => 'size-4', 'button' => 'size-7'],
        'default' => ['icon' => 'size-6', 'button' => 'size-9'],
        'lg' => ['icon' => 'size-8', 'button' => 'size-11'],
    ];
    $sizeConf = $sizes[$size] ?? $sizes['default'];
    $initial = max(0, min($maxStars, (int) round((float) $value)));
    $options = [
        'value' => $initial,
        'max' => $maxStars,
        'disabled' => $disabled,
        'readonly' => $readonly,
        'invalid' => $invalid,
        'allowClear' => $allowClear,
    ];
@endphp
<div data-slot="rating-input"
    x-data="{{ $alpine('uiRatingInput', $options) }}"
    x-on:keydown="onKeydown($event)"
    role="radiogroup"
    aria-label="{{ $ariaLabel ?: $label }}"
    @if ($disabled) aria-disabled="true" @endif
    @if ($readonly) aria-readonly="true" @endif
    @if ($required) aria-required="true" @endif
    @if ($invalid) aria-invalid="true" @endif
    x-bind:aria-invalid="invalid ? 'true' : null"
    {{ $attributes->twMerge(['inline-flex items-center gap-1 text-sm']) }}>
    <div class="inline-flex items-center gap-0.5" data-slot="rating-input-stars">
        @for ($i = 1; $i <= $maxStars; $i++)
            <button type="button" role="radio" data-slot="rating-input-star" data-value="{{ $i }}"
                aria-label="{{ $i }} of {{ $maxStars }}"
                aria-checked="{{ $initial === $i ? 'true' : 'false' }}"
                x-bind:aria-checked="value === {{ $i }} ? 'true' : 'false'"
                x-bind:tabindex="tabIndex === {{ $i }} ? '0' : '-1'"
                @disabled($disabled)
                x-on:mouseenter="if (!disabled && !readonly) hover = {{ $i }}"
                x-on:mouseleave="hover = 0"
                x-on:focus="if (!disabled && !readonly) hover = {{ $i }}"
                x-on:blur="hover = 0"
                x-on:click="select({{ $i }})"
                class="{{ $sizeConf['button'] }} inline-flex items-center justify-center rounded-md transition-colors focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50">
                <span class="relative inline-flex">
                    <x-ui::icon name="star" class="{{ $sizeConf['icon'] }} text-muted-foreground/40" />
                    <span data-slot="rating-input-star-fill" class="absolute inset-0"
                        x-show="display >= {{ $i }}"
                        @if ($initial < $i) style="display: none" @endif>
                        <x-ui::icon name="star" class="{{ $sizeConf['icon'] }} text-amber-500 dark:text-amber-400" fill="currentColor" />
                    </span>
                </span>
            </button>
        @endfor
    </div>
    @if ($invalid)
        <span class="sr-only" data-slot="rating-input-invalid">Invalid rating</span>
    @endif
    <span class="sr-only" data-slot="rating-input-live" role="status" aria-live="polite" x-text="announcement"></span>
    @if ($name)
        <input type="hidden" data-slot="rating-input-input" name="{{ $name }}" value="{{ $initial ?: '' }}"
            x-bind:value="value || ''" @disabled($disabled) />
    @endif
</div>
