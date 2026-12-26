<button type="button" role="menuitem" aria-haspopup="menu" data-slot="menubar-trigger"
    x-bind:aria-expanded="isOpen($el) ? 'true' : 'false'" x-bind:data-state="isOpen($el) ? 'open' : 'closed'"
    x-on:click="toggle($el)" x-on:keydown="onTriggerKeydown($el, $event)"
    {{ $attributes->twMerge(['flex items-center rounded-sm px-1.5 py-[0.125rem] text-sm font-medium outline-hidden select-none hover:bg-muted aria-expanded:bg-muted']) }}>{{ $slot }}</button>
