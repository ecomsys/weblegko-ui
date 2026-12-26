<div data-slot="resizable-panel-group" data-orientation="{{ $orientation }}"
    x-data="{{ $alpine('uiResizableGroup', ['orientation' => $orientation]) }}"
    {{ $attributes->twMerge(['flex h-full w-full data-[orientation=vertical]:flex-col']) }}>{{ $slot }}</div>
