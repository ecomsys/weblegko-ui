<?php

namespace Weblegko\UI\Components;

/**
 * Product card built on Gallery, Price Display, Product Badge, Star Rating,
 * and Stock Indicator.
 */
class ProductCard extends Component
{
    public function __construct(
        public string $title = '',
        public ?string $url = null,
        public ?string $description = null,
        public array $images = [],
        public int|float|string|null $price = null,
        public int|float|string|null $original = null,
        public string $currency = 'USD',
        public ?string $locale = null,
        public ?string $suffix = null,
        public ?string $tax = null,
        public array $badges = [],
        public ?float $rating = null,
        public ?int $reviewCount = null,
        public string $stock = 'in-stock',
        public ?int $stockQuantity = null,
        public bool $showStock = true,
        public ?string $productId = null,
        public ?string $imagesLabel = 'Product images',
    ) {}
}
