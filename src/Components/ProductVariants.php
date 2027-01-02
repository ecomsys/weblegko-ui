<?php

namespace Weblegko\UI\Components;

/**
 * Universal product option selector: color, size and text option groups.
 */
class ProductVariants extends Component
{
    public function __construct(
        public array $groups = [],
        public ?string $name = null,
        public bool $disabled = false,
        public bool $readonly = false,
        public bool $invalid = false,
        public bool $clearable = true,
        public string $label = 'Product options',
        public array $unavailable = [],
    ) {
    }
}
