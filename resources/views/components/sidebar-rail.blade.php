<button type="button" data-slot="sidebar-rail" data-sidebar="rail" aria-label="Toggle Sidebar" tabindex="-1" title="Toggle Sidebar" x-on:click="toggle()"
    {{ $attributes->twMerge(['absolute inset-y-0 -right-2 z-20 hidden w-4 cursor-w-resize after:absolute after:inset-y-0 after:left-1/2 after:w-[0.125rem] after:-translate-x-1/2 hover:after:bg-sidebar-border md:flex']) }}></button>
