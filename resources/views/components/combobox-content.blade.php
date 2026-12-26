<div data-slot="combobox-content" x-ref="menu" x-show="open" x-cloak
    {{ $attributes->twMerge(['fixed z-50 max-h-72 overflow-hidden rounded-lg bg-popover text-popover-foreground shadow-md ring-1 ring-foreground/10']) }}>
    {{ $slot }}
</div>
