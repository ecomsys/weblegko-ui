<div data-slot="tabs-content" role="tabpanel" data-value="{{ $value }}"
    x-show="tab === @js($value)" x-cloak
    x-bind:data-state="tab === @js($value) ? 'active' : 'inactive'"
    {{ $attributes->twMerge(['flex-1 text-sm outline-none']) }}>{{ $slot }}</div>
