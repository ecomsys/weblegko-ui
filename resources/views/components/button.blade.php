@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="button" data-variant="{{ $variant }}" data-size="{{ $size }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" data-slot="button" data-variant="{{ $variant }}" data-size="{{ $size }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</button>
@endif
