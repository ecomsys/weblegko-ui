<?php

namespace Weblegko\UI\Components;

class HoverCard extends Component
{
    public function __construct(
        public bool $open = false,
        public int $openDelay = 700,
        public int $closeDelay = 300,
    ) {
    }
}
