<?php

namespace Weblegko\UI\Components;

class ComboboxItem extends Component
{
    public function __construct(
        public string $value,
        public bool $disabled = false,
    ) {
    }
}
