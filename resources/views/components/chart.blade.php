@php($series = $series())
@php($legendItems = $legendItems())
<div data-slot="chart" x-data="{{ $alpine('uiChart', $alpineOptions()) }}"
    {{ $attributes->twMerge(['relative flex w-full flex-col gap-2 rounded-xl border border-border bg-card p-4 text-card-foreground']) }}>
    <div x-ref="container" class="relative w-full min-w-0 overflow-hidden">
        <svg x-ref="svg" viewBox="0 0 600 360" role="img" :aria-label="ariaLabel || '{{ $title ?? 'Chart' }}'"
            class="h-auto w-full overflow-hidden focus:outline-none" tabindex="0"></svg>

        <div x-show="tooltip.visible && tooltip.fixed" x-cloak
            data-slot="chart-tooltip"
            class="pointer-events-none absolute z-20 min-w-32 max-w-64 rounded-lg border border-border bg-popover px-3 py-2 text-xs text-popover-foreground shadow-md right-2 top-2">
            <div class="font-medium" x-text="tooltip.title"></div>
            <template x-for="item in tooltip.items" :key="item.key || item.label">
                <div class="mt-1 flex items-center gap-2">
                    <span class="size-2 shrink-0 rounded-[0.125rem]" x-bind:style="'background-color:' + item.color"></span>
                    <span x-text="item.label"></span>
                    <span class="ml-auto font-medium tabular-nums" x-text="item.valueText"></span>
                </div>
            </template>
            <div class="mt-1 text-muted-foreground" x-show="tooltip.percent != null" x-text="tooltip.percent"></div>
        </div>
    </div>

    <template x-teleport="body">
        <div x-show="tooltip.visible && !tooltip.fixed" x-cloak
            data-slot="chart-tooltip"
            class="pointer-events-none fixed left-0 top-0 z-50 min-w-32 max-w-64 rounded-lg border border-border bg-popover px-3 py-2 text-xs text-popover-foreground shadow-md"
            :style="'transform: translate(' + tooltip.x + 'px, ' + tooltip.y + 'px)'">
            <div class="font-medium" x-text="tooltip.title"></div>
            <template x-for="item in tooltip.items" :key="item.key || item.label">
                <div class="mt-1 flex items-center gap-2">
                    <span class="size-2 shrink-0 rounded-[0.125rem]" x-bind:style="'background-color:' + item.color"></span>
                    <span x-text="item.label"></span>
                    <span class="ml-auto font-medium tabular-nums" x-text="item.valueText"></span>
                </div>
            </template>
            <div class="mt-1 text-muted-foreground" x-show="tooltip.percent != null" x-text="tooltip.percent"></div>
        </div>
    </template>

    @if ($showLegend && $legendItems !== [])
        <x-ui::chart-legend :series="$legendItems" />
    @endif

    <table class="sr-only" aria-label="{{ $title ?? 'Chart data' }}">
        <thead>
            <tr>
                <th>Category</th>
                @foreach ($legendItems as $item)
                    <th>{{ $item['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if ($isCircular())
                @foreach ($legendItems as $item)
                    <tr>
                        <th>{{ $item['label'] }}</th>
                        <td>{{ $item['value'] }}</td>
                    </tr>
                @endforeach
            @else
                @foreach ($dataRows() as $row)
                    <tr>
                        <th>{{ $row['label'] ?? '' }}</th>
                        @foreach ($legendItems as $item)
                            <td>{{ ($row['values'] ?? [])[$item['key']] ?? '' }}</td>
                        @endforeach
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>