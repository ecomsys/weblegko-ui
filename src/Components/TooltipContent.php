<?php

namespace Weblegko\UI\Components;

class TooltipContent extends Component
{
    public function __construct(
        public string $side = 'top',
        public string $align = 'center',
        public int $offset = 6,
        public bool $arrow = false,
    ) {
    }

    public function positionClasses(): string
    {
        return $this->cx(
            'group pointer-events-none fixed z-50 inline-flex w-fit max-w-xs items-center gap-1.5 rounded-md bg-foreground px-3 py-1.5 text-xs text-balance text-background data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95',
            'data-[side=top]:slide-in-from-bottom-2 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2',
        );
    }
}