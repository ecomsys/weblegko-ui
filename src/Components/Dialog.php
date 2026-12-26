<?php

namespace Weblegko\UI\Components;

class Dialog extends Component
{
    public function __construct(public bool $open = false, public bool $closeOnBackdrop = true)
    {
    }
}
