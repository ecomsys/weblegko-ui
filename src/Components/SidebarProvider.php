<?php

namespace Weblegko\UI\Components;

class SidebarProvider extends Component
{
    public function __construct(
        public ?bool $open = null,
        public string $shortcut = 'b',
        public bool $persist = true,
    ) {
    }
}
