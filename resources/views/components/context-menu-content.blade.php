<div data-slot="context-menu-content" data-state="open" x-ref="menu" role="menu" tabindex="-1" x-show="open" x-on:click.outside="hide()" x-on:keydown="onKeydown($event)" x-cloak
    x-bind:style="'left: ' + x + 'px; top: ' + y + 'px'"
    {{ $attributes->twMerge(['fixed z-50 max-h-96 min-w-36 origin-top overflow-x-hidden overflow-y-auto rounded-lg bg-popover p-1 text-popover-foreground shadow-md ring-1 ring-foreground/10 duration-100 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95']) }}>{{ $slot }}</div>
