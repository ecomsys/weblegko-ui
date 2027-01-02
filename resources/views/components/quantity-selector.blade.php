@php
    $initial = $initialValue();
    $sizes = [
        'sm' => ['h' => 'h-7', 'btn' => 'size-7', 'icon' => 'size-3.5', 'input' => 'w-10 px-1 text-xs'],
        'default' => ['h' => 'h-8', 'btn' => 'size-8', 'icon' => 'size-4', 'input' => 'w-12 px-1.5 text-sm'],
        'lg' => ['h' => 'h-9', 'btn' => 'size-9', 'icon' => 'size-4', 'input' => 'w-14 px-2 text-sm'],
    ];
    $conf = $sizes[$size] ?? $sizes['default'];
    $options = [
        'value' => $initial,
        'min' => $min,
        'max' => $max,
        'step' => max(1, $step),
        'disabled' => $disabled,
        'readonly' => $readonly,
        'invalid' => $invalid,
    ];
@endphp
<div data-slot="quantity-selector"
    x-data="{{ $alpine('uiQuantitySelector', $options) }}"
    x-on:keydown="onKeydown($event)"
    role="group"
    aria-label="{{ $attributes->get('aria-label') ?? 'Quantity' }}"
    @if ($invalid) aria-invalid="true" @endif
    x-bind:aria-invalid="invalid ? 'true' : null"
    {{ $attributes->except(['aria-label'])->twMerge(['inline-flex items-center text-sm']) }}>
    <button type="button" data-slot="quantity-selector-decrease" aria-label="{{ $decreaseLabel }}"
        x-on:click="decrease()"
        x-bind:disabled="!canDecrease"
        class="{{ $conf['btn'] }} inline-flex items-center justify-center rounded-l-lg border border-border bg-background text-foreground transition-colors hover:bg-muted focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:pointer-events-none disabled:opacity-40">
        <x-ui::icon name="minus" class="{{ $conf['icon'] }}" />
    </button>
    <input type="text" inputmode="numeric" autocomplete="off" data-slot="quantity-selector-input"
        @if ($id) id="{{ $id }}" @endif
        @if ($name) name="{{ $name }}" @endif
        value="{{ $initial }}"
        @if ($max !== null) max="{{ $max }}" @endif
        step="{{ max(1, $step) }}"
        x-ref="input"
        x-bind:value="value"
        x-on:input="onInput($event)"
        x-on:blur="onBlur($event)"
        @if ($disabled) disabled @endif
        @if ($readonly) readonly @endif
        aria-label="{{ $attributes->get('aria-label') ?? 'Quantity' }}"
        class="{{ $conf['h'] }} {{ $conf['input'] }} border-y border-border bg-background text-center font-medium tabular-nums text-foreground transition-colors select-none focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 read-only:bg-muted/40 aria-invalid:border-destructive aria-invalid:ring-destructive/20" />
    <button type="button" data-slot="quantity-selector-increase" aria-label="{{ $increaseLabel }}"
        x-on:click="increase()"
        x-bind:disabled="!canIncrease"
        class="{{ $conf['btn'] }} inline-flex items-center justify-center rounded-r-lg border border-border bg-background text-foreground transition-colors hover:bg-muted focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:pointer-events-none disabled:opacity-40">
        <x-ui::icon name="plus" class="{{ $conf['icon'] }}" />
    </button>
    <span class="sr-only" data-slot="quantity-selector-live" role="status" aria-live="polite" x-text="announcement"></span>
</div>
