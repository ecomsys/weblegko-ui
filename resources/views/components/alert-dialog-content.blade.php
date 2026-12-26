<template x-teleport="body">
    <div data-slot="alert-dialog-portal" x-show="open" x-cloak>
        <div data-slot="alert-dialog-overlay" x-bind:data-state="open ? 'open' : 'closed'" class="fixed inset-0 z-50 bg-black/10 duration-100 supports-backdrop-filter:backdrop-blur-xs data-open:animate-in data-open:fade-in-0 data-closed:animate-out data-closed:fade-out-0"></div>
        <div data-slot="alert-dialog-content" data-size="{{ $size }}" x-bind:data-state="open ? 'open' : 'closed'" x-ref="dialogContent" tabindex="-1" role="alertdialog" aria-modal="true" x-on:keydown.tab="trapTab($event)"
            {{ $attributes->twMerge(['group/alert-dialog-content fixed top-1/2 left-1/2 z-50 grid max-h-[calc(100dvh-2rem)] w-full -translate-x-1/2 -translate-y-1/2 gap-4 overflow-y-auto overscroll-contain rounded-xl bg-popover p-4 text-popover-foreground ring-1 ring-foreground/10 duration-100 outline-none data-[size=default]:max-w-xs data-[size=sm]:max-w-xs data-[size=default]:sm:max-w-sm data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95']) }}>
            {{ $slot }}
        </div>
    </div>
</template>
