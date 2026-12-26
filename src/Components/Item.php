<?php

namespace Weblegko\UI\Components;

class Item extends Component
{
    public function __construct(
        public string $variant = 'default',
        public string $size = 'default',
        public ?string $href = null,
        public ?string $as = null,
    ) {
    }

    public function tag(): string
    {
        return ($this->as === 'a' || $this->href !== null) ? 'a' : 'div';
    }

    public function classes(): string
    {
        $base = 'group/item flex w-full flex-wrap items-center rounded-lg border text-sm transition-colors duration-100 outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 [a]:transition-colors [a]:hover:bg-muted';

        $variants = [
            'default' => 'border-transparent',
            'outline' => 'border-border',
            'muted' => 'border-transparent bg-muted/50',
        ];

        $sizes = [
            'default' => 'gap-2.5 px-3 py-2.5',
            'sm' => 'gap-2.5 px-3 py-2.5',
            'xs' => 'gap-2 px-2.5 py-2 in-data-[slot=dropdown-menu-content]:p-0 in-data-[slot=menu-content]:p-0',
        ];

        return $this->cx(
            $base,
            $variants[$this->variant] ?? $variants['default'],
            $sizes[$this->size] ?? $sizes['default'],
        );
    }
}
