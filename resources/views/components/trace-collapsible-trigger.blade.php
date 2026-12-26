<button type="button" data-slot="trace-collapsible-trigger" x-on:click="toggle()" x-bind:aria-expanded="open ? 'true' : 'false'" x-bind:data-state="open ? 'open' : 'closed'"
    {{ $attributes->twMerge(['group/trace-collapsible-trigger flex w-fit max-w-full min-w-0 cursor-pointer items-center gap-1 rounded-md text-left text-muted-foreground transition-colors outline-none hover:text-foreground focus-visible:ring-3 focus-visible:ring-ring/50 has-[[data-status=error]]:text-destructive']) }}>
    {{ $slot }}
    <span data-slot="trace-icon" aria-hidden="true" class="flex size-4 shrink-0 items-center justify-center transition-transform [&_svg]:pointer-events-none [&_svg:not([class*=\'size-\'])]:size-4 group-aria-expanded/trace-collapsible-trigger:rotate-90"><x-ui::icon name="chevron-right" /></span>
</button>
