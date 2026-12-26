@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="badge" data-variant="{{ $variant }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</a>
@else
    <span data-slot="badge" data-variant="{{ $variant }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</span>
@endif
