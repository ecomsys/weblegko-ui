<?php
    $displayValue = $value ?? trim(preg_replace('/\s+/', ' ', strip_tags((string) $slot)));
?>
<div role="option" data-slot="command-item" data-value="{{ $displayValue }}" data-disabled="{{ $disabled ? 'true' : 'false' }}" data-checked="false" data-selected="false" aria-selected="false"
    x-show="matches($el)" x-on:mousemove="onMouseMove($el)" x-on:click="select($el)"
    {{ $attributes->twMerge(['group/command-item relative flex cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-sm outline-hidden select-none data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 data-selected:bg-muted data-selected:text-foreground [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4']) }}>
    {{ $slot }}
    <x-ui::icon name="check" class="ml-auto size-4 opacity-0 group-data-[checked=true]/command-item:opacity-100" />
</div>
