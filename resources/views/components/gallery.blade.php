@php
    $items = [];
    foreach ($images as $image) {
        $items[] = is_array($image)
            ? ['src' => (string) ($image['src'] ?? ''), 'alt' => (string) ($image['alt'] ?? ''), 'caption' => (string) ($image['caption'] ?? '')]
            : ['src' => (string) $image, 'alt' => '', 'caption' => ''];
    }
    $count = count($items);
    $initialIndex = max(0, min(max(0, $count - 1), $initial));
    $vertical = $orientation === 'vertical';
    $options = [
        'count' => $count,
        'initial' => $initialIndex,
        'orientation' => $vertical ? 'vertical' : 'horizontal',
        'loop' => $loop,
        'lightbox' => $lightbox,
    ];
@endphp

@if ($count > 0)
<div data-slot="gallery" data-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}"
    x-data="{{ $alpine('uiGallery', $options) }}"
    x-on:keydown.window="onWindowKeydown($event)"
    {{ $attributes->twMerge(['flex w-full flex-col gap-3 text-sm']) }}>
    <div class="flex min-w-0 gap-3 {{ $vertical ? 'flex-col sm:flex-row' : 'flex-col' }}">
        @if ($thumbnails)
            <div data-slot="gallery-thumbnails" role="tablist" aria-label="Gallery thumbnails"
                class="flex shrink-0 gap-2 {{ $vertical ? 'flex-row overflow-x-auto pb-1 sm:flex-col sm:overflow-visible sm:pb-0' : 'order-2 flex-row overflow-x-auto pb-1' }}">
                @foreach ($items as $i => $item)
                    <button type="button" role="tab" data-slot="gallery-thumbnail"
                        aria-label="Show image {{ $i + 1 }} of {{ $count }}"
                        aria-selected="{{ $i === $initialIndex ? 'true' : 'false' }}"
                        x-on:click="go({{ $i }})"
                        x-bind:aria-selected="current === {{ $i }} ? 'true' : 'false'"
                        class="relative shrink-0 overflow-hidden rounded-lg border-2 transition-colors focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none {{ $vertical ? 'size-14' : 'h-14 w-20' }}"
                        x-bind:class="current === {{ $i }} ? 'border-primary' : 'border-border/60 hover:border-border'">
                        <img src="{{ $item['src'] }}" alt="" class="h-full w-full object-cover" loading="lazy" draggable="false" />
                    </button>
                @endforeach
            </div>
        @endif

        <div data-slot="gallery-stage" role="region" aria-roledescription="carousel" aria-label="{{ $label }}"
            tabindex="0"
            x-ref="stage"
            x-on:keydown="onKeydown($event)"
            x-on:pointerdown="pointerDown($event)"
            x-on:pointerup="pointerUp($event)"
            x-on:pointercancel="pointerCancel()"
            class="relative min-w-0 flex-1 rounded-xl focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none"
            style="touch-action: pan-y">
            <div class="relative aspect-video w-full overflow-hidden rounded-xl border border-border bg-muted">
                @foreach ($items as $i => $item)
                    <figure data-slot="gallery-slide" data-index="{{ $i }}"
                        x-show="current === {{ $i }}"
                        @if ($i !== $initialIndex) style="display: none" @endif
                        class="absolute inset-0 m-0">
                        <img src="{{ $item['src'] }}" alt="{{ $item['alt'] }}"
                            class="h-full w-full object-cover select-none"
                            draggable="false"
                            @if ($lightbox) x-on:click="openLightbox()" style="cursor: zoom-in" @endif />
                        @if ($captions && $item['caption'] !== '')
                            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent px-4 py-3 text-sm text-white">
                                {{ $item['caption'] }}
                            </figcaption>
                        @endif
                    </figure>
                @endforeach

                @if ($count > 1)
                    <button type="button" data-slot="gallery-prev" aria-label="Previous image"
                        x-on:click="prev()"
                        class="absolute top-1/2 left-2 inline-flex size-8 -translate-y-1/2 items-center justify-center rounded-full border border-border bg-background/90 text-foreground shadow-sm transition-colors hover:bg-background focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:pointer-events-none disabled:opacity-40">
                        <x-ui::icon name="chevron-left" class="size-4" />
                    </button>
                    <button type="button" data-slot="gallery-next" aria-label="Next image"
                        x-on:click="next()"
                        class="absolute top-1/2 right-2 inline-flex size-8 -translate-y-1/2 items-center justify-center rounded-full border border-border bg-background/90 text-foreground shadow-sm transition-colors hover:bg-background focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:pointer-events-none disabled:opacity-40">
                        <x-ui::icon name="chevron-right" class="size-4" />
                    </button>
                @endif
            </div>

            @if ($count > 1)
                <div class="mt-2 flex items-center justify-between gap-3 text-xs text-muted-foreground">
                    <span data-slot="gallery-counter" x-text="(current + 1) + ' / ' + count">{{ $initialIndex + 1 }} / {{ $count }}</span>
                    @if ($lightbox)
                        <button type="button" data-slot="gallery-open-lightbox"
                            x-on:click="openLightbox()"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 font-medium text-foreground transition-colors hover:bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">
                            <x-ui::icon name="maximize-2" class="size-3.5" />
                            <span>View full size</span>
                        </button>
                    @endif
                </div>
            @endif
            <span data-slot="gallery-live" class="sr-only" role="status" aria-live="polite" x-text="announcement"></span>
        </div>
    </div>

    @if ($lightbox)
        <template x-teleport="body">
            <div data-slot="gallery-lightbox" x-ref="lightboxOverlay" x-show="lightboxOpen" x-cloak
                role="dialog" aria-modal="true" aria-label="{{ $label }}"
                x-on:click.self="closeLightbox()"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4">
                <button type="button" data-slot="gallery-lightbox-close" x-ref="lightboxClose"
                    x-on:click="closeLightbox()" aria-label="Close image viewer"
                    class="absolute top-3 right-3 inline-flex size-9 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                    <x-ui::icon name="x" class="size-5" />
                </button>

                @if ($count > 1)
                    <button type="button" data-slot="gallery-lightbox-prev" aria-label="Previous image"
                        x-on:click="prev()"
                        class="absolute left-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                        <x-ui::icon name="chevron-left" class="size-5" />
                    </button>
                    <button type="button" data-slot="gallery-lightbox-next" aria-label="Next image"
                        x-on:click="next()"
                        class="absolute right-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                        <x-ui::icon name="chevron-right" class="size-5" />
                    </button>
                @endif

                <div class="relative flex max-h-full max-w-full items-center justify-center overflow-hidden" x-on:click.self="closeLightbox()">
                    @foreach ($items as $i => $item)
                        <div data-slot="gallery-lightbox-slide" x-show="current === {{ $i }}"
                            @if ($i !== $initialIndex) style="display: none" @endif
                            class="flex max-h-full max-w-full flex-col items-center">
                            <img src="{{ $item['src'] }}" alt="{{ $item['alt'] }}"
                                x-on:click="toggleZoom()"
                                x-bind:class="zoomed ? 'scale-150 cursor-zoom-out' : 'scale-100 cursor-zoom-in'"
                                class="max-h-[80vh] max-w-[90vw] rounded-lg object-contain transition-transform duration-200 motion-reduce:transition-none"
                                draggable="false" />
                            @if ($captions && $item['caption'] !== '')
                                <p class="mt-3 max-w-2xl text-center text-sm text-white/90">{{ $item['caption'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </template>
    @endif
</div>
@endif
