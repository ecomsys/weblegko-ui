<div data-slot="tabs-content" role="tabpanel" data-value="{{ $value }}" x-show="tab === @js($value)" x-cloak {{ $attributes->twMerge(['flex-1 text-sm outline-none']) }}>{{ $slot }}</div>
