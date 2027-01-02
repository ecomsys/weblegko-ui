<?php

namespace Weblegko\UI\Components;

/**
 * Зона загрузки файлов перетаскиванием с проверкой ограничений.
 */
class Dropzone extends Component
{
    public function __construct(
        public string $name = 'files[]',
        public ?string $id = null,
        public string $accept = '',
        public bool $multiple = true,
        public ?int $maxFiles = null,
        public ?int $maxSize = null,
        public bool $disabled = false,
        public bool $invalid = false,
        public string $label = 'Drag and drop files here, or click to browse',
        public ?string $description = null,
        public string $buttonLabel = 'Browse files',
        public bool $showList = true,
        public bool $images = false,
        public string $emptyLabel = 'No files selected.',
        public string $removeLabel = 'Remove file',
        public string $tooManyLabel = 'Too many files selected.',
        public string $tooLargeLabel = 'The file is too large.',
        public string $wrongTypeLabel = 'This file type is not allowed.',
    ) {
    }

    public function inputId(): string
    {
        return $this->id ?? 'dropzone-'.spl_object_id($this);
    }

    public function resolvedMaxFiles(): ?int
    {
        return $this->maxFiles !== null && $this->maxFiles > 0 ? $this->maxFiles : null;
    }

    public function resolvedMaxSize(): ?int
    {
        return $this->maxSize !== null && $this->maxSize > 0 ? $this->maxSize : null;
    }

    public function maxSizeLabel(): ?string
    {
        $bytes = $this->resolvedMaxSize();
        if ($bytes === null) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = (int) min(count($units) - 1, floor(log($bytes, 1024)));
        $value = $bytes / (1024 ** $power);

        return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.').' '.$units[$power];
    }
}
