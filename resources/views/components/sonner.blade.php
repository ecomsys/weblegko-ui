<div data-slot="sonner" data-position="{{ $position }}"
    x-data="{{ $alpine('uiToaster', ['position' => $position, 'duration' => $duration, 'id' => $attributes->get('id')]) }}"
    {{ $attributes->twMerge(['pointer-events-none fixed z-[100] flex w-full max-w-sm flex-col gap-2 p-4', $positionClasses()]) }}>
    <template x-for="item in toasts" :key="item.id">
        <div data-slot="sonner-toast" x-bind:data-type="item.type" role="status" aria-live="polite"
            x-bind:data-state="'open'"
            class="pointer-events-auto flex w-full animate-in items-start gap-3 rounded-lg border border-border bg-popover p-3 text-sm text-popover-foreground shadow-lg duration-200 fade-in-0 slide-in-from-bottom-2">
            <span data-slot="sonner-icon" class="mt-0.5 shrink-0">
                <x-ui::icon name="check" class="size-4 text-green-600 dark:text-green-400" x-show="item.type === 'success'" />
                <x-ui::icon name="circle-x" class="size-4 text-destructive" x-show="item.type === 'error'" />
                <x-ui::icon name="triangle-alert" class="size-4 text-yellow-500 dark:text-yellow-400" x-show="item.type === 'warning'" />
                <x-ui::icon name="info" class="size-4 text-blue-600 dark:text-blue-400" x-show="item.type === 'info'" />
                <x-ui::spinner class="size-4" x-show="item.type === 'loading'" />
            </span>
            <div class="min-w-0 flex-1">
                <div data-slot="sonner-title" class="font-medium" x-text="item.message"></div>
                <div data-slot="sonner-description" class="mt-0.5 text-muted-foreground" x-show="item.description" x-text="item.description"></div>
                <button type="button" data-slot="sonner-action" x-show="item.action" x-on:click="if (item.action && item.action.onClick) item.action.onClick(); dismiss(item.id)"
                    class="mt-2 inline-flex h-7 items-center justify-center rounded-md border border-border bg-background px-2.5 text-xs font-medium hover:bg-muted"
                    x-text="item.action ? item.action.label : ''"></button>
            </div>
            <button type="button" data-slot="sonner-close" aria-label="Close toast" x-on:click="dismiss(item.id)"
                class="inline-flex size-6 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground">
                <x-ui::icon name="x" class="size-3.5" />
            </button>
        </div>
    </template>
</div>