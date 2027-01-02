@php
    $avatarUrl = $avatar;
    $hasAvatar = is_string($avatarUrl) && $avatarUrl !== '';
    $hasImages = count($images) > 0;
@endphp
<article data-slot="review-card" {{ $attributes->twMerge(['flex flex-col gap-3 rounded-xl border border-border bg-card p-4 text-sm text-card-foreground']) }}>
    <header class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            @if ($hasAvatar)
                <img data-slot="review-avatar" src="{{ $avatarUrl }}" alt="{{ $name }}" class="size-9 shrink-0 rounded-full border border-border object-cover" loading="lazy" />
            @else
                <span data-slot="review-avatar" aria-hidden="true" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-muted-foreground">{{ $initials() }}</span>
            @endif
            <div class="min-w-0 space-y-0.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span data-slot="review-author" class="truncate font-medium text-foreground">{{ $name }}</span>
                    @if ($verified)
                        <x-ui::product-badge status="custom" :label="$verifiedLabel" variant="success" icon="badge-check" size="sm" />
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                    <x-ui::star-rating :value="$rating" :max="$max" size="sm" :show-value="false" />
                    @if ($date)
                        <time data-slot="review-date">{{ $date }}</time>
                    @endif
                </div>
            </div>
        </div>
    </header>

    @if ($title)
        <h3 data-slot="review-title" class="text-sm font-semibold text-foreground">{{ $title }}</h3>
    @endif

    @if ($body !== '')
        <p data-slot="review-body" class="leading-relaxed whitespace-pre-line text-muted-foreground">{{ $body }}</p>
    @endif

    @if ($hasImages)
        <div data-slot="review-images" class="flex flex-wrap gap-2">
            @foreach ($images as $image)
                @php $imgSrc = is_array($image) ? ($image['src'] ?? '') : (string) $image; @endphp
                @if ($imgSrc !== '')
                    <img src="{{ $imgSrc }}" alt="{{ is_array($image) ? ($image['alt'] ?? 'Review image') : 'Review image' }}"
                        class="size-16 rounded-lg border border-border object-cover" loading="lazy" />
                @endif
            @endforeach
        </div>
    @endif

    @if ($helpful !== null)
        <div data-slot="review-helpful" class="flex items-center gap-1.5 text-xs text-muted-foreground">
            <x-ui::icon name="thumbs-up" class="size-3.5" />
            <span>{{ $helpfulLabel }} ({{ $helpful }})</span>
        </div>
    @endif
</article>
