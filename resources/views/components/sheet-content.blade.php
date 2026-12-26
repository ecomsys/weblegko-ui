<template x-teleport="body">
    <div data-slot="sheet-portal" x-show="open" x-cloak>
        <div data-slot="sheet-overlay" x-bind:data-state="open ? 'open' : 'closed'" class="fixed inset-0 z-50 bg-black/10 duration-100 supports-backdrop-filter:backdrop-blur-xs data-open:animate-in data-open:fade-in-0 data-closed:animate-out data-closed:fade-out-0" x-on:click="onBackdrop()"></div>
        <div data-slot="sheet-content" data-side="{{ $side }}" x-bind:data-state="open ? 'open' : 'closed'" x-ref="dialogContent" tabindex="-1" role="dialog" aria-modal="true" x-on:keydown.tab="trapTab($event)"
            {{ $attributes->twMerge([
                'fixed z-50 flex flex-col gap-4 overflow-y-auto overscroll-contain bg-popover bg-clip-padding text-sm text-popover-foreground shadow-lg transition duration-200 ease-in-out outline-none',
                'data-[side=bottom]:inset-x-0 data-[side=bottom]:bottom-0 data-[side=bottom]:h-auto data-[side=bottom]:border-t',
                'data-[side=left]:inset-y-0 data-[side=left]:left-0 data-[side=left]:h-full data-[side=left]:w-3/4 data-[side=left]:border-r data-[side=left]:sm:max-w-sm',
                'data-[side=right]:inset-y-0 data-[side=right]:right-0 data-[side=right]:h-full data-[side=right]:w-3/4 data-[side=right]:border-l data-[side=right]:sm:max-w-sm',
                'data-[side=top]:inset-x-0 data-[side=top]:top-0 data-[side=top]:h-auto data-[side=top]:border-b',
                'data-open:animate-in data-open:fade-in-0 data-[side=bottom]:data-open:slide-in-from-bottom-10 data-[side=left]:data-open:slide-in-from-left-10 data-[side=right]:data-open:slide-in-from-right-10 data-[side=top]:data-open:slide-in-from-top-10',
            ]) }}>
            {{ $slot }}
            @if ($showClose)
                <button type="button" data-slot="sheet-close" x-on:click="hide()" class="absolute top-3 right-3 inline-flex size-7 items-center justify-center rounded-[min(var(--radius-md),0.75rem)] transition-colors hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">
                    <x-ui::icon name="x" class="size-4" />
                    <span class="sr-only">Close</span>
                </button>
            @endif
        </div>
    </div>
</template>
