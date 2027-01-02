<?php

namespace Weblegko\UI\Components;

/**
 * Single customer review with rating, author, verification badge and helpful count.
 */
class ReviewCard extends Component
{
    public function __construct(
        public string $name = 'Anonymous',
        public ?string $avatar = null,
        public int|float $rating = 0,
        public int $max = 5,
        public ?string $title = null,
        public ?string $date = null,
        public bool $verified = false,
        public string $body = '',
        public ?int $helpful = null,
        public array $images = [],
        public string $verifiedLabel = 'Verified purchase',
        public string $helpfulLabel = 'Helpful',
    ) {
    }

    public function initials(): string
    {
        $name = trim($this->name);
        if ($name === '') {
            return '?';
        }

        $parts = preg_split('/\s+/u', $name) ?: [$name];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : '?';
    }
}
