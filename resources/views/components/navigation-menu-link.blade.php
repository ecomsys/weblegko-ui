<a href="{{ $href ?? '#' }}" data-slot="navigation-menu-link" @if ($active) data-active="true" @endif x-on:click="close()"
    {{ $attributes->twMerge(['flex items-center gap-2 rounded-md p-2 text-sm transition-all outline-none hover:bg-muted focus:bg-muted focus-visible:ring-3 focus-visible:ring-ring/50 data-active:bg-muted/50 [&_svg:not([class*=\'size-\'])]:size-4']) }}>{{ $slot }}</a>
