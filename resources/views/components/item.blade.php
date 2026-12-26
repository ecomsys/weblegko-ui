@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="item" data-variant="{{ $variant }}" data-size="{{ $size }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</a>
@else
    <div data-slot="item" data-variant="{{ $variant }}" data-size="{{ $size }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</div>
@endif
