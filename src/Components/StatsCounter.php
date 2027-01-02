<?php

namespace Weblegko\UI\Components;

class StatsCounter extends Component
{
    public function __construct(
        public int|float $value = 0,
        public string $label = '',
        public string $description = '',
        public string $prefix = '',
        public string $suffix = '',
        public int $decimals = 0,
        public int $duration = 1200,
        public bool $animated = true,
        public string $size = 'default',
        public string $align = 'left',
        public string $layout = 'vertical',
        public ?string $icon = null,
        public string $iconSize = 'default',
        public string $spacing = 'default',
        public string $labelSize = 'default',
        public string $descriptionSize = 'default',
        public string $valueClass = '',
        public string $labelClass = '',
        public string $descriptionClass = '',
        public string $iconClass = '',
    ) {
    }

    public function valueSizeClass(): string
    {
        return match ($this->size) {
            'sm' => 'text-2xl',
            'lg' => 'text-5xl',
            'xl' => 'text-6xl',
            default => 'text-4xl',
        };
    }

    public function sizeClass(): string
    {
        return $this->valueSizeClass();
    }

    public function alignClass(): string
    {
        return match ($this->align) {
            'center' => 'items-center text-center',
            'right' => 'items-end text-right',
            default => 'items-start text-left',
        };
    }

    public function layoutClass(): string
    {
        return $this->layout === 'horizontal' ? 'flex-row items-center' : 'flex-col';
    }

    public function spacingClass(): string
    {
        return match ($this->spacing) {
            'sm' => $this->layout === 'horizontal' ? 'gap-2' : 'gap-0.5',
            'lg' => $this->layout === 'horizontal' ? 'gap-4' : 'gap-2',
            default => $this->layout === 'horizontal' ? 'gap-3' : 'gap-1',
        };
    }

    public function labelSizeClass(): string
    {
        return match ($this->labelSize) {
            'sm' => 'text-xs',
            'lg' => 'text-base',
            default => 'text-sm',
        };
    }

    public function descriptionSizeClass(): string
    {
        return match ($this->descriptionSize) {
            'sm' => 'text-xs',
            'lg' => 'text-base',
            default => 'text-sm',
        };
    }

    public function iconSizeClass(): string
    {
        return match ($this->iconSize) {
            'sm' => 'size-4',
            'lg' => 'size-6',
            'xl' => 'size-7',
            default => 'size-5',
        };
    }
}