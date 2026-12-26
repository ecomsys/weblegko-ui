<div data-slot="menubar-content" role="menu" tabindex="-1" data-side="bottom" data-align="{{ $align }}" x-show="isContentOpen($el)" x-cloak
    x-on:keydown="onContentKeydown($el, $event)"
    {{ $attributes->twMerge(['fixed z-50 min-w-40 origin-top rounded-lg bg-popover p-1 text-popover-foreground shadow-md ring-1 ring-foreground/10']) }}>{{ $slot }}</div>
