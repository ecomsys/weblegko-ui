<?php

namespace Weblegko\UI\Components;

/**
 * Fullscreen image viewer with zoom, navigation, keyboard and touch support.
 */
class Lightbox extends Component
{
    public function __construct(
        public array $images = [],
        public int $initial = 0,
        public bool $captions = true,
        public bool $zoom = true,
        public bool $loop = true,
        public bool $open = false,
        public string $triggerLabel = 'Open image viewer',
        public ?string $label = 'Image viewer',
    ) {
    }
}
