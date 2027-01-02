<?php

namespace Weblegko\UI\Components;

/**
 * Video player built on the native video element with optional tracks and events.
 */
class VideoPlayer extends Component
{
    public function __construct(
        public string $src = '',
        public ?string $poster = null,
        public string $type = 'video/mp4',
        public bool $autoplay = false,
        public bool $muted = false,
        public bool $loop = false,
        public bool $controls = true,
        public bool $playsinline = true,
        public string $preload = 'metadata',
        public ?string $title = null,
        public ?string $caption = null,
        public array $tracks = [],
        public string $aspect = 'video',
        public ?string $label = null,
    ) {
    }

    public function resolvedAspect(): string
    {
        return in_array($this->aspect, ['video', 'square', 'wide', 'auto'], true) ? $this->aspect : 'video';
    }

    public function ariaLabel(): ?string
    {
        return $this->label ?? $this->title;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function normalizedTracks(): array
    {
        $tracks = [];
        foreach ($this->tracks as $track) {
            if (! is_array($track) || empty($track['src'])) {
                continue;
            }
            $tracks[] = [
                'src' => (string) $track['src'],
                'kind' => (string) ($track['kind'] ?? 'subtitles'),
                'srclang' => (string) ($track['srclang'] ?? 'en'),
                'label' => (string) ($track['label'] ?? ''),
                'default' => ! empty($track['default']),
            ];
        }

        return $tracks;
    }
}
