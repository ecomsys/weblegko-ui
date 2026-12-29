<?php
    $content = trim(strip_tags((string) $slot)) === '' ? $label : (string) $slot;
?>
<div data-slot="command-loading" role="status" aria-live="polite"
    {{ $attributes->twMerge(['flex items-center justify-center gap-2 py-6 text-sm text-muted-foreground']) }}>
    <x-ui::spinner class="size-4" />
    <span>{{ $content }}</span>
</div>
