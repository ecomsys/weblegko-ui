<?php

namespace Weblegko\UI\Components;

class SheetContent extends Component
{
    public function __construct(public string $side = 'right', public bool $showClose = true)
    {
    }
}
