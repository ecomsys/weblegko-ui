<div data-slot="accordion-item" data-value="{{ $value }}" x-data="{ itemValue: {{ json_encode((string) $value) }} }" {{ $attributes->twMerge(['not-last:border-b']) }}>{{ $slot }}</div>
