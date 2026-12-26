<button type="button" data-slot="sidebar-trigger" data-sidebar="trigger" @disabled($disabled) x-on:click="toggle()"
    {{ $attributes->twMerge(['inline-flex size-7 shrink-0 items-center justify-center rounded-[min(var(--radius-md),0.75rem)] text-foreground transition-colors outline-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 [&_svg]:size-4 [&_svg]:shrink-0']) }}>
    <x-ui::icon name="panel-left" />
    <span class="sr-only">Toggle Sidebar</span>
</button>
