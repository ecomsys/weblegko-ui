@php
    $resolvedOrientation = in_array($orientation, ['horizontal', 'vertical'], true) ? $orientation : 'vertical';
@endphp
<div role="radiogroup" data-slot="radio-group" data-orientation="{{ $resolvedOrientation }}" aria-orientation="{{ $resolvedOrientation }}" x-data="{{ $alpine('uiRadioGroup', ['name' => (string) $name, 'value' => (string) $value]) }}" {{ $attributes->twMerge([$resolvedOrientation === 'horizontal' ? 'flex w-full flex-row flex-wrap items-center gap-2' : 'grid w-full gap-2']) }}>
    {{ $slot }}
</div>
