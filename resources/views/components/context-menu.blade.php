<div data-slot="context-menu" x-data="uiContextMenu" x-on:keydown.escape.window="if (open) hide(true)" {{ $attributes->twMerge(['contents']) }}>{{ $slot }}</div>
