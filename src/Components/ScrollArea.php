<?php

namespace Weblegko\UI\Components;

class ScrollArea extends Component
{
    public function __construct(
        public string $scrollbarVisibility = 'always',
        public ?string $scrollbarSize = null,
        public ?string $scrollbarIdleSize = null,
    ) {
    }
}
