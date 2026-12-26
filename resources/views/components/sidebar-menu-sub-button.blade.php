@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="sidebar-menu-sub-button" data-sidebar="menu-sub-button" data-size="{{ $size }}" data-active="{{ $active ? 'true' : 'false' }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</a>
@else
    <button type="button" data-slot="sidebar-menu-sub-button" data-sidebar="menu-sub-button" data-size="{{ $size }}" data-active="{{ $active ? 'true' : 'false' }}" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</button>
@endif
