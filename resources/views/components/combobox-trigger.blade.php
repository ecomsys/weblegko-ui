<button type="button" data-slot="combobox-trigger" tabindex="-1" aria-label="Toggle options" x-bind:disabled="disabled" x-on:click.stop="toggleOpen()"
    {{ $attributes->twMerge(['inline-flex size-6 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground disabled:pointer-events-none disabled:opacity-50']) }}>
    {{ $slot }}
    <x-ui::icon name="chevron-down" class="size-4" />
</button>
