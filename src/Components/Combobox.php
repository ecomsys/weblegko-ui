<?php

namespace Weblegko\UI\Components;

class Combobox extends Component
{
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public string $placeholder = 'Select...',
        public bool $disabled = false,
    ) {
    }
}
