<?php

namespace Weblegko\UI\Components;

class CommandItem extends Component
{
    public function __construct(
        public ?string $value = null,
        public bool $disabled = false,
        public string|array|null $keywords = null,
    ) {
    }
}
