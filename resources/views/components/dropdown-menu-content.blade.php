<div data-slot="dropdown-menu-content" data-align="{{ $align }}" data-side="{{ $side }}" data-state="open" x-ref="menu" role="menu" tabindex="-1" x-show="open" x-cloak
    x-on:keydown="onKeydown($event)"
    {{ $attributes->twMerge(['fixed z-50 max-h-96 min-w-32 origin-top overflow-x-hidden overflow-y-auto rounded-lg bg-popover p-1 text-popover-foreground shadow-md ring-1 ring-foreground/10 duration-100 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95']) }}>{{ $slot }}</div>
