<?php

namespace Weblegko\UI\Components;

/**
 * Universal image gallery: main image, thumbnails, captions and optional lightbox.
 */
class Gallery extends Component
{
    public function __construct(
        public array $images = [],
        public string $orientation = 'horizontal',
        public int $initial = 0,
        public bool $loop = true,
        public bool $captions = true,
        public bool $thumbnails = true,
        public bool $lightbox = false,
        public ?string $label = 'Image gallery',
    ) {
    }
}
