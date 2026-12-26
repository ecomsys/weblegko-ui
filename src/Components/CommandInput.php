<?php

namespace Weblegko\UI\Components;

class CommandInput extends Component
{
    public function __construct(
        public string $placeholder = 'Type a command or search...',
        public bool $disabled = false,
    ) {
    }
}
