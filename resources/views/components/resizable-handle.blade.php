<div role="separator" data-slot="resizable-handle" tabindex="0" aria-valuenow="50"
    x-bind:aria-orientation="orientation === 'vertical' ? 'horizontal' : 'vertical'"
    x-on:pointerdown.prevent="startDrag($event)" x-on:keydown="onHandleKeydown($event)"
    {{ $attributes->twMerge(['relative flex shrink-0 touch-none items-center justify-center bg-border outline-none']) }}>
    @if ($withHandle)
        <div class="z-10 flex h-6 w-1 shrink-0 rounded-lg bg-border"></div>
    @endif
</div>
