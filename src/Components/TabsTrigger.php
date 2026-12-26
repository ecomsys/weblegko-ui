<?php

namespace Weblegko\UI\Components;

class TabsTrigger extends Component
{
    public function __construct(public string $value, public bool $disabled = false)
    {
    }
}
