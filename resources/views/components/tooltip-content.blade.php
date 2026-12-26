<div data-slot="tooltip-content" role="tooltip" data-side="{{ $side }}" data-align="{{ $align }}" data-offset="{{ $offset }}" x-ref="menu" x-bind:data-state="open ? 'open' : 'closed'" x-show="open" x-cloak {{ $attributes->twMerge([$positionClasses()]) }}>
  {{ $slot }}
  @if($arrow)
        <span data-slot="tooltip-arrow" aria-hidden="true"></span>
    @endif
</div>