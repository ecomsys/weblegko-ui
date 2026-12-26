<div data-slot="carousel" data-orientation="{{ $orientation }}" role="region" aria-roledescription="carousel" tabindex="0"
    style="--carousel-gap: {{ $gap * 0.25 }}rem"
    x-data="{{ $alpine('uiCarousel', ['orientation' => $orientation]) }}"
    x-on:keydown="onKeydown($event)"
    {{ $attributes->twMerge(['group/carousel relative outline-none']) }}>{{ $slot }}</div>
