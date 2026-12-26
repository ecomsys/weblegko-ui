<div data-slot="hover-card"
    x-data="{{ $alpine('uiHoverCard', ['open' => $open, 'openDelay' => $openDelay, 'closeDelay' => $closeDelay]) }}"
    x-on:pointerenter="if ($event.pointerType === 'mouse') show()" x-on:pointerleave="if ($event.pointerType === 'mouse') hide()"
    x-on:focusin="showNow()" x-on:focusout="if (! isInside($event.relatedTarget)) hideNow()"
    x-on:keydown.escape.window="hideNow()" x-on:keydown.tab="onRootTab($event)"
    {{ $attributes->twMerge(['relative inline-block']) }}>{{ $slot }}</div>
