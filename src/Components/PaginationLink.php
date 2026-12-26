<?php

namespace Weblegko\UI\Components;

class PaginationLink extends Component
{
    public function __construct(
        public ?string $href = null,
        public bool $isActive = false,
        public string $size = 'icon',
    ) {
    }

    public function classes(): string
    {
        $base = 'inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border text-sm font-medium whitespace-nowrap transition-all outline-none select-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4';
        $variant = $this->isActive
            ? 'border-border bg-background hover:bg-muted hover:text-foreground'
            : 'border-transparent hover:bg-muted hover:text-foreground';
        $size = $this->size === 'icon' ? 'size-8' : 'h-8 px-2.5';

        return $this->cx($base, $variant, $size);
    }
}
