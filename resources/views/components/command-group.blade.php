<div data-slot="command-group" role="group"
    @if ($heading) x-bind:aria-labelledby="$id('command-group-heading')" @endif
    x-show="groupVisible($el)"
    {{ $attributes->twMerge(['overflow-hidden p-1 text-foreground']) }}>
    @if ($heading)
        <div data-slot="command-group-heading" x-bind:id="$id('command-group-heading')" class="px-2 py-1.5 text-xs font-medium text-muted-foreground">{{ $heading }}</div>
    @endif
    {{ $slot }}
</div>
