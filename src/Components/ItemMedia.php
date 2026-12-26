<?php

namespace Weblegko\UI\Components;

class ItemMedia extends Component
{
    public function __construct(public string $variant = 'default')
    {
    }

    public function classes(): string
    {
        $base = 'flex shrink-0 items-center justify-center gap-2 group-has-data-[slot=item-description]/item:translate-y-0.5 group-has-data-[slot=item-description]/item:self-start [&_svg]:pointer-events-none';

        $variants = [
            'default' => 'bg-transparent',
            'icon' => '[&_svg:not([class*=\'size-\'])]:size-4',
            'image' => 'size-10 overflow-hidden rounded-sm group-data-[size=sm]/item:size-8 group-data-[size=xs]/item:size-6 [&_img]:size-full [&_img]:object-cover',
        ];

        return $this->cx($base, $variants[$this->variant] ?? $variants['default']);
    }
}
