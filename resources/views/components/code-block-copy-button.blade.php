<button type="button" data-slot="code-block-copy-button" x-data="{{ $alpine('uiCopyButton', ['value' => $value]) }}" x-on:click="copy()"
    x-bind:data-copied="copied ? 'true' : null" x-bind:aria-label="copied ? 'Copied' : 'Copy'"
    {{ $attributes->twMerge(['inline-flex size-6 shrink-0 items-center justify-center rounded-[min(var(--radius-md),0.625rem)] text-sm font-medium transition-all outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50']) }}>
    <x-ui::icon name="copy" class="size-3.5" x-show="! copied" />
    <x-ui::icon name="check" class="size-3.5" x-show="copied" x-cloak />
    <span class="sr-only" aria-live="polite" x-text="copied ? 'Copied' : ''"></span>
</button>
