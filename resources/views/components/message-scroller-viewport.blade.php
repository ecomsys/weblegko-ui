<div x-ref="viewport" data-slot="message-scroller-viewport" x-on:scroll.passive="onScroll()"
    {{ $attributes->twMerge(['size-full min-h-0 min-w-0 scroll-fade-b no-scrollbar overflow-y-auto overscroll-auto contain-content']) }}>{{ $slot }}</div>
