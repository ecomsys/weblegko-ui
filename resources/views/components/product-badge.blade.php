@php
    $meta = $meta();
@endphp
<span data-slot="product-badge" data-status="{{ $status }}" data-variant="{{ $meta['variant'] }}"
    {{ $attributes->twMerge([$classes()]) }}>
    @if ($meta['icon'])
        <x-ui::icon name="{{ $meta['icon'] }}" class="size-3" aria-hidden="true" />
    @endif
    <span>{{ $meta['label'] }}</span>
</span>
