<div data-slot="sheet" x-data="{{ $alpine('uiDialog', ['open' => $open]) }}" x-on:keydown.escape.window="if (open) hide()" {{ $attributes->twMerge(['contents']) }}>{{ $slot }}</div>
