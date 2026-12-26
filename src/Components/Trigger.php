<?php

namespace Weblegko\UI\Components;

abstract class Trigger extends Component
{
    public function __construct(public bool $disabled = false)
    {
    }
}
