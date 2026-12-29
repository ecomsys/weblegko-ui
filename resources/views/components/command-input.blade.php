<?php
    $name = $name ?? null;
?>
<div data-slot="command-input-wrapper" class="flex h-9 items-center gap-2 border-b border-border px-2">
    <x-ui::icon name="search" class="size-4 shrink-0 opacity-50" />
    <input data-slot="command-input" type="text"
        @if ($name) name="{{ $name }}" @endif
        placeholder="{{ $placeholder }}" @disabled($disabled)
        role="combobox"
        aria-autocomplete="list"
        aria-expanded="true"
        x-bind:aria-controls="listId"
        x-bind:aria-activedescendant="activeId || null"
        x-bind:aria-labelledby="labelId"
        x-model="query" x-on:input="onInput()"
        {{ $attributes->twMerge(['flex h-8 w-full bg-transparent text-sm outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50']) }} />
</div>
