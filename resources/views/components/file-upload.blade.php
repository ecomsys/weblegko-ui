@php
    $inputId = $inputId();
    $currentState = $resolvedState();
    $options = [
        'state' => $currentState,
        'progress' => $resolvedProgress(),
        'statusMessage' => $statusMessage ?? '',
        'action' => $action,
        'disabled' => $disabled,
        'labels' => [
            'idle' => $buttonLabel,
            'uploading' => $loadingLabel,
        ],
    ];
@endphp
<form data-slot="file-upload" data-state="{{ $currentState }}"
    x-data="{{ $alpine('uiFileUpload', $options) }}"
    x-bind:data-state="state"
    x-on:submit="onSubmit($event)"
    @if ($action) action="{{ $action }}" method="{{ $method }}" @endif
    enctype="multipart/form-data"
    {{ $attributes->twMerge(['group/file-upload flex w-full flex-col gap-3']) }}>
    <x-ui::field :invalid="$invalid" class="gap-2">
        <x-ui::field-label for="{{ $inputId }}">{{ $label }}</x-ui::field-label>
        <x-ui::input x-ref="input" id="{{ $inputId }}" type="file" name="{{ $name }}"
            :accept="$accept ?: null" :multiple="$multiple" :disabled="$disabled"
            :aria-invalid="$invalid ? 'true' : null"
            :aria-describedby="$description ? $inputId.'-description' : null"
            x-on:change="onSelect($event)" />
        @if ($description)
            <x-ui::field-description id="{{ $inputId }}-description">{{ $description }}</x-ui::field-description>
        @endif
    </x-ui::field>

    <p data-slot="file-upload-selection" class="text-sm text-muted-foreground"
        x-show="selected.length > 0" x-text="summary()" style="display:none"></p>

    @if ($showSubmit)
        <div class="flex flex-wrap items-center gap-3">
            <x-ui::button type="submit" x-bind:disabled="disabled || state === 'uploading'">
                <x-ui::icon name="upload" />
                <span x-text="state === 'uploading' ? labels.uploading : labels.idle">{{ $currentState === 'uploading' ? $loadingLabel : $buttonLabel }}</span>
            </x-ui::button>
        </div>
    @endif

    <div data-slot="file-upload-progress" class="w-full" x-show="state === 'uploading'"
        @if ($currentState !== 'uploading') style="display:none" @endif>
        <x-ui::progress x-ref="progress" :value="$resolvedProgress()" :max="100" aria-label="Upload progress" />
    </div>

    <p data-slot="file-upload-status" role="status"
        class="text-sm text-muted-foreground group-data-[state=error]/file-upload:text-destructive"
        x-show="message !== ''" x-text="message"
        @if ($currentState === 'idle' && ! $statusMessage) style="display:none" @endif>{{ $statusMessage }}</p>

    <p class="sr-only" role="status" aria-live="polite" x-text="announcement"></p>

    @if ($files !== [])
        <div class="pt-1">
            <x-ui::file-preview :files="$files" :removable="false" />
        </div>
    @endif
</form>
