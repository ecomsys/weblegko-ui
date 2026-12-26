<?php

namespace Weblegko\UI\Components;

class CarouselPrevious extends Component
{
    public function classes(): string
    {
        $base = 'absolute inline-flex size-7 shrink-0 touch-manipulation items-center justify-center gap-1 rounded-full border border-border bg-background text-sm font-medium whitespace-nowrap transition-all outline-none select-none hover:bg-muted hover:text-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4';
        $position = 'inset-y-0 -left-12 my-auto group-data-[orientation=vertical]/carousel:-top-12 group-data-[orientation=vertical]/carousel:inset-y-auto group-data-[orientation=vertical]/carousel:left-1/2 group-data-[orientation=vertical]/carousel:-translate-x-1/2 group-data-[orientation=vertical]/carousel:rotate-90';

        return $this->cx($base, $position);
    }
}
