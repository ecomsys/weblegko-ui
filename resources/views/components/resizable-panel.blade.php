<div data-slot="resizable-panel" data-size="{{ $defaultSize ?? '' }}" data-min="{{ $minSize ?? 10 }}" data-max="{{ $maxSize ?? 90 }}"
    @if ($defaultSize !== null) style="flex-grow: {{ $defaultSize }}; flex-basis: 0" @endif
    {{ $attributes->twMerge(['flex min-h-0 min-w-0 overflow-hidden']) }}>{{ $slot }}</div>
