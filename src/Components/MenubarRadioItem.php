<?php

namespace Weblegko\UI\Components;

class MenubarRadioItem extends Component
{
    public function __construct(
        public string $value,
        public bool $disabled = false,
        public bool $inset = false,
    ) {
    }
}
