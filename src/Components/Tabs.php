<?php

namespace Weblegko\UI\Components;

class Tabs extends Component
{
    public function __construct(public ?string $value = null, public string $orientation = 'horizontal')
    {
    }
}
