<div data-slot="hover-card-content" data-side="{{ $side }}" data-align="{{ $align }}" x-ref="menu" x-bind:data-state="open ? 'open' : 'closed'"
    x-show="open" x-cloak role="dialog"
    x-on:pointerenter="if ($event.pointerType === 'mouse') show()" x-on:pointerleave="if ($event.pointerType === 'mouse') hide()"
    x-on:focusout="if (! isInside($event.relatedTarget)) hideNow()" x-on:keydown="onPanelKeydown($event)"
    {{ $attributes->twMerge(['fixed z-50 w-64 rounded-lg bg-popover p-2.5 text-sm text-popover-foreground shadow-md ring-1 ring-foreground/10 outline-hidden duration-100 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95', $positionClasses()]) }}>{{ $slot }}</div>
