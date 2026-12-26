<?php

namespace Weblegko\UI\Components;

class RadioGroupItem extends Component
{
    public function __construct(
        public string $value,
        public ?string $id = null,
        public bool $disabled = false,
    ) {
    }
}
