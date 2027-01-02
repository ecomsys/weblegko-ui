<?php

namespace Weblegko\UI\Components;

/**
 * Product status label: New, Bestseller, Sale, Featured, Out of stock or custom.
 */
class ProductBadge extends Component
{
    public function __construct(
        public string $status = 'custom',
        public ?string $label = null,
        public ?string $variant = null,
        public ?string $icon = null,
        public string $size = 'default',
    ) {
    }

    public function meta(): array
    {
        $statuses = [
            'new' => ['label' => 'New', 'variant' => 'info', 'icon' => 'sparkles'],
            'bestseller' => ['label' => 'Bestseller', 'variant' => 'warning', 'icon' => 'flame'],
            'sale' => ['label' => 'Sale', 'variant' => 'destructive', 'icon' => 'tag'],
            'featured' => ['label' => 'Featured', 'variant' => 'featured', 'icon' => 'star'],
            'out-of-stock' => ['label' => 'Out of stock', 'variant' => 'muted', 'icon' => 'x-circle'],
            'custom' => ['label' => 'Badge', 'variant' => 'default', 'icon' => null],
        ];

        $base = $statuses[$this->status] ?? $statuses['custom'];

        return [
            'label' => $this->label ?? $base['label'],
            'variant' => $this->variant ?? $base['variant'],
            'icon' => $this->icon ?? $base['icon'],
        ];
    }

    public function classes(): string
    {
        $meta = $this->meta();

        $base = 'inline-flex w-fit shrink-0 items-center justify-center gap-1 rounded-4xl border px-2 py-0.5 text-xs font-medium whitespace-nowrap transition-all [&>svg]:pointer-events-none [&>svg]:size-3!';

        $variants = [
            'default' => 'border-transparent bg-primary text-primary-foreground',
            'secondary' => 'border-transparent bg-secondary text-secondary-foreground',
            'outline' => 'border-border bg-background text-foreground',
            'destructive' => 'border-destructive/20 bg-destructive/10 text-destructive dark:bg-destructive/20',
            'info' => 'border-sky-500/20 bg-sky-500/15 text-sky-700 dark:text-sky-400',
            'warning' => 'border-amber-500/20 bg-amber-500/15 text-amber-700 dark:text-amber-400',
            'featured' => 'border-violet-500/20 bg-violet-500/15 text-violet-700 dark:text-violet-400',
            'success' => 'border-emerald-500/20 bg-emerald-500/15 text-emerald-700 dark:text-emerald-400',
            'muted' => 'border-border bg-muted text-muted-foreground',
        ];

        $sizes = [
            'sm' => 'h-5 px-2 text-[0.7rem]',
            'default' => 'h-6 px-2.5 text-xs',
            'lg' => 'h-7 px-3 text-sm',
        ];

        return $this->cx(
            $base,
            $variants[$meta['variant']] ?? $variants['default'],
            $sizes[$this->size] ?? $sizes['default'],
        );
    }
}
