<button type="button" data-slot="carousel-next" x-on:click="next()" x-bind:disabled="!canNext" {{ $attributes->twMerge([$classes()]) }}>
    <x-ui::icon name="chevron-right" />
    <span class="sr-only">Next slide</span>
</button>
