<span class="relative inline-flex shrink-0 items-center" data-slot="switch-root"
    x-data="{{ $alpine('uiSwitch', ['checked' => $checked]) }}" x-on:change="onChange()">
    <input type="checkbox" role="switch" @if ($id) id="{{ $id }}" @endif @if ($name) name="{{ $name }}" @endif value="{{ $value }}" @checked($checked) @disabled($disabled)
        x-ref="input"
        {{ $attributes->except('class')->twMerge(['peer absolute inset-0 z-10 size-full cursor-pointer opacity-0 disabled:cursor-not-allowed']) }} />
    <span data-slot="switch" x-ref="track" data-size="{{ $size }}" data-state="{{ $checked ? 'checked' : 'unchecked' }}" class="{{ $cx($trackClasses(), (string) $attributes->get('class', '')) }}">
        <span data-slot="switch-thumb" x-ref="thumb" data-state="{{ $checked ? 'checked' : 'unchecked' }}" class="{{ $thumbClasses() }}"></span>
    </span>
</span>
