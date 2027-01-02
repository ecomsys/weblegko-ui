@php
    $inputId = $inputId();
    $labelsMap = $resolvedLabels();
    $checks = $initialChecks();
    $strength = $initialStrength();
    $score = $initialScore();
    $criteriaMap = $criteria();
    $describedBy = $description
        ? $inputId.'-description '.$inputId.'-strength'
        : $inputId.'-strength';
    $options = [
        'value' => $value,
        'minLength' => $resolvedMinLength(),
        'labels' => $labelsMap,
    ];
@endphp
<div data-slot="password-strength" x-data="{{ $alpine('uiPasswordStrength', $options) }}"
    {{ $attributes->twMerge(['flex w-full flex-col gap-2']) }}>
    <x-ui::field :invalid="$invalid" class="gap-2">
        <x-ui::field-label for="{{ $inputId }}">{{ $label }}</x-ui::field-label>
        <div class="relative">
            <x-ui::input x-ref="input" id="{{ $inputId }}" type="password" name="{{ $name }}" value="{{ $value }}"
                placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}"
                :disabled="$disabled" :required="$required" :aria-invalid="$invalid ? 'true' : null"
                aria-describedby="{{ $describedBy }}" x-bind:type="visible ? 'text' : 'password'"
                x-on:input="onInput($event)" class="{{ $cx('pr-10') }}" />
            @if ($showToggle)
                <button type="button" x-on:click="toggle()" x-bind:aria-label="visible ? labels.hide : labels.show"
                    x-bind:aria-pressed="visible ? 'true' : 'false'" @disabled($disabled)
                    class="absolute top-1/2 right-1 inline-flex size-6 -translate-y-1/2 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
                    <span x-show="!visible"><x-ui::icon name="eye" class="size-4" /></span>
                    <span x-show="visible" style="display:none"><x-ui::icon name="eye-off" class="size-4" /></span>
                </button>
            @endif
        </div>
        @if ($description)
            <x-ui::field-description id="{{ $inputId }}-description">{{ $description }}</x-ui::field-description>
        @endif
    </x-ui::field>

    <div id="{{ $inputId }}-strength" data-slot="password-strength-meter" class="flex flex-col gap-2">
        <div class="flex items-center gap-3">
            <x-ui::progress x-ref="meter" :value="$score" :max="4" data-strength="{{ $strength }}"
                aria-label="{{ $label }} strength"
                class="flex-1 data-[strength=weak]:[&_[data-slot=progress-indicator]]:bg-red-500 data-[strength=fair]:[&_[data-slot=progress-indicator]]:bg-orange-500 data-[strength=good]:[&_[data-slot=progress-indicator]]:bg-amber-500 data-[strength=strong]:[&_[data-slot=progress-indicator]]:bg-emerald-500" />
            <span class="w-16 text-right text-xs font-medium text-muted-foreground"
                x-text="strengthLabel()">{{ $initialStrengthLabel() }}</span>
        </div>

        @if ($showCriteria)
            <ul class="grid gap-1.5 text-xs sm:grid-cols-2" aria-label="Password requirements">
                @foreach ($criteriaMap as $key => $criterionLabel)
                    <li data-criterion="{{ $key }}" data-met="{{ $checks[$key] ? 'true' : 'false' }}"
                        x-bind:data-met="met('{{ $key }}') ? 'true' : 'false'"
                        class="flex items-center gap-1.5 text-muted-foreground data-[met=true]:text-foreground">
                        <span x-show="met('{{ $key }}')" @if (! $checks[$key]) style="display:none" @endif>
                            <x-ui::icon name="circle-check" class="size-3.5 text-emerald-600 dark:text-emerald-400" />
                        </span>
                        <span x-show="! met('{{ $key }}')" @if ($checks[$key]) style="display:none" @endif>
                            <x-ui::icon name="circle" class="size-3.5 text-muted-foreground/60" />
                        </span>
                        <span>{{ $criterionLabel }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
