@php
    $items = [];
    foreach ($images as $image) {
        $items[] = is_array($image)
            ? ['src' => (string) ($image['src'] ?? ''), 'alt' => (string) ($image['alt'] ?? ''), 'caption' => (string) ($image['caption'] ?? '')]
            : ['src' => (string) $image, 'alt' => '', 'caption' => ''];
    }
    $count = count($items);
    $initialIndex = max(0, min(max(0, $count - 1), $initial));
    $options = [
        'count' => $count,
        'initial' => $initialIndex,
        'captions' => $captions,
        'zoom' => $zoom,
        'loop' => $loop,
        'open' => $open,
    ];
@endphp

@if ($count > 0)
<div data-slot="lightbox" x-data="{{ $alpine('uiLightbox', $options) }}"
    x-on:keydown.window="onWindowKeydown($event)"
    {{ $attributes->twMerge(['inline-flex text-sm']) }}>
    <button type="button" data-slot="lightbox-trigger" x-ref="trigger" x-on:click="show()"
        class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-background px-2.5 py-1.5 text-sm font-medium text-foreground transition-colors hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @else
            <x-ui::icon name="maximize-2" class="size-4" />
            <span>{{ $triggerLabel }}</span>
        @endif
    </button>

    <template x-teleport="body">
        <div data-slot="lightbox-overlay" x-ref="overlay" x-show="open" x-cloak
            role="dialog" aria-modal="true" aria-label="{{ $label }}"
            x-on:click.self="hide()"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4">
            <button type="button" data-slot="lightbox-close" x-ref="closeButton"
                x-on:click="hide()" aria-label="Close image viewer"
                class="absolute top-3 right-3 z-10 inline-flex size-9 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                <x-ui::icon name="x" class="size-5" />
            </button>

            @if ($count > 1)
                <button type="button" data-slot="lightbox-prev" aria-label="Previous image"
                    x-on:click="prev()"
                    class="absolute left-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                    <x-ui::icon name="chevron-left" class="size-5" />
                </button>
                <button type="button" data-slot="lightbox-next" aria-label="Next image"
                    x-on:click="next()"
                    class="absolute right-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                    <x-ui::icon name="chevron-right" class="size-5" />
                </button>
            @endif

            <div class="relative flex max-h-full max-w-full items-center justify-center" x-on:click.self="hide()">
                @foreach ($items as $i => $item)
                    <div data-slot="lightbox-slide" x-show="current === {{ $i }}"
                        @if ($i !== $initialIndex) style="display: none" @endif
                        class="flex max-h-full max-w-full flex-col items-center">
                        <img src="{{ $item['src'] }}" alt="{{ $item['alt'] }}"
                            @if ($zoom) x-on:click="toggleZoom()" x-bind:class="zoomed ? 'scale-150 cursor-zoom-out' : 'scale-100 cursor-zoom-in'" @endif
                            class="max-h-[80vh] max-w-[90vw] rounded-lg object-contain transition-transform duration-200 select-none motion-reduce:transition-none"
                            draggable="false" />
                        @if ($captions && $item['caption'] !== '')
                            <p class="mt-3 max-w-2xl text-center text-sm text-white/90">{{ $item['caption'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($count > 1)
                <div data-slot="lightbox-counter" class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-white/10 px-3 py-1 text-xs text-white"
                    x-text="(current + 1) + ' / ' + count">{{ $initialIndex + 1 }} / {{ $count }}</div>
            @endif
        </div>
    </template>
</div>
@endif
