<?php

namespace Weblegko\UI\Components;

class ResizablePanel extends Component
{
    public function __construct(
        public string|int|float|null $defaultSize = null,
        public string|int|float|null $minSize = 10,
        public string|int|float|null $maxSize = 90,
    ) {
    }
}
