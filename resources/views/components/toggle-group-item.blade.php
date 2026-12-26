<button type="{{ $type }}" data-slot="toggle-group-item" data-value="{{ $value }}"
    @if ($variant !== null) data-variant="{{ $variant }}" @endif
    @if ($size !== null) data-size="{{ $size }}" @endif
    x-on:click="toggle(@js($value))"
    x-bind:aria-pressed="isOn(@js($value)) ? 'true' : 'false'"
    x-bind:data-state="isOn(@js($value)) ? 'on' : 'off'"
    @disabled($disabled)
    {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</button>
