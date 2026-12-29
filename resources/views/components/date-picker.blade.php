@php
    $userClass = (string) ($attributes->get('class') ?? '');
    $hasWidth = (bool) preg_match('/(^|\s)!?w-/', $userClass);
    $hasMaxOrMin = (bool) preg_match('/(^|\s)!?(min-w|max-w)-/', $userClass);
    $hasAnyWidth = $hasWidth || $hasMaxOrMin;

    // A max/min width alone needs a width to act on: let the root fill the
    // container up to that limit. Without width classes the root stays compact.
    $rootClass = $userClass;
    if ($hasMaxOrMin && ! $hasWidth) {
        $rootClass = trim('w-full '.$userClass);
    }

    // When the user sets a width, the calendar fills the popover and drops its
    // natural w-fit/max-width constraints.
    $calendarClass = $hasAnyWidth ? trim($userClass.' w-full max-w-none') : '';
@endphp
<div data-slot="date-picker"
    x-data="{{ $alpine('uiDatePicker', ['value' => $value, 'placeholder' => $placeholder, 'disabled' => $disabled, 'mode' => $mode, 'start' => $start, 'end' => $end, 'locale' => $locale, 'min' => $min, 'max' => $max, 'matchWidth' => $hasAnyWidth]) }}"
    x-on:click.outside="if (! isInside($event.target)) close()"
    x-on:keydown="onKeydown($event)"
    @php $attributes['class'] = $rootClass; @endphp
    {{ $attributes->twMerge(['relative inline-block w-56']) }}>
    <button type="button" data-slot="date-picker-trigger" x-ref="trigger" @if ($id) id="{{ $id }}" @endif aria-haspopup="dialog"
        x-bind:aria-expanded="open ? 'true' : 'false'" x-bind:data-state="open ? 'open' : 'closed'"
        @disabled($disabled) x-on:click="toggle()" x-on:keydown="onTriggerKeydown($event)"
        {{ $attributes->only('class')->twMerge(['flex h-8 w-full items-center justify-between gap-2 rounded-lg border border-border bg-background px-2.5 text-left text-sm font-medium whitespace-nowrap transition-all outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50']) }}>
        <span data-slot="date-picker-value" x-text="label || placeholder" x-bind:class="label ? '' : 'text-muted-foreground'" class="truncate"></span>
        <x-ui::icon name="calendar" class="size-4 shrink-0 text-muted-foreground" />
    </button>
    <div data-slot="date-picker-content" role="dialog" aria-label="Choose date" x-ref="menu" x-show="open" x-cloak
        x-on:keydown="onKeydown($event)" x-on:ui-calendar-change="pick($event)"
        class="fixed z-50 w-auto max-w-[24rem] rounded-lg border border-border bg-popover p-0 shadow-md">
        <x-ui::calendar :value="$value" :min="$min" :max="$max" :mode="$mode" :start="$start" :end="$end" :locale="$locale" class="border-0 bg-transparent {{ $calendarClass }}" />
    </div>
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="rangeValue" />
    @endif
</div>
