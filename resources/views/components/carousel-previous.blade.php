<button type="button" data-slot="carousel-previous" x-on:click="prev()" x-bind:disabled="!canPrev" {{ $attributes->twMerge([$classes()]) }}>
    <x-ui::icon name="chevron-left" />
    <span class="sr-only">Previous slide</span>
</button>
