<?php

namespace Weblegko\UI\Components;

class CommandDialog extends Component
{
    public function __construct(
        public bool $open = false,
        public string $title = 'Command Palette',
        public string $description = 'Search for a command to run...',
        public bool $showCloseButton = false,
    ) {
    }
}
