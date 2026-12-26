<?php
    $options = [
        'value' => $value,
        'month' => $month,
        'min' => $min,
        'max' => $max,
        'weekStartsOn' => $weekStartsOn,
        'showOutsideDays' => $showOutsideDays,
        'disabled' => array_values($disabled),
    ];
?>
<div data-slot="calendar" x-data="{{ $alpine('uiCalendar', $options) }}"
    {{ $attributes->twMerge(['w-fit rounded-lg border border-border bg-background p-2']) }}>
    <div class="flex items-center justify-between gap-1">
        <button type="button" data-slot="calendar-prev" aria-label="Go to previous month" x-bind:disabled="! canPrev()" x-on:click="prevMonth()"
            class="inline-flex size-8 shrink-0 items-center justify-center rounded-md text-sm transition-colors outline-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50">
            <x-ui::icon name="chevron-left" class="size-4" />
        </button>
        <div data-slot="calendar-caption" aria-live="polite" x-text="monthLabel" class="flex h-8 flex-1 items-center justify-center text-sm font-medium select-none"></div>
        <button type="button" data-slot="calendar-next" aria-label="Go to next month" x-bind:disabled="! canNext()" x-on:click="nextMonth()"
            class="inline-flex size-8 shrink-0 items-center justify-center rounded-md text-sm transition-colors outline-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50">
            <x-ui::icon name="chevron-right" class="size-4" />
        </button>
    </div>
    <div class="mt-2 flex">
        <template x-for="label in weekdayLabels" :key="label">
            <div class="flex h-8 w-8 items-center justify-center text-[0.8rem] font-normal text-muted-foreground select-none" x-text="label"></div>
        </template>
    </div>
    <div data-slot="calendar-grid" class="flex flex-col">
        <template x-for="(week, weekIndex) in weeks" :key="weekIndex">
            <div class="flex w-full">
                <template x-for="day in week" :key="day.iso">
                    <button type="button" data-slot="calendar-day"
                        x-bind:data-day="day.iso"
                        x-bind:data-selected="day.selected ? 'true' : 'false'"
                        x-bind:data-today="day.today ? 'true' : 'false'"
                        x-bind:data-outside="day.outside ? 'true' : 'false'"
                        x-bind:disabled="day.disabled"
                        x-bind:tabindex="day.tabindex"
                        x-bind:aria-label="day.ariaLabel"
                        x-bind:aria-selected="day.selected ? 'true' : 'false'"
                        x-show="showOutsideDays || ! day.outside"
                        x-on:click="select(day)"
                        x-on:keydown="onDayKeydown($event, day)"
                        x-text="day.day"
                        class="relative isolate z-10 flex size-8 items-center justify-center rounded-md p-0 text-sm font-normal transition-colors outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50"
                        x-bind:class="{
                            'bg-primary text-primary-foreground hover:bg-primary/90': day.selected,
                            'bg-muted text-foreground': day.today && ! day.selected,
                            'text-muted-foreground': day.outside && ! day.selected
                        }"></button>
                </template>
            </div>
        </template>
    </div>
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="value" />
    @endif
</div>
