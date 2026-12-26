<div role="group" data-slot="toggle-group" data-variant="{{ $variant }}" data-size="{{ $size }}" data-spacing="{{ $spacing }}" data-orientation="{{ $orientation }}"
    style="--gap: {{ (int) $spacing }}"
    x-ref="group"
    x-data="{{ $alpine('uiToggleGroup', ['type' => $type, 'value' => $value, 'orientation' => $orientation, 'variant' => $variant, 'size' => $size]) }}"
    x-on:keydown="onKeydown($event)"
    {{ $attributes->twMerge(['group/toggle-group flex w-fit flex-row items-center gap-[calc(var(--spacing)*var(--gap))] rounded-lg data-[size=sm]:rounded-[min(var(--radius-md),0.625rem)] data-vertical:flex-col data-vertical:items-stretch']) }}>
    {{ $slot }}
</div>
