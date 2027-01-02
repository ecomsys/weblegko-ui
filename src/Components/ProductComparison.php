<?php

namespace Weblegko\UI\Components;

/**
 * Comparison table for selected products with removable columns.
 */
class ProductComparison extends Component
{
    public function __construct(
        public array $products = [],
        public array $specs = [],
        public string $label = 'Product comparison',
        public bool $removable = true,
        public bool $highlightDifferences = true,
        public ?string $emptyLabel = null,
        public string $priceLabel = 'Price',
        public string $ratingLabel = 'Rating',
        public string $stockLabel = 'Availability',
        public string $removeLabel = 'Remove product',
        public string $imageLabel = 'Image',
        public string $productLabel = 'Product',
    ) {
    }

    public function emptyText(): string
    {
        return $this->emptyLabel ?? 'No products to compare.';
    }

    /**
     * @return array<int, array{key: string, label: string, type: string}>
     */
    public function rows(): array
    {
        $rows = [
            ['key' => 'price', 'label' => $this->priceLabel, 'type' => 'price'],
            ['key' => 'rating', 'label' => $this->ratingLabel, 'type' => 'rating'],
            ['key' => 'stock', 'label' => $this->stockLabel, 'type' => 'stock'],
        ];

        foreach ($this->specs as $attribute) {
            if (is_string($attribute)) {
                $attribute = ['key' => $attribute, 'label' => ucfirst(str_replace(['_', '-'], ' ', $attribute))];
            }
            if (! is_array($attribute)) {
                continue;
            }
            $key = (string) ($attribute['key'] ?? '');
            if ($key === '' || in_array($key, ['price', 'rating', 'stock'], true)) {
                continue;
            }
            $rows[] = [
                'key' => $key,
                'label' => (string) ($attribute['label'] ?? ucfirst(str_replace(['_', '-'], ' ', $key))),
                'type' => 'text',
            ];
        }

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $product
     */
    public function cellValue(array $product, string $key): string
    {
        $attributes = $product['attributes'] ?? [];
        if (is_array($attributes) && array_key_exists($key, $attributes)) {
            $value = $attributes[$key];
        } else {
            $value = $product[$key] ?? '';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * @param  array<int, array<string, mixed>>  $products
     * @param  array{key: string, label: string, type: string}  $row
     */
    public function differs(array $products, array $row): bool
    {
        if (count($products) < 2) {
            return false;
        }

        $values = [];
        foreach ($products as $product) {
            $value = match ($row['type']) {
                'price' => is_scalar($product['price'] ?? null) ? (string) $product['price'] : '',
                'rating' => is_scalar($product['rating'] ?? null) ? (string) $product['rating'] : '',
                'stock' => is_scalar($product['stock'] ?? null) ? (string) $product['stock'] : '',
                default => $this->cellValue(is_array($product) ? $product : [], $row['key']),
            };
            $values[] = strtolower(trim($value));
        }

        $values = array_values(array_unique(array_filter($values, static fn ($value) => $value !== '')));

        return count($values) > 1;
    }

    /**
     * @return array<int, string>
     */
    public function ids(): array
    {
        $ids = [];
        foreach (array_values($this->products) as $index => $product) {
            $id = is_array($product) ? ($product['id'] ?? $index) : $index;
            $ids[] = (string) $id;
        }

        return $ids;
    }
}
