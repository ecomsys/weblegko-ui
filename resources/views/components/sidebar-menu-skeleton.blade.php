<div data-slot="sidebar-menu-skeleton" data-sidebar="menu-skeleton" {{ $attributes->twMerge(['flex h-8 items-center gap-2 rounded-md px-2']) }}>
    @if ($showIcon)
        <x-ui::skeleton class="size-4 rounded-md" data-sidebar="menu-skeleton-icon" />
    @endif
    <x-ui::skeleton class="h-4 max-w-(--skeleton-width) flex-1" data-sidebar="menu-skeleton-text" style="--skeleton-width: 70%" />
</div>
