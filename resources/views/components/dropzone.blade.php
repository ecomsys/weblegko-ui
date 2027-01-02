@php
    $inputId = $inputId();
    $maxFiles = $resolvedMaxFiles();
    $maxSizeLabel = $maxSizeLabel();
    $hints = [];
    if ($accept !== '') {
        $hints[] = $accept;
    }
    if ($maxSizeLabel !== null) {
        $hints[] = 'max '.$maxSizeLabel;
    }
    if ($maxFiles !== null) {
        $hints[] = 'up to '.$maxFiles.' files';
    }
    $hint = $description ?? implode(' · ', $hints);
    $options = [
        'multiple' => $multiple,
        'accept' => $accept,
        'maxFiles' => $maxFiles,
        'maxSize' => $resolvedMaxSize(),
        'disabled' => $disabled,
        'removeLabel' => $removeLabel,
        'emptyLabel' => $emptyLabel,
        'images' => $images,
        'messages' => [
            'tooMany' => $tooManyLabel,
            'tooLarge' => $tooLargeLabel,
            'wrongType' => $wrongTypeLabel,
        ],
    ];
@endphp
<div data-slot="dropzone" data-dragging="false"
    x-data="{{ $alpine('uiDropzone', $options) }}"
    x-bind:data-dragging="dragging ? 'true' : 'false'"
    {{ $attributes->twMerge(['group/dropzone flex w-full flex-col gap-3']) }}>
    <input id="{{ $inputId }}" x-ref="input" type="file" name="{{ $name }}" class="peer sr-only"
        @if ($accept !== '') accept="{{ $accept }}" @endif
        @if ($multiple) multiple @endif
        @disabled($disabled)
        @if ($invalid) aria-invalid="true" @endif
        x-on:change="onSelect($event)" />

    <label for="{{ $inputId }}" data-slot="dropzone-zone"
        class="{{ $cx(
            'flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed border-border bg-muted/30 px-4 py-8 text-center transition-colors hover:bg-muted/50 peer-focus-visible:border-ring peer-focus-visible:ring-3 peer-focus-visible:ring-ring/50 group-data-[dragging=true]/dropzone:border-primary group-data-[dragging=true]/dropzone:bg-primary/5 group-data-[dragging=true]/dropzone:ring-3 group-data-[dragging=true]/dropzone:ring-ring/50',
            $disabled ? 'pointer-events-none opacity-50' : '',
            $invalid ? 'border-destructive' : '',
        ) }}"
        x-on:dragenter.prevent="onDragEnter()"
        x-on:dragover.prevent="onDragOver()"
        x-on:dragleave.prevent="onDragLeave()"
        x-on:drop.prevent="onDrop($event)">
        <x-ui::icon name="cloud-upload" class="size-6 text-muted-foreground" aria-hidden="true" />
        <span class="text-sm font-medium text-foreground">{{ $label }}</span>
        @if ($hint !== '')
            <span class="text-xs text-muted-foreground">{{ $hint }}</span>
        @endif
        <span class="mt-1 inline-flex h-7 items-center justify-center rounded-lg border border-border bg-background px-2.5 text-sm font-medium text-foreground">{{ $buttonLabel }}</span>
    </label>

    <p data-slot="dropzone-error" role="alert" class="text-sm text-destructive"
        x-show="error !== ''" x-text="error" style="display:none"></p>

    @if ($showList)
        @if ($images)
            <ul data-slot="dropzone-list" data-preview="image" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4"
                x-show="items.length > 0" style="display:none">
                <template x-for="(item, index) in items" :key="item.id">
                    <li data-slot="dropzone-item" class="group relative overflow-hidden rounded-lg border border-border bg-muted/30">
                        <img x-bind:src="item.previewUrl" :alt="item.name" class="aspect-square w-full object-cover" />
                        <div class="flex items-center justify-between gap-2 p-2">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-medium text-foreground" x-text="item.name"></p>
                                <p class="text-[0.7rem] text-muted-foreground" x-text="item.sizeLabel"></p>
                            </div>
                            <button type="button" x-on:click="remove(index)" :aria-label="removeLabel + ': ' + item.name"
                                class="inline-flex size-7 shrink-0 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                <x-ui::icon name="x" class="size-3.5" />
                            </button>
                        </div>
                    </li>
                </template>
            </ul>
        @else
            <ul data-slot="dropzone-list" class="flex flex-col gap-2"
                x-show="items.length > 0" style="display:none">
                <template x-for="(item, index) in items" :key="item.id">
                    <li data-slot="dropzone-item" class="flex items-center gap-3 rounded-lg border border-border bg-background p-2.5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted">
                            <x-ui::icon name="file" class="size-4 text-muted-foreground" aria-hidden="true" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-foreground" x-text="item.name"></p>
                            <p class="text-xs text-muted-foreground" x-text="item.sizeLabel"></p>
                        </div>
                        <button type="button" x-on:click="remove(index)"
                            x-bind:aria-label="removeLabel + ': ' + item.name" @disabled($disabled)
                            class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
                            <x-ui::icon name="x" class="size-4" />
                        </button>
                    </li>
                </template>
            </ul>
        @endif
        <p data-slot="dropzone-empty" class="text-sm text-muted-foreground"
            x-show="items.length === 0" x-text="emptyLabel">{{ $emptyLabel }}</p>
    @endif

    <p class="sr-only" role="status" aria-live="polite" x-text="announcement"></p>
</div>
