@php
    $options = array_filter([
        'open' => $open,
        'shortcut' => $shortcut,
        'persist' => $persist,
    ], fn ($value) => $value !== null);
@endphp
<div data-slot="sidebar-wrapper" x-data="{{ $alpine('uiSidebar', $options) }}"
    x-on:keydown.tab="if (isMobile && openMobile) trapTab($event)"
    {{ $attributes->twMerge(['group/sidebar-wrapper flex min-h-svh w-full has-data-[variant=inset]:bg-sidebar']) }}>
    {{ $slot }}
</div>
