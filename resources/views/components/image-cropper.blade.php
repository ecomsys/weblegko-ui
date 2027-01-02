@php
    $ratio = $aspectRatio();
    $crop = $initialCrop();
    $helpId = $helpId();
    $options = [
        'x' => $crop['x'],
        'y' => $crop['y'],
        'width' => $crop['width'],
        'height' => $crop['height'],
        'aspect' => $ratio,
        'minSize' => $resolvedMinSize(),
        'disabled' => $disabled,
    ];
@endphp
<div data-slot="image-cropper" data-aspect="{{ $aspect }}" data-disabled="{{ $disabled ? 'true' : 'false' }}"
    x-data="{{ $alpine('uiImageCropper', $options) }}"
    {{ $attributes->twMerge(['inline-flex max-w-full flex-col gap-2']) }}>
    <div data-slot="image-cropper-frame" x-ref="frame"
        class="relative inline-block max-w-full touch-none overflow-hidden rounded-xl border border-border bg-muted select-none">
        <img data-slot="image-cropper-image" src="{{ $src }}" alt="{{ $alt }}" class="block max-h-[30rem] w-auto max-w-full" draggable="false"
            x-on:load="onImageLoad()" />
        <div data-slot="image-cropper-overlay" class="absolute inset-0" aria-hidden="false">
            <div data-slot="image-cropper-box" tabindex="0" role="group" aria-label="{{ $label }}" aria-describedby="{{ $helpId }}"
                x-ref="box"
                x-on:pointerdown="startMove($event)"
                x-on:keydown="onKeydown($event)"
                x-bind:style="boxStyle"
                x-bind:tabindex="disabled ? -1 : 0"
                class="absolute cursor-move outline-none select-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:-outline-offset-2"
                style="left: {{ $crop['x'] }}%; top: {{ $crop['y'] }}%; width: {{ $crop['width'] }}%; height: {{ $crop['height'] }}%; box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.55);">
                @if ($showGrid)
                    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                        <span class="absolute top-0 bottom-0 left-1/3 w-px bg-white/60"></span>
                        <span class="absolute top-0 bottom-0 left-2/3 w-px bg-white/60"></span>
                        <span class="absolute top-1/3 right-0 left-0 h-px bg-white/60"></span>
                        <span class="absolute top-2/3 right-0 left-0 h-px bg-white/60"></span>
                    </div>
                @endif
                @if (! $disabled)
                    <span data-slot="image-cropper-handle" data-handle="nw" x-on:pointerdown.stop="startResize($event, 'nw')"
                        class="absolute -top-1.5 -left-1.5 size-3.5 cursor-nwse-resize rounded-sm border-2 border-background bg-primary shadow-sm"></span>
                    <span data-slot="image-cropper-handle" data-handle="ne" x-on:pointerdown.stop="startResize($event, 'ne')"
                        class="absolute -top-1.5 -right-1.5 size-3.5 cursor-nesw-resize rounded-sm border-2 border-background bg-primary shadow-sm"></span>
                    <span data-slot="image-cropper-handle" data-handle="sw" x-on:pointerdown.stop="startResize($event, 'sw')"
                        class="absolute -bottom-1.5 -left-1.5 size-3.5 cursor-nesw-resize rounded-sm border-2 border-background bg-primary shadow-sm"></span>
                    <span data-slot="image-cropper-handle" data-handle="se" x-on:pointerdown.stop="startResize($event, 'se')"
                        class="absolute -right-1.5 -bottom-1.5 size-3.5 cursor-nwse-resize rounded-sm border-2 border-background bg-primary shadow-sm"></span>
                @endif
            </div>
        </div>
    </div>
    <span id="{{ $helpId }}" class="sr-only">Use arrow keys to move the crop area. Hold Shift and use arrow keys to resize it.</span>
    <span class="sr-only" role="status" aria-live="polite" x-text="announcement"></span>
</div>
