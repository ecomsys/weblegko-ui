<?php
    $options = [
        'value' => $value,
        'month' => $month,
        'min' => $min,
        'max' => $max,
        'weekStartsOn' => $weekStartsOn,
        'showOutsideDays' => $showOutsideDays,
        'disabled' => array_values($disabled),
        'mode' => $mode,
        'start' => $start,
        'end' => $end,
        'locale' => $locale,
    ];
?>
<div data-slot="calendar" x-data="{{ $alpine('uiCalendar', $options) }}"
    x-on:ui-calendar-set="setValueFromEvent($event)"
    {{ $attributes->twMerge(['w-fit min-w-[12.25rem] max-w-[24rem] rounded-lg border border-border bg-background p-2']) }}>
    <div class="flex items-center justify-between gap-1">
        <button type="button" data-slot="calendar-prev" x-bind:aria-label="prevLabel" x-bind:disabled="! canPrev()" x-on:click="prevMonth()"
            class="inline-flex size-7 shrink-0 items-center justify-center rounded-md text-sm transition-colors outline-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50">
            <x-ui::icon name="chevron-left" class="size-4" />
        </button>
        <div data-slot="calendar-caption" aria-live="polite" aria-atomic="true" x-text="monthLabel" class="flex h-7 min-w-0 flex-1 items-center justify-center truncate text-sm font-medium select-none"></div>
        <button type="button" data-slot="calendar-next" x-bind:aria-label="nextLabel" x-bind:disabled="! canNext()" x-on:click="nextMonth()"
            class="inline-flex size-7 shrink-0 items-center justify-center rounded-md text-sm transition-colors outline-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50">
            <x-ui::icon name="chevron-right" class="size-4" />
        </button>
    </div>
    <div data-slot="calendar-grid" role="grid" x-bind:aria-label="monthLabel" class="mt-2 flex flex-col gap-y-1">
        <div role="row" class="mb-1 grid grid-cols-7">
            <template x-for="label in weekdayLabels" :key="label">
                <div role="columnheader" class="flex aspect-square min-w-[1.75rem] w-full items-center justify-center text-[0.8rem] font-normal text-muted-foreground select-none" x-text="label"></div>
            </template>
        </div>
        <template x-for="(week, weekIndex) in weeks" :key="weekIndex">
            <div role="row" class="grid grid-cols-7">
                <template x-for="day in week" :key="day.iso">
                    <button type="button" role="gridcell" data-slot="calendar-day"
                        x-bind:data-day="day.iso"
                        x-bind:data-selected="day.selected ? 'true' : 'false'"
                        x-bind:data-today="day.today ? 'true' : 'false'"
                        x-bind:data-outside="day.outside ? 'true' : 'false'"
                        x-bind:data-range-start="day.rangeStart ? 'true' : 'false'"
                        x-bind:data-range-middle="day.rangeMiddle ? 'true' : 'false'"
                        x-bind:data-range-end="day.rangeEnd ? 'true' : 'false'"
                        x-bind:disabled="day.disabled || (! showOutsideDays && day.outside)"
                        x-bind:tabindex="(! showOutsideDays && day.outside) ? -1 : day.tabindex"
                        x-bind:aria-label="day.ariaLabel"
                        x-bind:aria-current="day.today ? 'date' : null"
                        x-bind:aria-selected="day.selected || day.rangeMiddle ? 'true' : 'false'"
                        x-on:click="select(day)"
                        x-on:keydown="onDayKeydown($event, day)"
                        x-text="day.day"
                        class="relative isolate z-10 flex aspect-square min-w-[1.75rem] w-full items-center justify-center rounded-md p-0 text-sm font-normal transition-colors outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50"
                        x-bind:class="{
                            'bg-primary text-primary-foreground hover:bg-primary/90': day.selected || day.rangeStart || day.rangeEnd,
                            'bg-muted text-foreground': (day.today && ! day.selected && ! day.rangeStart && ! day.rangeEnd) || day.rangeMiddle,
                            'text-muted-foreground': day.outside && ! day.selected && ! day.rangeStart && ! day.rangeEnd && ! day.rangeMiddle,
                            'rounded-l-md': day.rangeStart && ! day.rangeEnd,
                            'rounded-r-md': day.rangeEnd && ! day.rangeStart,
                            'invisible': ! showOutsideDays && day.outside
                        }"></button>
                </template>
            </div>
        </template>
    </div>
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="value" />
    @endif
</div>