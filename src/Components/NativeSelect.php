<?php

namespace Weblegko\UI\Components;

class NativeSelect extends Component
{
    public function __construct(public string $size = 'default')
    {
    }

    public function sizeClasses(): string
    {
        return match ($this->size) {
            'sm' => 'data-[size=sm]:h-7 data-[size=sm]:rounded-[min(var(--radius-md),0.625rem)] data-[size=sm]:py-0.5',
            default => '',
        };
    }
}
