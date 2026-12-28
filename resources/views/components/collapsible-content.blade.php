<div data-slot="collapsible-content" x-show="open" x-collapse x-cloak {{ $attributes->except('class')->twMerge(['overflow-hidden']) }}>
    <div {{ $attributes->only('class') }}>{{ $slot }}</div>
</div>
