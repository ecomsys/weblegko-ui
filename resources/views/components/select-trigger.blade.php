<button type="button" data-slot="select-trigger" role="combobox" aria-haspopup="listbox" data-size="{{ $size }}"
    x-ref="trigger" x-bind:aria-expanded="open ? 'true' : 'false'" x-bind:data-state="open ? 'open' : 'closed'"
    x-bind:disabled="disabled" x-on:click="toggle()" x-on:keydown="onTriggerKeydown($event)"
    {{ $attributes->twMerge(['flex w-fit items-center justify-between gap-1.5 rounded-lg border border-input bg-transparent py-2 pr-2 pl-2.5 text-sm whitespace-nowrap transition-colors outline-none select-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-3 aria-invalid:ring-destructive/20 data-[size=default]:h-8 data-[size=sm]:h-7 data-[size=sm]:rounded-[min(var(--radius-md),0.625rem)] dark:bg-input/30 dark:hover:bg-input/50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4 [&_svg:not([class*=\'text-\'])]:text-muted-foreground']) }}>
    <span data-slot="select-value" class="line-clamp-1 flex items-center gap-1.5" x-text="label || placeholder" x-bind:class="label ? '' : 'text-muted-foreground'"></span>
    <x-ui::icon name="chevron-down" class="size-4" />
</button>
