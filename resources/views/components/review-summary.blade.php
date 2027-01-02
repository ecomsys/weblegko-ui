@php
    $average = $average();
    $averageText = $averageText();
    $recommendedPercent = $recommendedPercent();
@endphp
<div data-slot="review-summary" {{ $attributes->twMerge(['flex flex-col gap-4 rounded-xl border border-border bg-card p-5 text-card-foreground sm:flex-row sm:items-center sm:gap-6']) }}>
    <div class="flex items-center gap-4">
        <span data-slot="review-summary-value" class="text-4xl font-semibold tracking-tight text-foreground tabular-nums">{{ $averageText }}</span>
        <div class="space-y-1">
            @if ($showStars)
                <x-ui::star-rating :value="$average" :max="$max" size="lg" :show-value="false" />
            @endif
            <p data-slot="review-summary-meta" class="text-xs text-muted-foreground">
                {{ $label }} · {{ number_format($count) }} {{ $countLabel }}
            </p>
        </div>
    </div>
    @if ($recommendedPercent !== null)
        <div data-slot="review-summary-recommended" class="sm:ml-auto sm:border-l sm:border-border sm:pl-6">
            <p class="text-sm leading-snug text-foreground">
                <span class="font-semibold">{{ $recommendedPercent }}%</span>
                <span class="text-muted-foreground">{{ $recommendedLabel }}</span>
            </p>
        </div>
    @endif
</div>
