<?php

namespace Weblegko\UI\Components;

/**
 * Product stock availability indicator.
 */
class StockIndicator extends Component
{
    public function __construct(
        public string $status = 'in-stock',
        public ?int $quantity = null,
        public int $lowThreshold = 5,
        public bool $showQuantity = false,
        public ?string $label = null,
        public string $size = 'default',
    ) {
    }

    public function resolvedStatus(): string
    {
        $allowed = ['in-stock', 'low-stock', 'out-of-stock', 'preorder', 'backorder'];
        $status = in_array($this->status, $allowed, true) ? $this->status : 'in-stock';

        if ($status === 'in-stock' && $this->quantity !== null) {
            if ($this->quantity <= 0) {
                return 'out-of-stock';
            }
            if ($this->quantity <= max(0, $this->lowThreshold)) {
                return 'low-stock';
            }
        }

        return $status;
    }

    public function text(): string
    {
        if ($this->label !== null && $this->label !== '') {
            return $this->label;
        }

        $status = $this->resolvedStatus();

        if ($status === 'low-stock' && $this->showQuantity && $this->quantity !== null) {
            return $this->quantity > 0 ? 'Only '.$this->quantity.' left' : 'Out of stock';
        }

        if ($status === 'in-stock' && $this->showQuantity && $this->quantity !== null) {
            return $this->quantity.' in stock';
        }

        return match ($status) {
            'in-stock' => 'In stock',
            'low-stock' => 'Low stock',
            'out-of-stock' => 'Out of stock',
            'preorder' => 'Preorder',
            'backorder' => 'Backorder',
        };
    }
}
