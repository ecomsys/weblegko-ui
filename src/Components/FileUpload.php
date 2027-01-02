<?php

namespace Weblegko\UI\Components;

/**
 * Классическое поле выбора файлов с кнопкой загрузки, прогрессом и статусом.
 */
class FileUpload extends Component
{
    public function __construct(
        public string $name = 'file',
        public ?string $id = null,
        public ?string $accept = null,
        public bool $multiple = false,
        public bool $disabled = false,
        public bool $invalid = false,
        public string $label = 'Choose a file',
        public ?string $description = null,
        public string $buttonLabel = 'Upload',
        public string $loadingLabel = 'Uploading…',
        public bool $showSubmit = true,
        public string $state = 'idle',
        public int|float $progress = 0,
        public ?string $statusMessage = null,
        public array $files = [],
        public ?string $action = null,
        public string $method = 'post',
    ) {
    }

    public function inputId(): string
    {
        return $this->id ?? 'file-upload-'.spl_object_id($this);
    }

    public function resolvedState(): string
    {
        $allowed = ['idle', 'uploading', 'success', 'error'];

        return in_array($this->state, $allowed, true) ? $this->state : 'idle';
    }

    public function resolvedProgress(): float
    {
        return max(0.0, min(100.0, (float) $this->progress));
    }

    public function busy(): bool
    {
        return $this->resolvedState() === 'uploading';
    }
}
