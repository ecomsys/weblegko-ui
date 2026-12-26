<div data-slot="date-picker"
    x-data="{{ $alpine('uiDatePicker', ['value' => $value, 'placeholder' => $placeholder, 'disabled' => $disabled]) }}"
    x-on:click.outside="if (! isInside($event.target)) close()"
    x-on:keydown="onKeydown($event)"
    {{ $attributes->twMerge(['relative inline-block']) }}>
    <button type="button" data-slot="date-picker-trigger" x-ref="trigger" @if ($id) id="{{ $id }}" @endif aria-haspopup="dialog"
        x-bind:aria-expanded="open ? 'true' : 'false'" x-bind:data-state="open ? 'open' : 'closed'"
        @disabled($disabled) x-on:click="toggle()" x-on:keydown="onTriggerKeydown($event)"
        class="flex h-8 w-56 items-center justify-between gap-2 rounded-lg border border-border bg-background px-2.5 text-left text-sm font-medium whitespace-nowrap transition-all outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50">
        <span data-slot="date-picker-value" x-text="label || placeholder" x-bind:class="label ? '' : 'text-muted-foreground'" class="truncate"></span>
        <x-ui::icon name="calendar" class="size-4 shrink-0 text-muted-foreground" />
    </button>
    <div data-slot="date-picker-content" role="dialog" aria-label="Choose date" x-ref="menu" x-show="open" x-cloak
        x-on:keydown="onKeydown($event)" x-on:ui-calendar-change="pick($event)"
        class="fixed z-50 rounded-lg border border-border bg-popover p-0 shadow-md">
        <x-ui::calendar :value="$value" :min="$min" :max="$max" class="border-0 bg-transparent" />
    </div>
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="value" />
    @endif
</div>
