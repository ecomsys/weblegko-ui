<?php

namespace Weblegko\UI\Components;

/**
 * Display-only star rating with full, half and empty stars.
 */
class StarRating extends Component
{
    public function __construct(
        public float $value = 0,
        public int $max = 5,
        public string $size = 'default',
        public bool $showValue = false,
        public ?int $count = null,
        public bool $allowHalf = true,
        public ?string $label = null,
    ) {
    }

    public function maxStars(): int
    {
        return max(1, min(10, $this->max));
    }

    public function stars(): array
    {
        $value = max(0, min((float) $this->maxStars(), $this->value));
        $stars = [];

        for ($i = 1; $i <= $this->maxStars(); $i++) {
            $fill = $value - ($i - 1);
            if ($this->allowHalf) {
                $type = $fill >= 0.75 ? 'full' : ($fill >= 0.25 ? 'half' : 'empty');
            } else {
                $type = $fill >= 0.5 ? 'full' : 'empty';
            }
            $stars[] = $type;
        }

        return $stars;
    }

    public function srLabel(): string
    {
        $value = rtrim(rtrim(number_format($this->value, 2, '.', ''), '0'), '.');
        $value = $value === '' ? '0' : $value;

        return $this->label
            ? $this->label.' '.$value.' / '.$this->maxStars()
            : 'Rated '.$value.' out of '.$this->maxStars();
    }
}
