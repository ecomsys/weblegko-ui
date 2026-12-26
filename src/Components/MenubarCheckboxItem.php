<?php

namespace Weblegko\UI\Components;

class MenubarCheckboxItem extends Component
{
    public function __construct(
        public bool $checked = false,
        public bool $disabled = false,
        public bool $inset = false,
        public ?string $value = null,
    ) {
    }
}
