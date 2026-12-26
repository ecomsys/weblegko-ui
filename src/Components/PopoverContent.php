<?php

namespace Weblegko\UI\Components;

class PopoverContent extends Component
{
    public function __construct(public string $side = 'bottom', public string $align = 'start')
    {
    }
}
