<?php

namespace Weblegko\UI\Components;

/**
 * Product quantity control with increment/decrement buttons and numeric input.
 */
class QuantitySelector extends Component
{
    public function __construct(
        public ?string $name = null,
        public int $value = 1,
        public int $min = 1,
        public ?int $max = null,
        public int $step = 1,
        public bool $disabled = false,
        public bool $readonly = false,
        public bool $invalid = false,
        public ?string $id = null,
        public string $size = 'default',
        public string $decreaseLabel = 'Decrease quantity',
        public string $increaseLabel = 'Increase quantity',
    ) {
    }

    public function initialValue(): int
    {
        $min = $this->min;
        $max = $this->max ?? PHP_INT_MAX;

        return max($min, min($max, $this->value));
    }
}
