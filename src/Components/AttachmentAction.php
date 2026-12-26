<?php

namespace Weblegko\UI\Components;

class AttachmentAction extends Button
{
    public function __construct(
        public string $variant = 'ghost',
        public string $size = 'icon-xs',
        public string $type = 'button',
        public ?string $href = null,
        public ?string $as = null,
    ) {
    }
}
