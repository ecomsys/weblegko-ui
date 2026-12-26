@php
    $visibility = in_array($scrollbarVisibility, ['always', 'hover'], true) ? $scrollbarVisibility : 'always';
    $idleHidden = in_array(trim((string) ($scrollbarIdleSize ?? '')), ['0', '0rem', '0px', '0em', '0%'], true);
    $rawAlpine = $attributes->get('x-data', null);
    if ($rawAlpine === null) {
        $alpineData = 'scrollArea';
    } else {
        $alpineData = (string) $rawAlpine;
    }

    $styleParts = [];
    if ($scrollbarSize !== null && $scrollbarSize !== '') {
        $styleParts[] = '--scrollbar-size: ' . $scrollbarSize;
    }
    if ($scrollbarIdleSize !== null && $scrollbarIdleSize !== '') {
        $styleParts[] = '--scrollbar-idle-size: ' . $scrollbarIdleSize;
    }
    $userStyle = $attributes->get('style');
    if (is_string($userStyle) && trim($userStyle) !== '') {
        $styleParts[] = rtrim(trim($userStyle), ';');
    }
    $style = implode('; ', array_filter($styleParts));
@endphp
<div
    data-slot="scroll-area"
    data-scrollbar-visibility="{{ $visibility }}"
    data-scrollbar-idle="{{ $idleHidden ? 'hidden' : 'thin' }}"
    @if (trim((string) $alpineData) !== '') x-data="{{ $alpineData }}" @endif
    x-init="$nextTick(() => { if (window.setupScrollArea) window.setupScrollArea($el); })"
    {{ $attributes->except(['style', 'x-data'])->twMerge(['relative']) }}
    @if ($style !== '') style="{{ $style }}" @endif
>
    <div
        data-slot="scroll-area-viewport"
        x-ref="viewport"
        tabindex="0"
        class="ui-scroll-area size-full overflow-auto no-scrollbar rounded-[inherit] transition-[color,box-shadow] outline-none focus-visible:ring-[0.1875rem] focus-visible:ring-ring/50 focus-visible:outline-1"
    >{{ $slot }}</div>

    <div
        data-slot="scroll-area-scrollbar"
        data-orientation="vertical"
        x-ref="vTrack"
        aria-hidden="true"
        class="absolute right-0 top-0 bottom-0 touch-none select-none"
        style="width: var(--scrollbar-hit-area, 1rem);"
    >
        <div
            data-slot="scroll-area-thumb"
            x-ref="vThumb"
            class="absolute left-1/2 -translate-x-1/2 rounded-full bg-border"
            style="width: var(--scrollbar-size, 0.375rem);"
        ></div>
    </div>

    <div
        data-slot="scroll-area-scrollbar"
        data-orientation="horizontal"
        x-ref="hTrack"
        aria-hidden="true"
        class="absolute left-0 right-0 bottom-0 touch-none select-none"
        style="height: var(--scrollbar-hit-area, 1rem);"
    >
        <div
            data-slot="scroll-area-thumb"
            x-ref="hThumb"
            class="absolute top-1/2 -translate-y-1/2 rounded-full bg-border"
            style="height: var(--scrollbar-size, 0.375rem);"
        ></div>
    </div>
</div>
