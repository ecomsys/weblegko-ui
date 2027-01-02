<?php

namespace Weblegko\UI\Components;

/**
 * Interactive image cropper with movable and resizable crop area.
 */
class ImageCropper extends Component
{
    public function __construct(
        public string $src = '',
        public string $alt = 'Image to crop',
        public string $aspect = 'free',
        public array $initial = [],
        public bool $showGrid = true,
        public bool $disabled = false,
        public string $label = 'Crop area',
        public int|float $minSize = 10,
    ) {
    }

    public function aspectRatio(): ?float
    {
        $aspect = strtolower(trim($this->aspect));
        if ($aspect === '' || $aspect === 'free') {
            return null;
        }

        if (is_numeric($aspect)) {
            return (float) $aspect > 0 ? (float) $aspect : null;
        }

        $separator = str_contains($aspect, '/') ? '/' : (str_contains($aspect, ':') ? ':' : null);
        if ($separator !== null) {
            [$width, $height] = array_map('floatval', explode($separator, $aspect, 2));
            if ($width > 0 && $height > 0) {
                return $width / $height;
            }
        }

        return null;
    }

    public function resolvedMinSize(): float
    {
        return max(2.0, min(90.0, (float) $this->minSize));
    }

    /**
     * @return array{x: float, y: float, width: float, height: float}
     */
    public function initialCrop(): array
    {
        $min = $this->resolvedMinSize();
        $defaults = ['x' => 10.0, 'y' => 10.0, 'width' => 80.0, 'height' => 80.0];
        $crop = [];

        foreach ($defaults as $key => $default) {
            $value = $this->initial[$key] ?? $default;
            $crop[$key] = is_numeric($value) ? (float) $value : $default;
        }

        $width = max($min, min(100.0, $crop['width']));
        $height = max($min, min(100.0, $crop['height']));
        $x = max(0.0, min(100.0 - $width, $crop['x']));
        $y = max(0.0, min(100.0 - $height, $crop['y']));

        return [
            'x' => round($x, 2),
            'y' => round($y, 2),
            'width' => round($width, 2),
            'height' => round($height, 2),
        ];
    }

    public function helpId(): string
    {
        return 'image-cropper-'.spl_object_id($this).'-help';
    }
}
