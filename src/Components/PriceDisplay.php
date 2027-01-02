<?php

namespace Weblegko\UI\Components;

/**
 * Universal price presentation: current, original, discount, suffix and tax.
 */
class PriceDisplay extends Component
{
    public function __construct(
        public float|int|string $price = 0,
        public float|int|string|null $original = null,
        public string $currency = 'USD',
        public ?string $locale = null,
        public ?string $suffix = null,
        public ?string $tax = null,
        public bool $showDiscount = true,
        public ?string $discountLabel = null,
        public string $variant = 'default',
        public string $size = 'default',
    ) {
    }

    public function priceValue(): float
    {
        return is_numeric($this->price) ? (float) $this->price : 0.0;
    }

    public function originalValue(): ?float
    {
        return is_numeric($this->original) ? (float) $this->original : null;
    }

    public function discountPercent(): ?int
    {
        $original = $this->originalValue();
        $price = $this->priceValue();

        if ($original === null || $original <= 0 || $price >= $original) {
            return null;
        }

        return (int) round(($original - $price) / $original * 100);
    }

    public function format(float $amount): string
    {
        $currency = trim($this->currency) !== '' ? trim($this->currency) : 'USD';
        $locale = $this->locale ?: 'en_US';

        if (class_exists(\NumberFormatter::class)) {
            $formatter = new \NumberFormatter(str_replace('-', '_', $locale), \NumberFormatter::CURRENCY);
            $formatted = $formatter->formatCurrency($amount, strtoupper($currency));
            if ($formatted !== false) {
                return $formatted;
            }
        }

        // Fallback when intl is unavailable: use the currency code as a prefix.
        return $currency.' '.number_format($amount, 2, '.', ',');
    }
}
