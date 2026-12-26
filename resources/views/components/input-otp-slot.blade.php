<div data-slot="input-otp-slot" data-index="{{ $index }}"
    x-bind:data-active="focused && activeIndex === {{ $index }} ? 'true' : 'false'"
    {{ $attributes->twMerge(['relative flex items-center justify-center border-y border-r border-input transition-all outline-none first:rounded-l-lg first:border-l last:rounded-r-lg data-[active=true]:z-10 data-[active=true]:border-ring data-[active=true]:ring-3 data-[active=true]:ring-ring/50 group-data-[invalid=true]/input-otp:border-destructive group-data-[invalid=true]/input-otp:data-[active=true]:ring-destructive/20 dark:bg-input/30', 'size-9', 'text-sm']) }}>
    <span x-text="value.charAt({{ $index }})"></span>
    <span x-show="focused && caretIndex === {{ $index }}" class="ui-caret pointer-events-none absolute inset-0 flex items-center justify-center">
        <span class="block h-4 w-px bg-foreground"></span>
    </span>
</div>
