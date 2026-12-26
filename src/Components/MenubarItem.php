<?php

namespace Weblegko\UI\Components;

class MenubarItem extends Component
{
    public function __construct(
        public string $variant = 'default',
        public bool $disabled = false,
        public bool $inset = false,
        public ?string $value = null,
    ) {
    }
}
