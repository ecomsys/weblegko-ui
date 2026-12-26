<?php
    $displayValue = $value ?? trim(preg_replace('/\s+/', ' ', strip_tags((string) $slot)));
?>
<div role="menuitem" tabindex="-1" data-slot="menubar-item" data-value="{{ $displayValue }}" data-disabled="{{ $disabled ? 'true' : 'false' }}" data-inset="{{ $inset ? 'true' : 'false' }}" data-variant="{{ $variant }}"
    x-on:click="select($el)" x-on:mouseenter="$el.focus()"
    {{ $attributes->twMerge(['group/menubar-item relative flex cursor-default items-center gap-1.5 rounded-md px-1.5 py-1 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 data-[inset=true]:pl-7 data-[variant=destructive]:text-destructive data-[variant=destructive]:focus:bg-destructive/10 data-[variant=destructive]:focus:text-destructive dark:data-[variant=destructive]:focus:bg-destructive/20 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4']) }}>{{ $slot }}</div>
