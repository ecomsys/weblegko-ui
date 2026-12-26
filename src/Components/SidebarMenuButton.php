<?php

namespace Weblegko\UI\Components;

class SidebarMenuButton extends Component
{
    public function __construct(
        public ?string $href = null,
        public bool $active = false,
        public string $variant = 'default',
        public string $size = 'default',
        public ?string $tooltip = null,
        public bool $disabled = false,
    ) {
    }

    public function tag(): string
    {
        return $this->href !== null ? 'a' : 'button';
    }

    public function classes(): string
    {
        $base = 'peer/menu-button group/menu-button flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm ring-sidebar-ring outline-hidden transition-[width,height,padding] hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:opacity-50 data-active:bg-sidebar-accent data-active:font-medium data-active:text-sidebar-accent-foreground [&_svg]:size-4 [&_svg]:shrink-0 [&>span:last-child]:truncate';

        $variants = [
            'default' => '',
            'outline' => 'bg-background shadow-[0_0_0_0.0625rem_var(--sidebar-border)] hover:bg-sidebar-accent hover:text-sidebar-accent-foreground hover:shadow-[0_0_0_0.0625rem_var(--sidebar-accent)]',
        ];

        $sizes = [
            'default' => 'h-8',
            'sm' => 'h-7 text-xs',
            'lg' => 'h-12',
        ];

        return $this->cx(
            $base,
            $variants[$this->variant] ?? $variants['default'],
            $sizes[$this->size] ?? $sizes['default'],
        );
    }
}
