<?php

namespace Weblegko\UI\Components;

class InputOtp extends Component
{
    public function __construct(
        public int $maxLength = 6,
        public ?string $value = null,
        public ?string $name = null,
        public ?string $id = null,
        public ?string $pattern = null,
        public bool $disabled = false,
        public bool $invalid = false,
        public string $label = 'One-time code',
        public string $inputMode = 'numeric',
        public string $autocomplete = 'one-time-code',
    ) {
    }
}
