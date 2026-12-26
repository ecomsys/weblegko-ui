<?php

namespace Weblegko\UI\Components;

class RadioGroup extends Component
{
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public string $orientation = 'vertical',
    ) {
    }
}
