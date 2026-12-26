<div data-slot="menubar" x-data="uiMenubar" x-on:click.outside="if (! isInside($event.target)) close()"
    {{ $attributes->twMerge(['flex h-8 items-center gap-0.5 rounded-lg border border-border p-[0.1875rem]']) }}>{{ $slot }}</div>
