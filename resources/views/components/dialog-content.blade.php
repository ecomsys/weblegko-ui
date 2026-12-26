<template x-teleport="body">
    <div data-slot="dialog-portal" x-show="open" x-cloak>
        <div data-slot="dialog-overlay" x-bind:data-state="open ? 'open' : 'closed'" class="fixed inset-0 isolate z-50 bg-black/10 duration-100 supports-backdrop-filter:backdrop-blur-xs data-open:animate-in data-open:fade-in-0 data-closed:animate-out data-closed:fade-out-0" x-on:click="onBackdrop()"></div>
        <div data-slot="dialog-content" x-ref="dialogContent" tabindex="-1" role="dialog" aria-modal="true" x-bind:data-state="open ? 'open' : 'closed'" x-on:keydown.tab="trapTab($event)"
            {{ $attributes->twMerge(['fixed top-1/2 left-1/2 z-50 grid max-h-[calc(100dvh-2rem)] w-full max-w-[calc(100%-2rem)] -translate-x-1/2 -translate-y-1/2 gap-4 overflow-y-auto overscroll-contain rounded-xl bg-popover p-4 text-sm text-popover-foreground ring-1 ring-foreground/10 duration-100 outline-none sm:max-w-sm data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95']) }}>
            {{ $slot }}
            @if ($showClose)
                <button type="button" data-slot="dialog-close" x-on:click="hide()" class="absolute top-2 right-2 inline-flex size-7 items-center justify-center rounded-[min(var(--radius-md),0.75rem)] transition-colors hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">
                    <x-ui::icon name="x" class="size-4" />
                    <span class="sr-only">Close</span>
                </button>
            @endif
        </div>
    </div>
</template>
