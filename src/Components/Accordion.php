<?php

namespace Weblegko\UI\Components;

class Accordion extends Component
{
    public function __construct(
        public string $type = 'single',
        public bool $collapsible = true,
        public string|array|null $value = null,
    ) {
    }
}
