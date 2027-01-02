<?php

namespace Weblegko\UI\Components;

/**
 * Кнопка копирования текста с состоянием «Скопировано» и событием.
 */
class CopyToClipboard extends Button
{
    public function __construct(
        public string $text = '',
        public ?string $target = null,
        public string $label = 'Copy',
        public string $copiedLabel = 'Copied',
        public string $errorLabel = 'Copy failed',
        public bool $showIcon = true,
        public bool $disabled = false,
        public int $timeout = 1800,
        string $variant = 'outline',
        string $size = 'default',
        string $type = 'button',
    ) {
        parent::__construct($variant, $size, $type);
    }

    public function resolvedTimeout(): int
    {
        return max(300, $this->timeout);
    }
}
