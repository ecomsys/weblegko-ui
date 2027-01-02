@php
    $priceVal = $priceValue();
    $originalVal = $originalValue();
    $hasOriginal = $originalVal !== null && $originalVal > $priceVal;
    $discount = $showDiscount ? $discountPercent() : null;
    $discountText = $discountLabel ?: ($discount !== null ? '-' . $discount . '%' : null);
    $priceText = $format($priceVal);
    $originalText = $hasOriginal ? $format($originalVal) : null;
    $layoutVariant = in_array($variant, ['compact', 'inline'], true) ? $variant : 'default';
    $sizes = [
        'sm' => ['price' => 'text-base', 'orig' => 'text-xs', 'suffix' => 'text-xs'],
        'default' => ['price' => 'text-xl', 'orig' => 'text-sm', 'suffix' => 'text-sm'],
        'lg' => ['price' => 'text-3xl', 'orig' => 'text-base', 'suffix' => 'text-base'],
    ];
    $conf = $sizes[$size] ?? $sizes['default'];
    $rowClass = $layoutVariant === 'default'
        ? 'flex flex-wrap items-baseline gap-x-2 gap-y-1'
        : 'flex flex-wrap items-center gap-2';
@endphp
<div data-slot="price-display" data-variant="{{ $layoutVariant }}" data-size="{{ $size }}"
    {{ $attributes->twMerge(['flex flex-col gap-1 text-sm']) }}>
    <div class="{{ $rowClass }}">
        <span data-slot="price-display-current" class="{{ $conf['price'] }} font-semibold tracking-tight text-foreground">{{ $priceText }}</span>
        @if ($hasOriginal)
            <span data-slot="price-display-original" class="{{ $conf['orig'] }} text-muted-foreground line-through">{{ $originalText }}</span>
        @endif
        @if ($discountText)
            <span data-slot="price-display-discount"
                class="inline-flex h-5 w-fit items-center rounded-4xl border border-destructive/20 bg-destructive/10 px-2 text-xs font-medium whitespace-nowrap text-destructive">{{ $discountText }}</span>
        @endif
        @if ($suffix)
            <span data-slot="price-display-suffix" class="{{ $conf['suffix'] }} text-muted-foreground">{{ $suffix }}</span>
        @endif
    </div>
    @if ($tax)
        <p data-slot="price-display-tax" class="text-xs leading-relaxed text-muted-foreground">{{ $tax }}</p>
    @endif
</div>
