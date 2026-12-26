<div data-slot="message-scroller-provider"
    x-data="{{ $alpine('uiMessageScroller', ['autoScroll' => $autoScroll, 'defaultScrollPosition' => $defaultScrollPosition]) }}"
    {{ $attributes->twMerge(['contents']) }}>{{ $slot }}</div>
