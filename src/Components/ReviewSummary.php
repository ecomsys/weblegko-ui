<?php

namespace Weblegko\UI\Components;

/**
 * Average rating summary with star rating and optional recommendation share.
 */
class ReviewSummary extends Component
{
    public function __construct(
        public int|float $rating = 0,
        public int $count = 0,
        public int $max = 5,
        public string $label = 'Average rating',
        public string $countLabel = 'reviews',
        public ?int $recommended = null,
        public string $recommendedLabel = 'of customers recommend this product',
        public bool $showStars = true,
    ) {
    }

    public function average(): float
    {
        return max(0.0, min((float) max(1, min(10, $this->max)), (float) $this->rating));
    }

    public function averageText(): string
    {
        return number_format($this->average(), 1);
    }

    public function recommendedPercent(): ?int
    {
        if ($this->recommended === null) {
            return null;
        }

        return (int) max(0, min(100, $this->recommended));
    }
}
