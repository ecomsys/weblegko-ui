<button type="button" data-slot="navigation-menu-trigger" aria-haspopup="menu"
    x-bind:aria-expanded="isOpen($el) ? 'true' : 'false'" x-bind:data-state="isOpen($el) ? 'open' : 'closed'"
    x-on:click="toggle($el)" x-on:pointerenter="if ($event.pointerType === 'mouse') openByHover($el)" x-on:keydown="onTriggerKeydown($el, $event)"
    {{ $attributes->twMerge(['group/navigation-menu-trigger inline-flex h-9 w-max items-center justify-center rounded-lg px-2.5 py-1.5 text-sm font-medium transition-all outline-none hover:bg-muted focus:bg-muted focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 data-open:bg-muted/50']) }}>
    {{ $slot }}
    <x-ui::icon name="chevron-down" class="relative top-px ml-1 size-3 transition duration-300 group-data-[state=open]/navigation-menu-trigger:rotate-180" />
</button>
