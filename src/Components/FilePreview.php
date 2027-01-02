<?php

namespace Weblegko\UI\Components;

/**
 * Preview list or grid of uploaded files with type icons and removal.
 */
class FilePreview extends Component
{
    public function __construct(
        public array $files = [],
        public bool $removable = true,
        public string $layout = 'list',
        public bool $showSize = true,
        public bool $showType = true,
        public ?string $title = null,
        public string $emptyLabel = 'No files.',
        public string $removeLabel = 'Remove',
        public bool $disabled = false,
    ) {
    }

    public function resolvedLayout(): string
    {
        return $this->layout === 'grid' ? 'grid' : 'list';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function normalizedFiles(): array
    {
        $items = [];

        foreach (array_values($this->files) as $index => $file) {
            if (is_string($file)) {
                $file = ['name' => basename($file), 'url' => $file];
            }
            if (! is_array($file)) {
                continue;
            }

            $name = (string) ($file['name'] ?? 'File '.($index + 1));
            $type = (string) ($file['type'] ?? $file['mime'] ?? '');
            $size = isset($file['size']) && is_numeric($file['size']) ? max(0, (int) $file['size']) : null;

            $items[] = [
                'name' => $name,
                'type' => $type,
                'size' => $size,
                'sizeLabel' => $size !== null ? $this->formatSize($size) : null,
                'url' => isset($file['url']) && $file['url'] !== '' ? (string) $file['url'] : null,
                'thumbnail' => isset($file['thumbnail']) && $file['thumbnail'] !== '' ? (string) $file['thumbnail'] : null,
                'icon' => $this->iconName($name, $type),
                'typeLabel' => $this->typeLabel($name, $type),
            ];
        }

        return $items;
    }

    public function formatSize(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = (int) min(count($units) - 1, floor(log($bytes, 1024)));
        $value = $bytes / (1024 ** $power);
        $formatted = $power === 0 ? (string) $bytes : rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.');

        return $formatted.' '.$units[$power];
    }

    public function iconName(string $name, string $type): string
    {
        $type = strtolower(trim($type));
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (str_starts_with($type, 'image/') || in_array($extension, ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'avif', 'bmp'], true)) {
            return 'file-image';
        }
        if ($type === 'application/pdf' || $extension === 'pdf') {
            return 'file-text';
        }
        if (str_starts_with($type, 'video/') || in_array($extension, ['mp4', 'webm', 'mov', 'avi', 'mkv'], true)) {
            return 'file-video';
        }
        if (str_starts_with($type, 'audio/') || in_array($extension, ['mp3', 'wav', 'ogg', 'flac', 'm4a', 'aac'], true)) {
            return 'file-audio';
        }
        if (in_array($extension, ['zip', 'rar', '7z', 'tar', 'gz', 'bz2'], true) || str_contains($type, 'zip') || str_contains($type, 'compressed') || str_contains($type, 'archive')) {
            return 'file-archive';
        }
        if (in_array($extension, ['xls', 'xlsx', 'csv', 'ods'], true) || str_contains($type, 'spreadsheet') || str_contains($type, 'excel')) {
            return 'file-spreadsheet';
        }
        if (in_array($extension, ['doc', 'docx', 'txt', 'md', 'rtf', 'odt', 'ppt', 'pptx'], true) || str_starts_with($type, 'text/') || str_contains($type, 'word')) {
            return 'file-text';
        }

        return 'file';
    }

    public function typeLabel(string $name, string $type): string
    {
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($extension !== '') {
            return strtoupper($extension === 'jpeg' ? 'jpg' : $extension);
        }

        $type = strtolower(trim($type));
        if ($type !== '') {
            $subtype = str_contains($type, '/') ? explode('/', $type, 2)[1] : $type;
            $subtype = str_replace(['vnd.openxmlformats-officedocument.', 'vnd.ms-', 'x-', '+xml'], '', $subtype);
            $subtype = trim($subtype, '.');

            return $subtype !== '' ? strtoupper($subtype) : 'FILE';
        }

        return 'FILE';
    }

    public function isImage(array $file): bool
    {
        return ($file['icon'] ?? '') === 'file-image';
    }
}
