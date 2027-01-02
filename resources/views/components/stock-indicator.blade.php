@php
    $resolved = $resolvedStatus();
    $sizes = [
        'sm' => ['text' => 'text-xs gap-1.5', 'dot' => 'size-1.5'],
        'default' => ['text' => 'text-sm gap-2', 'dot' => 'size-2'],
        'lg' => ['text' => 'text-base gap-2', 'dot' => 'size-2.5'],
    ];
    $sizeConf = $sizes[$size] ?? $sizes['default'];
    $statuses = [
        'in-stock' => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-600 dark:text-emerald-400'],
        'low-stock' => ['dot' => 'bg-amber-500', 'text' => 'text-amber-600 dark:text-amber-400'],
        'out-of-stock' => ['dot' => 'bg-destructive', 'text' => 'text-destructive'],
        'preorder' => ['dot' => 'bg-sky-500', 'text' => 'text-sky-600 dark:text-sky-400'],
        'backorder' => ['dot' => 'bg-violet-500', 'text' => 'text-violet-600 dark:text-violet-400'],
    ];
    $conf = $statuses[$resolved];
    $text = $text();
    $isLow = $resolved === 'low-stock';
@endphp
<span data-slot="stock-indicator" data-status="{{ $resolved }}" role="status"
    @if ($quantity !== null && $showQuantity && $resolved === 'in-stock') data-quantity="{{ $quantity }}" @endif
    {{ $attributes->twMerge(['inline-flex items-center font-medium', $sizeConf['text'], $conf['text']]) }}>
    <span data-slot="stock-indicator-dot" aria-hidden="true"
        class="{{ $cx('inline-block shrink-0 rounded-full', $sizeConf['dot'], $conf['dot'], $isLow ? 'animate-pulse motion-reduce:animate-none' : '') }}"></span>
    <span data-slot="stock-indicator-label">{{ $text }}</span>
</span>
