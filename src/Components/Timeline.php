<?php

namespace Weblegko\UI\Components;

class Timeline extends Component
{
    public function __construct(
        public array $items = [],
        public string $orientation = 'vertical',
        public string $size = 'default',
    ) {
    }

    public function isHorizontal(): bool
    {
        return $this->orientation === 'horizontal';
    }

    public function markerSize(): string
    {
        return match ($this->size) {
            'sm' => 'size-5',
            'lg' => 'size-8',
            default => 'size-6',
        };
    }

    public function markerIconSize(): string
    {
        return match ($this->size) {
            'sm' => 'size-3',
            'lg' => 'size-5',
            default => 'size-4',
        };
    }

    public function lineInset(): string
    {
        return match ($this->size) {
            'sm' => 'top-2.5 bottom-2.5',
            'lg' => 'top-4 bottom-4',
            default => 'top-3 bottom-3',
        };
    }

    public function linePosition(): string
    {
        return match ($this->size) {
            'sm' => 'left-2.5',
            'lg' => 'left-4',
            default => 'left-3',
        };
    }

    public function horizontalLineTop(): string
    {
        return match ($this->size) {
            'sm' => 'top-2.5',
            'lg' => 'top-4',
            default => 'top-3',
        };
    }

    public function horizontalLineInset(): string
    {
        return match ($this->size) {
            'sm' => 'left-2.5 right-2.5',
            'lg' => 'left-4 right-4',
            default => 'left-3 right-3',
        };
    }

    public function contentPadding(): string
    {
        return match ($this->size) {
            'sm' => 'pl-7',
            'lg' => 'pl-10',
            default => 'pl-8',
        };
    }
}
