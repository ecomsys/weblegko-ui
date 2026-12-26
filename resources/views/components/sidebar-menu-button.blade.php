@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="sidebar-menu-button" data-sidebar="menu-button" data-size="{{ $size }}" data-active="{{ $active ? 'true' : 'false' }}" @if ($tooltip) title="{{ $tooltip }}" @endif {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</a>
@else
    <button type="button" data-slot="sidebar-menu-button" data-sidebar="menu-button" data-size="{{ $size }}" data-active="{{ $active ? 'true' : 'false' }}" @if ($tooltip) title="{{ $tooltip }}" @endif @disabled($disabled) {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</button>
@endif
