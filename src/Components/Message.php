<?php

namespace Weblegko\UI\Components;

class Message extends Component
{
    public function __construct(public string $align = 'start', public string $variant = 'default')
    {
    }
}
