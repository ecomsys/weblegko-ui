<?php $hasContent = trim(strip_tags((string) $slot)) !== ''; ?>
<div data-slot="field-separator" data-content="{{ $hasContent ? 'true' : 'false' }}" {{ $attributes->twMerge(['relative -my-2 h-5 text-sm group-data-[variant=outline]/field-group:-mb-2']) }}>
    <x-ui::separator class="absolute inset-0 top-1/2" />
    @if ($hasContent)
        <span data-slot="field-separator-content" class="relative mx-auto block w-fit bg-background px-2 text-muted-foreground">{{ $slot }}</span>
    @endif
</div>
