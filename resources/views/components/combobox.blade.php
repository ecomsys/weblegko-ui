<div data-slot="combobox"
    x-data="{{ $alpine('uiCombobox', ['open' => false, 'value' => (string) ($value ?? ''), 'placeholder' => $placeholder, 'disabled' => $disabled]) }}"
    x-on:click.outside="if (! isInside($event.target)) close()"
    {{ $attributes->twMerge(['relative inline-block w-64 max-w-full']) }}>
    {{ $slot }}
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="value" />
    @endif
</div>
