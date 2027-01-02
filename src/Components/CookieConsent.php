<?php

namespace Weblegko\UI\Components;

class CookieConsent extends Component
{
    public function __construct(
        public string $title = 'We use cookies',
        public string $description = 'We use cookies to improve your experience and analyze traffic.',
        public string $acceptLabel = 'Accept all',
        public string $rejectLabel = 'Reject all',
        public string $preferencesLabel = 'Preferences',
        public string $storageKey = 'weblegko-cookie-consent',
        public int $expires = 365,
        public bool $showPreferences = true,
        public string $position = 'bottom',
        public array $categories = [],
        public string $saveLabel = 'Save preferences',
        public string $acceptAllLabel = 'Accept all',
        public string $rejectAllLabel = 'Reject all',
        public string $preferencesTitle = 'Cookie preferences',
        public string $preferencesDescription = 'Choose which cookies you allow.',
    ) {
    }

    public function positionClass(): string
    {
        return match ($this->position) {
            'top' => 'top-4',
            'center' => 'top-1/2 -translate-y-1/2',
            default => 'bottom-4',
        };
    }

    /**
     * @return array<int, array{key: string, label: string, description: string, required: bool, default: bool}>
     */
    public function normalizedCategories(): array
    {
        $result = [];

        foreach (array_values($this->categories) as $index => $category) {
            if (! is_array($category)) {
                continue;
            }

            $result[] = [
                'key' => (string) ($category['key'] ?? 'category-'.($index + 1)),
                'label' => (string) ($category['label'] ?? $category['name'] ?? ''),
                'description' => (string) ($category['description'] ?? ''),
                'required' => (bool) ($category['required'] ?? false),
                'default' => (bool) ($category['default'] ?? false),
            ];
        }

        return $result;
    }
}
