<?php

namespace Weblegko\UI\Components;

class MessageScrollerItem extends Component
{
    public function __construct(public ?string $messageId = null, public bool $scrollAnchor = false)
    {
    }
}
