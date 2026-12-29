<div data-slot="command-list"
    x-ref="list"
    x-bind:id="listId"
    role="listbox"
    tabindex="-1"
    x-bind:aria-activedescendant="activeId || null"
    aria-label="Command results"
    {{ $attributes->twMerge(['no-scrollbar max-h-72 scroll-py-1 overflow-x-hidden overflow-y-auto outline-none']) }}>{{ $slot }}</div>
