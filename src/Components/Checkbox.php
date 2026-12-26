<?php

namespace Weblegko\UI\Components;

class Checkbox extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public string $value = 'on',
        public bool $checked = false,
        public bool $disabled = false,
        public bool $indeterminate = false,
    ) {
    }
}
