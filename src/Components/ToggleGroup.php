<?php

namespace Weblegko\UI\Components;

class ToggleGroup extends Component
{
    public function __construct(
        public string $type = 'single',
        public string|array|null $value = null,
        public string $orientation = 'horizontal',
        public string $variant = 'default',
        public string $size = 'default',
        public string|int $spacing = 2,
    ) {
    }
}
