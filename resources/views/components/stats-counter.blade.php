@php
    $options = [
        'value' => $value,
        'duration' => $duration,
        'decimals' => $decimals,
        'prefix' => $prefix,
        'suffix' => $suffix,
        'animated' => $animated,
    ];
@endphp
<div data-slot="stats-counter" x-data="{{ $alpine('uiStatsCounter', $options) }}"
    {{ $attributes->twMerge(['flex '.$layoutClass().' '.$spacingClass().' '.$alignClass()]) }}>
    @if ($icon)
        <x-ui::icon name="{{ $icon }}" class="{{ $iconSizeClass() }} text-muted-foreground {{ $iconClass }}" />
    @endif
    <span class="font-bold tracking-tight text-foreground {{ $valueSizeClass() }} {{ $valueClass }}" x-text="display()">0</span>
    @if ($label !== '' || $description !== '')
        <div class="flex flex-col {{ $align === 'center' ? 'items-center' : ($align === 'right' ? 'items-end' : 'items-start') }} gap-0.5">
            @if ($label !== '')
                <span class="{{ $labelSizeClass() }} text-muted-foreground {{ $labelClass }}">{{ $label }}</span>
            @endif
            @if ($description !== '')
                <span class="{{ $descriptionSizeClass() }} text-muted-foreground/80 {{ $descriptionClass }}">{{ $description }}</span>
            @endif
        </div>
    @endif
</div>