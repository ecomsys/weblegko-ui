@php
    $direction = in_array($direction, ['top', 'right', 'bottom', 'left'], true) ? $direction : 'bottom';
    $offscreen = match ($direction) {
        'top' => '-translate-y-full',
        'left' => '-translate-x-full',
        'right' => 'translate-x-full',
        default => 'translate-y-full',
    };
@endphp
<template x-teleport="body">
    <div data-slot="drawer-portal">
        <div data-slot="drawer-overlay" x-bind:data-state="open ? 'open' : 'closed'" x-show="open" x-cloak
            x-transition:enter="transition-opacity duration-200 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/10 supports-backdrop-filter:backdrop-blur-xs" x-on:click="onBackdrop()"></div>
        <div data-slot="drawer-content" data-vaul-drawer-direction="{{ $direction }}" x-bind:data-state="open ? 'open' : 'closed'" x-ref="dialogContent" tabindex="-1" role="dialog" aria-modal="true"
            x-show="open" x-cloak x-on:keydown.tab="trapTab($event)"
            x-transition:enter="transition duration-200 ease-out"
            x-transition:enter-start="opacity-0 {{ $offscreen }}"
            x-transition:enter-end="opacity-100 translate-x-0 translate-y-0"
            x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="opacity-100 translate-x-0 translate-y-0"
            x-transition:leave-end="opacity-0 {{ $offscreen }}"
            {{ $attributes->twMerge([
                'group/drawer-content fixed z-50 flex h-auto flex-col overflow-y-auto overscroll-contain bg-popover text-sm text-popover-foreground outline-none',
                'data-[vaul-drawer-direction=bottom]:inset-x-0 data-[vaul-drawer-direction=bottom]:bottom-0 data-[vaul-drawer-direction=bottom]:mt-24 data-[vaul-drawer-direction=bottom]:max-h-[80vh] data-[vaul-drawer-direction=bottom]:rounded-t-xl data-[vaul-drawer-direction=bottom]:border-t',
                'data-[vaul-drawer-direction=top]:inset-x-0 data-[vaul-drawer-direction=top]:top-0 data-[vaul-drawer-direction=top]:mb-24 data-[vaul-drawer-direction=top]:max-h-[80vh] data-[vaul-drawer-direction=top]:rounded-b-xl data-[vaul-drawer-direction=top]:border-b',
                'data-[vaul-drawer-direction=left]:inset-y-0 data-[vaul-drawer-direction=left]:left-0 data-[vaul-drawer-direction=left]:w-3/4 data-[vaul-drawer-direction=left]:rounded-r-xl data-[vaul-drawer-direction=left]:border-r data-[vaul-drawer-direction=left]:sm:max-w-sm',
                'data-[vaul-drawer-direction=right]:inset-y-0 data-[vaul-drawer-direction=right]:right-0 data-[vaul-drawer-direction=right]:w-3/4 data-[vaul-drawer-direction=right]:rounded-l-xl data-[vaul-drawer-direction=right]:border-l data-[vaul-drawer-direction=right]:sm:max-w-sm',
            ]) }}>
            @if ($handle)
                @if ($direction === 'left' || $direction === 'right')
                    <button type="button" data-slot="drawer-handle" aria-label="Drag to close" x-on:pointerdown.prevent="startDrag($event)"
                        class="absolute top-1/2 z-10 flex h-16 w-6 -translate-y-1/2 cursor-grab touch-none items-center justify-center rounded-full select-none active:cursor-grabbing {{ $direction === 'left' ? 'right-0' : 'left-0' }}">
                        <span class="block h-10 w-1 rounded-full bg-muted-foreground/30"></span>
                    </button>
                @endif
            @endif
            @if ($handle && $direction === 'bottom')
                <div class="flex shrink-0 justify-center pt-3 pb-1">
                    <button type="button" data-slot="drawer-handle" aria-label="Drag to close" x-on:pointerdown.prevent="startDrag($event)"
                        class="flex h-5 w-24 cursor-grab touch-none items-center justify-center rounded-full select-none active:cursor-grabbing">
                        <span class="block h-1 w-16 rounded-full bg-muted-foreground/30"></span>
                    </button>
                </div>
            @endif
            {{ $slot }}
            @if ($handle && $direction === 'top')
                <div class="flex shrink-0 justify-center pt-1 pb-3">
                    <button type="button" data-slot="drawer-handle" aria-label="Drag to close" x-on:pointerdown.prevent="startDrag($event)"
                        class="flex h-5 w-24 cursor-grab touch-none items-center justify-center rounded-full select-none active:cursor-grabbing">
                        <span class="block h-1 w-16 rounded-full bg-muted-foreground/30"></span>
                    </button>
                </div>
            @endif
        </div>
    </div>
</template>
