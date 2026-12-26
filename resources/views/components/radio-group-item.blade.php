<span class="relative inline-flex size-4 shrink-0 items-center justify-center">
    <input type="radio" @if ($id) id="{{ $id }}" @endif value="{{ $value }}" x-model="value" x-bind:name="name" @disabled($disabled) {{ $attributes->except('class')->twMerge(['peer absolute inset-0 z-10 size-full cursor-pointer opacity-0 disabled:cursor-not-allowed']) }} />
    <span data-slot="radio-group-item" class="{{ $cx('relative flex size-4 shrink-0 items-center justify-center rounded-full border border-input text-transparent transition-colors outline-none dark:bg-input/30 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground dark:peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:text-primary-foreground peer-focus-visible:border-ring peer-focus-visible:ring-3 peer-focus-visible:ring-ring/50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50', (string) $attributes->get('class', '')) }}">
        <span data-slot="radio-group-indicator" class="size-2 rounded-full bg-current"></span>
    </span>
</span>
