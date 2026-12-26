<?php

namespace Weblegko\UI\Components;

class ToggleGroupItem extends Toggle
{
    public function __construct(
        public string $value,
        public ?string $variant = null,
        public ?string $size = null,
        public bool $disabled = false,
        public bool $pressed = false,
        public string $type = 'button',
    ) {
    }

    public function classes(): string
    {
        $inherit = [];

        if ($this->variant === null) {
            $inherit[] = 'group-data-[variant=outline]/toggle-group:border group-data-[variant=outline]/toggle-group:border-input group-data-[variant=outline]/toggle-group:bg-transparent group-data-[variant=outline]/toggle-group:hover:bg-muted';
        }

        if ($this->size === null) {
            $inherit[] = 'group-data-[size=sm]/toggle-group:h-7 group-data-[size=sm]/toggle-group:min-w-7 group-data-[size=sm]/toggle-group:rounded-[min(var(--radius-md),0.75rem)] group-data-[size=sm]/toggle-group:px-2.5 group-data-[size=sm]/toggle-group:text-[0.8rem] group-data-[size=sm]/toggle-group:[&_svg:not([class*=\'size-\'])]:size-3.5';
            $inherit[] = 'group-data-[size=lg]/toggle-group:h-9 group-data-[size=lg]/toggle-group:min-w-9 group-data-[size=lg]/toggle-group:px-2.5';
        }

        return $this->cx(
            parent::classes(),
            implode(' ', $inherit),
            'shrink-0 group-data-[spacing=0]/toggle-group:rounded-none group-data-[spacing=0]/toggle-group:px-2 group-data-[spacing=0]/toggle-group:has-data-[icon=inline-end]:pr-1.5 group-data-[spacing=0]/toggle-group:has-data-[icon=inline-start]:pl-1.5 focus:z-10 focus-visible:z-10 group-data-horizontal/toggle-group:data-[spacing=0]:first:rounded-l-lg group-data-vertical/toggle-group:data-[spacing=0]:first:rounded-t-lg group-data-horizontal/toggle-group:data-[spacing=0]:last:rounded-r-lg group-data-vertical/toggle-group:data-[spacing=0]:last:rounded-b-lg group-data-horizontal/toggle-group:data-[spacing=0]:data-[variant=outline]:border-l-0 group-data-vertical/toggle-group:data-[spacing=0]:data-[variant=outline]:border-t-0 group-data-horizontal/toggle-group:data-[spacing=0]:data-[variant=outline]:first:border-l group-data-vertical/toggle-group:data-[spacing=0]:data-[variant=outline]:first:border-t',
        );
    }
}
