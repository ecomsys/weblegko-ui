<div data-slot="command"
    x-data="uiCommand"
    x-on:keydown="onKeydown($event)"
    {{ $attributes->twMerge(['flex size-full flex-col overflow-hidden rounded-xl bg-popover p-1 text-popover-foreground']) }}>
    <span class="sr-only" x-bind:id="labelId">{{ $label ?? 'Command menu' }}</span>
    {{ $slot }}
</div>
