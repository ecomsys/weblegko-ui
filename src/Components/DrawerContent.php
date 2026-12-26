<?php

namespace Weblegko\UI\Components;

class DrawerContent extends Component
{
    public function __construct(public string $direction = 'bottom', public bool $handle = true)
    {
    }
}
