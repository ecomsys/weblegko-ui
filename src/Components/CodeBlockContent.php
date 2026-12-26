<?php

namespace Weblegko\UI\Components;

class CodeBlockContent extends Component
{
    public function __construct(
        public ?string $code = null,
        public bool $wrap = false,
        public bool $lineNumbers = false,
        public int $startLine = 1,
    ) {
    }

    public function lines(): array
    {
        if ($this->code === null) {
            return [];
        }

        return preg_split('/\r\n|\r|\n/', rtrim($this->code, "\n")) ?: [];
    }
}
