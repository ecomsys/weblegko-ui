<?php

namespace Weblegko\UI\Components;

class NavigationMenuLink extends Component
{
    public function __construct(public ?string $href = null, public bool $active = false)
    {
    }
}
