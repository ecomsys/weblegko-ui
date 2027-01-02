<?php

namespace Weblegko\UI\Components;

/**
 * Поле рукописной подписи на canvas с очисткой, отменой и скрытым полем.
 */
class SignaturePad extends Component
{
    public function __construct(
        public string $name = 'signature',
        public ?string $id = null,
        public string $label = 'Signature',
        public ?string $description = null,
        public string $placeholder = 'Sign here',
        public int $height = 200,
        public string $clearLabel = 'Clear',
        public string $undoLabel = 'Undo',
        public bool $showActions = true,
        public bool $disabled = false,
        public bool $invalid = false,
        public ?string $penColor = null,
        public ?string $backgroundColor = null,
    ) {
    }

    public function inputId(): string
    {
        return $this->id ?? 'signature-pad-'.spl_object_id($this);
    }

    public function resolvedHeight(): int
    {
        return max(80, min(600, $this->height));
    }
}
