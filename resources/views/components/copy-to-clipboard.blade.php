@php
    $options = [
        'text' => $text,
        'target' => $target,
        'timeout' => $resolvedTimeout(),
        'labels' => [
            'copy' => $label,
            'copied' => $copiedLabel,
            'error' => $errorLabel,
            'announcement' => $copiedLabel,
        ],
    ];
@endphp
<button type="{{ $type }}" data-slot="copy-to-clipboard" data-state="idle"
    x-data="{{ $alpine('uiCopyToClipboard', $options) }}"
    x-bind:data-state="state"
    x-on:click="copy()"
    x-bind:disabled="disabled || state === 'copied'"
    @if ($disabled) disabled @endif
    {{ $attributes->twMerge([$classes(), 'relative']) }}>
    @if ($showIcon)
        <span x-show="state !== 'copied' && state !== 'error'" class="inline-flex">
            <x-ui::icon name="copy" />
        </span>
        <span x-show="state === 'copied'" style="display:none" class="inline-flex">
            <x-ui::icon name="check" />
        </span>
        <span x-show="state === 'error'" style="display:none" class="inline-flex">
            <x-ui::icon name="circle-x" />
        </span>
    @endif
    <span x-text="currentLabel()">{{ $label }}</span>
    <span class="sr-only" role="status" aria-live="polite" x-text="announcement"></span>
</button>
