<div data-slot="select" x-on:click.outside="if (! isInside($event.target)) close()"
    x-data="{{ $alpine('uiSelect', ['value' => (string) ($value ?? ''), 'label' => (string) ($label ?? ''), 'placeholder' => $placeholder, 'disabled' => $disabled]) }}"
    {{ $attributes->twMerge(['relative inline-block']) }}>
    {{ $slot }}
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="selected" />
    @endif
</div>
