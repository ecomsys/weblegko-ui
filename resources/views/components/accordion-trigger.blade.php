<h3 class="flex">
    <button type="button" data-slot="accordion-trigger" @disabled($disabled)
        x-on:click="toggle(itemValue)"
        x-bind:aria-expanded="isOpen(itemValue) ? 'true' : 'false'"
        x-bind:data-state="isOpen(itemValue) ? 'open' : 'closed'"
        x-bind:id="'accordion-trigger-' + itemValue"
        x-bind:aria-controls="'accordion-content-' + itemValue"
        {{ $attributes->twMerge(['group/accordion-trigger relative flex flex-1 items-start justify-between rounded-lg border border-transparent py-2.5 text-left text-sm font-medium transition-all outline-none hover:underline focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none **:data-[slot=accordion-trigger-icon]:ml-auto **:data-[slot=accordion-trigger-icon]:size-4 **:data-[slot=accordion-trigger-icon]:text-muted-foreground']) }}>
        {{ $slot }}
        <x-ui::icon name="chevron-down" data-slot="accordion-trigger-icon" class="pointer-events-none size-4 shrink-0 text-muted-foreground transition-transform motion-reduce:transition-none group-aria-expanded/accordion-trigger:rotate-180" />
    </button>
</h3>
