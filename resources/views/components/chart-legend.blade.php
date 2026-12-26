<div data-slot="chart-legend" {{ $attributes->twMerge(['flex flex-wrap items-center gap-3 text-xs text-muted-foreground']) }}>
    @foreach ($items() as $item)
        <x-ui::chart-legend-item :label="$item['label']" :color="$item['color']" />
    @endforeach
</div>
