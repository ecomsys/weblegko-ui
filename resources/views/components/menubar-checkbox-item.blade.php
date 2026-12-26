<?php
    $displayValue = $value ?? trim(preg_replace('/\s+/', ' ', strip_tags((string) $slot)));
?>
<div role="menuitemcheckbox" tabindex="-1" data-slot="menubar-checkbox-item" data-value="{{ $displayValue }}" data-disabled="{{ $disabled ? 'true' : 'false' }}" data-inset="{{ $inset ? 'true' : 'false' }}"
    x-data="{ checked: {{ $checked ? 'true' : 'false' }} }"
    x-bind:aria-checked="checked ? 'true' : 'false'"
    x-on:click="checked = ! checked; select($el, { checked: checked })" x-on:mouseenter="$el.focus()"
    {{ $attributes->twMerge(['relative flex cursor-default items-center gap-1.5 rounded-md py-1 pr-1.5 pl-7 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 data-[inset=true]:pl-7 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=\'size-\'])]:size-4']) }}>
    <span class="pointer-events-none absolute left-1.5 flex size-4 items-center justify-center" x-show="checked">
        <x-ui::icon name="check" class="size-4" />
    </span>
    {{ $slot }}
</div>
