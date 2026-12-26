@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="input-group-button" data-size="{{ $size }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" data-slot="input-group-button" data-size="{{ $size }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</button>
@endif
