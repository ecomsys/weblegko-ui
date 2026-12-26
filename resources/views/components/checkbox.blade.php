<span class="relative inline-flex size-4 shrink-0 items-center justify-center" data-slot="checkbox-root"
    x-data="{{ $alpine('uiCheckbox', ['checked' => $checked, 'indeterminate' => $indeterminate]) }}" x-on:change="onChange()">
    <input type="checkbox" @if ($id) id="{{ $id }}" @endif @if ($name) name="{{ $name }}" @endif value="{{ $value }}" @checked($checked) @disabled($disabled)
        x-ref="input"
        {{ $attributes->except('class')->twMerge(['peer absolute inset-0 z-10 size-full cursor-pointer opacity-0 disabled:cursor-not-allowed']) }} />
    <span data-slot="checkbox" x-ref="box" data-state="{{ $indeterminate ? 'indeterminate' : ($checked ? 'checked' : 'unchecked') }}" class="{{ $cx('relative flex size-4 shrink-0 items-center justify-center rounded-[0.25rem] border border-input text-transparent transition-colors outline-none dark:bg-input/30 peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-indeterminate:border-primary peer-indeterminate:bg-primary peer-indeterminate:text-primary-foreground dark:peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:text-primary-foreground dark:peer-indeterminate:border-primary dark:peer-indeterminate:bg-primary dark:peer-indeterminate:text-primary-foreground peer-focus-visible:border-ring peer-focus-visible:ring-3 peer-focus-visible:ring-ring/50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:[&_[data-icon=check]]:block peer-checked:[&_[data-icon=minus]]:hidden peer-indeterminate:[&_[data-icon=check]]:hidden peer-indeterminate:[&_[data-icon=minus]]:block', (string) $attributes->get('class', '')) }}">
        <span data-slot="checkbox-indicator" class="grid place-content-center text-current transition-none [&>svg]:size-3.5">
            <x-ui::icon name="check" data-icon="check" class="hidden size-3.5" />
            <x-ui::icon name="minus" data-icon="minus" class="hidden size-3.5" />
        </span>
    </span>
</span>
