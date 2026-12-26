@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="button-group-text" {{ $attributes->twMerge(['flex items-center gap-2 rounded-lg border bg-muted px-2.5 text-sm font-medium [&_svg]:pointer-events-none [&_svg:not([class*=\'size-\'])]:size-4']) }}>{{ $slot }}</a>
@else
    <div data-slot="button-group-text" {{ $attributes->twMerge(['flex items-center gap-2 rounded-lg border bg-muted px-2.5 text-sm font-medium [&_svg]:pointer-events-none [&_svg:not([class*=\'size-\'])]:size-4']) }}>{{ $slot }}</div>
@endif
