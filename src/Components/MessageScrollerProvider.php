<?php

namespace Weblegko\UI\Components;

class MessageScrollerProvider extends Component
{
    public function __construct(public bool $autoScroll = true, public string $defaultScrollPosition = 'end')
    {
    }
}
