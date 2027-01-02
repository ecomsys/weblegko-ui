@php
    $side = in_array($side, ['left', 'right'], true) ? $side : 'left';
    $variant = in_array($variant, ['sidebar', 'floating', 'inset'], true) ? $variant : 'sidebar';
    $collapsible = in_array($collapsible, ['offcanvas', 'icon', 'none'], true) ? $collapsible : 'offcanvas';
@endphp
@php
    $initialSidebarState = 'expanded';
    if (isset($_COOKIE['sidebar_state']) && $_COOKIE['sidebar_state'] === 'false') {
        $initialSidebarState = 'collapsed';
    }
@endphp
<div data-slot="sidebar" data-side="{{ $side }}" data-variant="{{ $variant }}" data-collapsible="{{ $collapsible }}" data-state="{{ $initialSidebarState }}"
    x-bind:data-state="state" x-bind:data-mobile-open="openMobile ? 'true' : 'false'"
    {{ $attributes->twMerge(['group peer text-sidebar-foreground']) }}>
    <div data-slot="sidebar-gap" class="relative bg-transparent transition-[width] duration-200 ease-linear"></div>
    <div data-slot="sidebar-container" data-side="{{ $side }}">
        <div data-slot="sidebar-inner" class="relative flex size-full flex-col bg-sidebar text-sidebar-foreground">
            {{ $slot }}
        </div>
    </div>
    <div data-slot="sidebar-overlay" x-show="isMobile && openMobile" x-cloak x-on:click="setOpenMobile(false)" class="fixed inset-0 z-40 bg-black/50 md:hidden"></div>
</div>
