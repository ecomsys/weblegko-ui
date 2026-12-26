<?php

namespace Weblegko\UI\Components;

class ComboboxInput extends Component
{
    public function __construct(
        public bool $showTrigger = true,
        public bool $showClear = false,
        public ?string $id = null,
    ) {
    }
}
