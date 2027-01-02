@php
    $stars = $stars();
    $sizes = [
        'sm' => ['icon' => 'size-3.5', 'text' => 'text-xs'],
        'default' => ['icon' => 'size-4', 'text' => 'text-sm'],
        'lg' => ['icon' => 'size-5', 'text' => 'text-base'],
    ];
    $sizeConf = $sizes[$size] ?? $sizes['default'];
    $valueText = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    $valueText = $valueText === '' ? '0' : $valueText;
@endphp
<div data-slot="star-rating" role="img" aria-label="{{ $srLabel() }}"
    {{ $attributes->twMerge(['inline-flex items-center gap-1.5 text-sm']) }}>
    <span class="inline-flex items-center gap-0.5" aria-hidden="true">
        @foreach ($stars as $type)
            @if ($type === 'full')
                <x-ui::icon name="star" class="{{ $sizeConf['icon'] }} text-amber-500 dark:text-amber-400" fill="currentColor" />
            @elseif ($type === 'half')
                <x-ui::icon name="star-half" class="{{ $sizeConf['icon'] }} text-amber-500 dark:text-amber-400" fill="currentColor" />
            @else
                <x-ui::icon name="star" class="{{ $sizeConf['icon'] }} text-muted-foreground/40" />
            @endif
        @endforeach
    </span>
    @if ($showValue)
        <span data-slot="star-rating-value" class="font-medium text-foreground {{ $sizeConf['text'] }}">{{ $valueText }}</span>
    @endif
    @if ($count !== null && $count >= 0)
        <span data-slot="star-rating-count" class="text-muted-foreground {{ $sizeConf['text'] }}">({{ number_format($count) }})</span>
    @endif
</div>
