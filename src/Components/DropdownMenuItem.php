<?php

namespace Weblegko\UI\Components;

class DropdownMenuItem extends Component
{
    public function __construct(
        public string $variant = 'default',
        public bool $inset = false,
        public bool $disabled = false,
    ) {
    }

    public function classes(): string
    {
        return $this->cx(
            'group/dropdown-menu-item relative flex w-full cursor-default items-center gap-1.5 rounded-md px-1.5 py-1 text-left text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground not-data-[variant=destructive]:focus:**:text-accent-foreground data-[variant=destructive]:text-destructive data-[variant=destructive]:focus:bg-destructive/10 data-[variant=destructive]:focus:text-destructive dark:data-[variant=destructive]:focus:bg-destructive/20 data-disabled:pointer-events-none data-disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4 data-[variant=destructive]:*:[svg]:text-destructive',
            $this->inset ? 'pl-7' : '',
        );
    }
}
