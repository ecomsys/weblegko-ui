<div data-slot="chart-tooltip" x-show="hover !== null" x-cloak role="status"
    {{ $attributes->twMerge(['pointer-events-none absolute top-2 right-2 z-10 min-w-32 rounded-lg border border-border bg-popover px-3 py-2 text-xs text-popover-foreground shadow-md']) }}>
    <div class="font-medium" x-text="labels[hover] ?? ''"></div>
    <template x-for="item in series" :key="item.key">
        <div class="mt-1 flex items-center gap-2">
            <span class="size-2 shrink-0 rounded-[0.125rem]" x-bind:style="'background-color:' + item.color"></span>
            <span x-text="item.label"></span>
            <span class="ml-auto font-medium tabular-nums" x-text="(values[hover] && values[hover][item.key] != null) ? values[hover][item.key] : '—'"></span>
        </div>
    </template>
</div>
