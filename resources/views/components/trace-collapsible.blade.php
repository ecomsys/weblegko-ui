<div data-slot="trace-collapsible" x-data="{{ $alpine('uiCollapsible', ['open' => $open]) }}" {{ $attributes->twMerge(['flex w-full min-w-0 flex-col']) }}>{{ $slot }}</div>
