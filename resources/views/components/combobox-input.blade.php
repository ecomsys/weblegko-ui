<div data-slot="combobox-input-wrapper" x-on:click="if ($event.target === $el) $refs.input.focus()"
    {{ $attributes->twMerge(['flex h-8 w-full items-center gap-1 rounded-lg border border-input bg-transparent px-2.5 py-1 text-sm transition-colors focus-within:border-ring focus-within:ring-3 focus-within:ring-ring/50 dark:bg-input/30']) }}>
    <input data-slot="combobox-input" type="text" x-ref="input" @if ($id) id="{{ $id }}" @endif role="combobox" aria-autocomplete="list" aria-haspopup="listbox" autocomplete="off"
        x-bind:placeholder="placeholder" x-bind:disabled="disabled"
        x-bind:aria-expanded="open ? 'true' : 'false'"
        x-on:input="onInput($event)" x-on:focus="onFocus()" x-on:click="onClick()" x-on:keydown="onKeydown($event)"
        class="min-w-0 flex-1 bg-transparent outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50" />
    @if ($showClear)
        <button type="button" data-slot="combobox-clear" tabindex="-1" aria-label="Clear selection" x-show="value !== '' && value !== null" x-bind:disabled="disabled" x-on:click.stop="clear()"
            class="inline-flex size-6 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground disabled:pointer-events-none disabled:opacity-50">
            <x-ui::icon name="x" class="size-3.5" />
        </button>
    @endif
    @if ($showTrigger)
        <button type="button" data-slot="combobox-trigger" tabindex="-1" aria-label="Toggle options" x-bind:disabled="disabled" x-on:click.stop="toggleOpen()"
            @if ($showClear) x-show="value === '' || value === null" @endif
            class="inline-flex size-6 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground disabled:pointer-events-none disabled:opacity-50">
            <x-ui::icon name="chevron-down" class="size-4" />
        </button>
    @endif
</div>
