<?php

namespace Weblegko\UI\Components;

class Select extends Component
{
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public ?string $label = null,
        public string $placeholder = 'Select...',
        public bool $disabled = false,
    ) {
    }
}
