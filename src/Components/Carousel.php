<?php

namespace Weblegko\UI\Components;

class Carousel extends Component
{
    public function __construct(
        public string $orientation = 'horizontal',
        public int $gap = 4,
    ) {
    }
}
