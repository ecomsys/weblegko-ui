@php
    $remaining = $initialRemaining();
    $units = $initialUnits();
    $labelsMap = $resolvedLabels();
    $expired = $remaining <= 0;
    $unitDefs = [];
    if ($showDays) {
        $unitDefs[] = ['key' => 'days', 'label' => $labelsMap['days']];
    }
    if ($showHours) {
        $unitDefs[] = ['key' => 'hours', 'label' => $labelsMap['hours']];
    }
    if ($showMinutes) {
        $unitDefs[] = ['key' => 'minutes', 'label' => $labelsMap['minutes']];
    }
    if ($showSeconds) {
        $unitDefs[] = ['key' => 'seconds', 'label' => $labelsMap['seconds']];
    }
    $options = [
        'remaining' => $remaining,
        'showDays' => $showDays,
        'showHours' => $showHours,
        'showMinutes' => $showMinutes,
        'showSeconds' => $showSeconds,
        'expiredLabel' => $expiredLabel,
        'label' => $label,
    ];
@endphp
<div data-slot="countdown" role="timer" aria-label="{{ $label }}"
    x-data="{{ $alpine('uiCountdown', $options) }}"
    {{ $attributes->twMerge(['flex w-full flex-col gap-2']) }}>
    <div class="flex flex-wrap items-start gap-2" x-show="!expired"
        @if ($expired) style="display:none" @endif>
        @foreach ($unitDefs as $unit)
            <div class="flex flex-col items-center rounded-lg border border-border bg-muted/30 {{ $boxClass() }}">
                <span class="font-semibold tracking-tight tabular-nums text-foreground {{ $numberClass() }}"
                    x-text="pad(units.{{ $unit['key'] }})">{{ $pad($units[$unit['key']]) }}</span>
                @if ($showLabels)
                    <span class="text-[0.7rem] font-medium tracking-wide text-muted-foreground uppercase">{{ $unit['label'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
    <p data-slot="countdown-expired" role="status"
        class="text-sm font-medium text-muted-foreground"
        x-show="expired" @if (! $expired) style="display:none" @endif
        x-text="expiredLabel">{{ $expiredLabel }}</p>
    <p class="sr-only" role="status" aria-live="polite" x-text="announcement"></p>
</div>
