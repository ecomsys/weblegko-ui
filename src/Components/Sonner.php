<?php

namespace Weblegko\UI\Components;

class Sonner extends Component
{
    public function __construct(public string $position = 'bottom-right', public int $duration = 4000)
    {
    }

    public function positionClasses(): string
    {
        return match ($this->position) {
            'top-left' => 'top-0 left-0',
            'top-center' => 'top-0 left-1/2 -translate-x-1/2',
            'top-right' => 'top-0 right-0',
            'bottom-left' => 'bottom-0 left-0',
            'bottom-center' => 'bottom-0 left-1/2 -translate-x-1/2',
            default => 'bottom-0 right-0',
        };
    }
}