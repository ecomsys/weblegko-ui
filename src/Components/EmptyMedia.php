<?php

namespace Weblegko\UI\Components;

class EmptyMedia extends Component
{
    public function __construct(public string $variant = 'default')
    {
    }

    public function classes(): string
    {
        $base = 'mb-2 flex shrink-0 items-center justify-center [&_svg]:pointer-events-none [&_svg]:shrink-0';

        $variants = [
            'default' => 'bg-transparent',
            'icon' => 'flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted text-foreground [&_svg:not([class*=\'size-\'])]:size-4',
        ];

        return $this->cx($base, $variants[$this->variant] ?? $variants['default']);
    }
}
