<?php

namespace Weblegko\UI\Components;

class SidebarMenuSubButton extends Component
{
    public function __construct(
        public ?string $href = null,
        public bool $active = false,
        public string $size = 'md',
    ) {
    }

    public function tag(): string
    {
        return $this->href !== null ? 'a' : 'button';
    }

    public function classes(): string
    {
        return $this->cx(
            'flex h-7 min-w-0 -translate-x-px items-center gap-2 overflow-hidden rounded-md px-2 text-sidebar-foreground ring-sidebar-ring outline-hidden hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:opacity-50 data-[size=md]:text-sm data-[size=sm]:text-xs data-active:bg-sidebar-accent data-active:text-sidebar-accent-foreground [&>span:last-child]:truncate [&>svg]:size-4 [&>svg]:shrink-0',
            $this->size === 'sm' ? 'text-xs' : 'text-sm',
        );
    }
}
