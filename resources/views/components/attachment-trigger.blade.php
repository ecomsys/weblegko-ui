@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="attachment-trigger" {{ $attributes->twMerge(['absolute inset-0 z-10 outline-none']) }}><span class="sr-only">{{ $slot }}</span></a>
@else
    <button type="button" data-slot="attachment-trigger" {{ $attributes->twMerge(['absolute inset-0 z-10 outline-none']) }}><span class="sr-only">{{ $slot }}</span></button>
@endif
