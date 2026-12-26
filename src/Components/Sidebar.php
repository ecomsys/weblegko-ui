<?php

namespace Weblegko\UI\Components;

class Sidebar extends Component
{
    public function __construct(
        public string $side = 'left',
        public string $variant = 'sidebar',
        public string $collapsible = 'offcanvas',
    ) {
    }
}
