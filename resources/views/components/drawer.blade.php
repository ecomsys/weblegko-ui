<div data-slot="drawer" x-data="{{ $alpine('uiDrawer', ['open' => $open]) }}" {{ $attributes->twMerge(['contents']) }}>{{ $slot }}</div>
