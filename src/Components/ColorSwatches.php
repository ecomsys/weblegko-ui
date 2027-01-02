<?php

namespace Weblegko\UI\Components;

/**
 * Color swatch selector with selected/disabled states, labels and keyboard support.
 */
class ColorSwatches extends Component
{
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public array $options = [],
        public string $shape = 'circle',
        public string $size = 'default',
        public bool $disabled = false,
        public bool $readonly = false,
        public bool $invalid = false,
        public bool $required = false,
        public bool $showLabels = false,
        public string $label = 'Color',
    ) {
    }
}
