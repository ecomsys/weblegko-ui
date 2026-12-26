<?php

namespace Weblegko\UI\Components;

class ButtonGroupText extends Component
{
    public function __construct(public ?string $href = null, public ?string $as = null)
    {
    }

    public function tag(): string
    {
        return ($this->as === 'a' || $this->href !== null) ? 'a' : 'div';
    }
}
