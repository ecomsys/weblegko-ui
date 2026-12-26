<?php
    $displayLabel = trim(preg_replace('/\s+/', ' ', strip_tags((string) $slot)));
?>
<div role="option" data-slot="combobox-item" data-value="{{ $value }}" data-label="{{ $displayLabel }}" data-disabled="{{ $disabled ? 'true' : 'false' }}" data-active="false"
    x-show="matches($el)" x-bind:aria-selected="value === $el.dataset.value ? 'true' : 'false'"
    x-on:mousemove="onMouseMove($el)" x-on:click="choose($el)"
    {{ $attributes->twMerge(['relative flex w-full cursor-default items-center gap-2 rounded-md py-1 pr-8 pl-1.5 text-sm outline-hidden select-none data-[active=true]:bg-accent data-[active=true]:text-accent-foreground data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50']) }}>
    {{ $slot }}
    <x-ui::icon name="check" class="pointer-events-none absolute right-2 size-4" x-show="value === $el.closest('[data-slot=combobox-item]').dataset.value" />
</div>
