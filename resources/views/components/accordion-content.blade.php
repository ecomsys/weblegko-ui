<div data-slot="accordion-content" x-show="isOpen(itemValue)" x-collapse x-cloak
    x-bind:data-state="isOpen(itemValue) ? 'open' : 'closed'"
    x-bind:id="'accordion-content-' + itemValue"
    x-bind:aria-labelledby="'accordion-trigger-' + itemValue"
    role="region"
    {{ $attributes->twMerge(['overflow-hidden text-sm']) }}>
    <div class="pt-0 pb-2.5 [&_a]:underline [&_a]:underline-offset-3 [&_a]:hover:text-foreground [&_p:not(:last-child)]:mb-4">{{ $slot }}</div>
</div>
