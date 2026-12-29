<?php $isEmpty = trim(strip_tags((string) $slot)) === ''; ?>
<div data-slot="command-empty"
    role="status"
    aria-live="polite"
    x-show="! hasVisible()"
    {{ $attributes->twMerge(['py-6 text-center text-sm']) }}>{{ $isEmpty ? 'No results found.' : $slot }}</div>
