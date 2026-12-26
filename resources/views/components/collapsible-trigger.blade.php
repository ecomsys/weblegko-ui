<button type="button" data-slot="collapsible-trigger" @disabled($disabled) x-on:click="toggle()"
    x-bind:aria-expanded="open ? 'true' : 'false'" x-bind:data-state="open ? 'open' : 'closed'"
    {{ $attributes->twMerge(['']) }}>{{ $slot }}</button>
