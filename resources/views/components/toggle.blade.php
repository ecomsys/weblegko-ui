<button type="{{ $type }}" data-slot="toggle" data-variant="{{ $variant }}" data-size="{{ $size }}"
    x-data="{{ $alpine('uiToggle', ['pressed' => $pressed]) }}"
    x-on:click="toggle()"
    x-bind:aria-pressed="pressed ? 'true' : 'false'"
    x-bind:data-state="pressed ? 'on' : 'off'"
    @disabled($disabled)
    {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</button>
