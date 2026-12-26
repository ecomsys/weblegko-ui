<?php

namespace Weblegko\UI\Components;

class MessageScrollerButton extends Component
{
    public function __construct(public string $direction = 'end')
    {
    }

    public function classes(): string
    {
        $base = 'absolute left-1/2 z-10 inline-flex size-7 -translate-x-1/2 items-center justify-center rounded-full border border-border bg-background text-foreground shadow-sm transition-[translate,scale,opacity] duration-200 hover:bg-muted hover:text-foreground data-[active=false]:pointer-events-none data-[active=false]:scale-95 data-[active=false]:opacity-0 data-[active=true]:translate-y-0 data-[active=true]:scale-100 data-[active=true]:opacity-100 focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 [&_svg]:pointer-events-none [&_svg:not([class*=\'size-\'])]:size-4';

        $position = $this->direction === 'start'
            ? 'top-4 data-[active=false]:-translate-y-full data-[direction=start]:[&_svg]:rotate-180'
            : 'bottom-4 data-[active=false]:translate-y-full';

        return $this->cx($base, $position);
    }
}
