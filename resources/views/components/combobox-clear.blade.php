<button type="button" data-slot="combobox-clear" tabindex="-1" aria-label="Clear selection" x-bind:disabled="disabled" x-on:click.stop="clear()"
    {{ $attributes->twMerge(['inline-flex size-6 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground disabled:pointer-events-none disabled:opacity-50']) }}>
    {{ $slot }}
    <x-ui::icon name="x" class="size-3.5" />
</button>
