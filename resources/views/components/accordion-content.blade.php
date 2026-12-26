<div data-slot="accordion-content" x-show="isOpen(itemValue)" x-cloak
    x-bind:data-state="isOpen(itemValue) ? 'open' : 'closed'"
    {{ $attributes->twMerge(['overflow-hidden text-sm data-open:animate-accordion-down data-closed:animate-accordion-up']) }}>
    <div class="h-[var(--accordion-panel-height)] pt-0 pb-2.5 [&_a]:underline [&_a]:underline-offset-3 [&_a]:hover:text-foreground [&_p:not(:last-child)]:mb-4">{{ $slot }}</div>
</div>
