@php
    $hasImages = count($images) > 0;
    $hasPrice = $price !== null;
    $hasRating = $rating !== null || $reviewCount !== null;
    $showStockValue = $showStock && $stock !== '';
@endphp
<article data-slot="product-card" @if ($productId !== null) data-product-id="{{ $productId }}" @endif
    {{ $attributes->twMerge(['group/product-card flex h-full flex-col overflow-hidden rounded-xl border border-border bg-card text-card-foreground']) }}>
    <div class="relative" data-slot="product-card-media">
        @if ($hasImages)
            <x-ui::gallery :images="$images" orientation="horizontal" :captions="false" :thumbnails="false" :lightbox="true" :label="$imagesLabel ?? 'Product images'" class="rounded-none border-0 border-b border-border" />
        @else
            <div data-slot="product-card-image-placeholder" class="flex aspect-square w-full items-center justify-center border-b border-border bg-muted/40">
                <x-ui::icon name="image" class="size-8 text-muted-foreground/60" />
            </div>
        @endif

        @if (count($badges) > 0)
            <div data-slot="product-card-badges" class="pointer-events-none absolute top-3 left-3 z-20 flex max-w-[70%] flex-wrap gap-1">
                @foreach ($badges as $badge)
                    @php
                        $b = is_array($badge) ? $badge : ['status' => (string) $badge];
                    @endphp
                    <x-ui::product-badge
                        :status="$b['status'] ?? 'custom'"
                        :label="$b['label'] ?? null"
                        :variant="$b['variant'] ?? null"
                        :icon="$b['icon'] ?? null"
                        :size="$b['size'] ?? 'sm'"
                        class="bg-background/90 shadow-sm backdrop-blur-sm" />
                @endforeach
            </div>
        @endif

    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="space-y-1.5">
            <h3 data-slot="product-card-title" class="text-sm leading-snug font-medium text-foreground">
                @if ($url)
                    <a href="{{ $url }}" class="hover:underline">{{ $title }}</a>
                @else
                    {{ $title }}
                @endif
            </h3>
            @if ($description)
                <p data-slot="product-card-description" class="line-clamp-2 text-sm leading-relaxed text-muted-foreground">{{ $description }}</p>
            @endif
            @if ($hasRating)
                <div data-slot="product-card-rating" class="flex items-center gap-1.5">
                    <x-ui::star-rating :value="(float) ($rating ?? 0)" :count="$reviewCount" size="sm" :show-value="false" />
                </div>
            @endif
        </div>

        <div class="mt-auto space-y-3">
            @if ($hasPrice)
                <x-ui::price-display
                    :price="$price"
                    :original="$original"
                    :currency="$currency"
                    :locale="$locale"
                    :suffix="$suffix"
                    :tax="$tax"
                    size="default" />
            @endif

            @if ($showStockValue)
                <x-ui::stock-indicator :status="$stock" :quantity="$stockQuantity" :show-quantity="true" size="sm" />
            @endif

        </div>
    </div>
</article>
