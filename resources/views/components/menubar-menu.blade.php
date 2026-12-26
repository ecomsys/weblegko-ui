<div data-slot="menubar-menu" {{ $attributes->twMerge(['relative']) }} x-on:pointerenter="if ($event.pointerType === 'mouse') onMenuHover($el)">{{ $slot }}</div>
