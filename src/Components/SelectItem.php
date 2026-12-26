<?php

namespace Weblegko\UI\Components;

class SelectItem extends Component
{
    public function __construct(public string $value, public bool $disabled = false)
    {
    }
}
