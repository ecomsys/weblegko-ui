<button type="button" data-slot="message-scroller-button" data-direction="{{ $direction }}"
    x-on:click="scrollTo{{ ucfirst($direction) }}()"
    x-bind:data-active="{{ $direction === 'start' ? '(canScrollStart ? \'true\' : \'false\')' : '(canScrollEnd ? \'true\' : \'false\')' }}"
    {{ $attributes->twMerge([$classes()]) }}>
    {{ $slot->isEmpty() ? '' : $slot }}
    @if ($slot->isEmpty())
        <x-ui::icon name="arrow-down" />
        <span class="sr-only">{{ $direction === 'end' ? 'Scroll to end' : 'Scroll to start' }}</span>
    @endif
</button>
