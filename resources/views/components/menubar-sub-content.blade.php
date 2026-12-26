<div data-slot="menubar-sub-content" role="menu" data-side="right" data-align="start" x-show="open" x-cloak
    x-on:keydown="onSubContentKeydown($event)"
    x-on:pointerenter="onPointerEnter($event)" x-on:pointerleave="onPointerLeave($event)"
    {{ $attributes->twMerge(['fixed z-50 min-w-32 rounded-lg bg-popover p-1 text-popover-foreground shadow-lg ring-1 ring-foreground/10 before:absolute before:right-full before:-top-2 before:-bottom-2 before:w-1 after:absolute after:left-full after:-top-2 after:-bottom-2 after:w-1']) }}>{{ $slot }}</div>
