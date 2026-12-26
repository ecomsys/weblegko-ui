<?php

namespace Weblegko\UI\Components;

class InputGroupButton extends Button
{
    public function __construct(
        public string $variant = 'ghost',
        public string $size = 'xs',
        public string $type = 'button',
        public ?string $href = null,
        public ?string $as = null,
    ) {
    }

    public function classes(): string
    {
        return $this->cx(parent::classes(), 'flex items-center gap-2 shadow-none');
    }
}
