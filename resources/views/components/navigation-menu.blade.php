<nav data-slot="navigation-menu" x-data="uiNavigationMenu" x-on:click.outside="if (! isInside($event.target)) close()"
    x-on:pointerenter="if ($event.pointerType === 'mouse') cancelClose()"
    x-on:pointerleave="if ($event.pointerType === 'mouse') scheduleClose()"
    x-on:focusout="onFocusOut($event)"
    x-on:keydown.escape.window="onEscape($event)"
    {{ $attributes->twMerge(['group/navigation-menu relative flex max-w-max flex-1 items-center justify-center']) }}>{{ $slot }}</nav>
