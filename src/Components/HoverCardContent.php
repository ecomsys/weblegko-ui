<?php

namespace Weblegko\UI\Components;

class HoverCardContent extends Component
{
    public function __construct(
        public string $side = 'bottom',
        public string $align = 'center',
        public int $sideOffset = 4,
    ) {
    }

    public function positionClasses(): string
    {
        // Invisible bridge across the gap between the trigger and the panel
        // so the pointer can move into the card without closing it.
        return match ($this->side) {
            'top' => 'before:absolute before:inset-x-0 before:top-full before:h-1',
            'left' => 'before:absolute before:inset-y-0 before:left-full before:w-1',
            'right' => 'before:absolute before:inset-y-0 before:right-full before:w-1',
            default => 'before:absolute before:inset-x-0 before:bottom-full before:h-1',
        };
    }
}
