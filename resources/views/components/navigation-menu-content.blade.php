<div data-slot="navigation-menu-content" data-side="bottom" data-align="start" x-show="isOpen($el)" x-cloak x-bind:data-state="isOpen($el) ? 'open' : 'closed'"
    x-on:pointerenter="if ($event.pointerType === 'mouse') cancelClose()" x-on:pointerleave="if ($event.pointerType === 'mouse') scheduleClose()"
    x-on:focusout="onFocusOut($event)"
    {{ $attributes->twMerge(['fixed z-50 min-w-72 rounded-lg bg-popover p-1 text-popover-foreground shadow ring-1 ring-foreground/10 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 before:absolute before:inset-x-0 before:bottom-full before:h-1.5']) }}>{{ $slot }}</div>
