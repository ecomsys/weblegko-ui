<button type="button" role="menuitem" aria-haspopup="menu" tabindex="-1" data-slot="menubar-sub-trigger" data-disabled="{{ $disabled ? 'true' : 'false' }}" data-inset="{{ $inset ? 'true' : 'false' }}"
    x-bind:aria-expanded="open ? 'true' : 'false'" x-bind:data-state="open ? 'open' : 'closed'"
    x-on:click="onSubTriggerClick()" x-on:mouseenter="$el.focus()" x-on:keydown="onSubTriggerKeydown($event)"
    {{ $attributes->twMerge(['flex w-full cursor-default items-center gap-1.5 rounded-md px-1.5 py-1 text-left text-sm outline-none select-none focus:bg-accent focus:text-accent-foreground data-open:bg-accent data-open:text-accent-foreground data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 data-[inset=true]:pl-7 [&_svg]:size-4 [&_svg]:shrink-0']) }}>
    {{ $slot }}
    <x-ui::icon name="chevron-right" class="ml-auto size-4" />
</button>
