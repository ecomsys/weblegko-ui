@php
    $stepsList = $resolvedSteps();
    $total = count($stepsList);
    $firstState = 'current';
    $options = [
        'total' => $total,
        'disabled' => $disabled,
        'action' => $action,
        'labels' => [
            'next' => $nextLabel,
            'back' => $backLabel,
            'submit' => $submitLabel,
            'step' => $stepLabel,
        ],
    ];
@endphp
<form id="{{ $wizardId() }}" data-slot="form-wizard" data-step="0"
    x-data="{{ $alpine('uiFormWizard', $options) }}"
    x-bind:data-step="step"
    x-on:submit.prevent="onSubmit($event)"
    @if ($action) action="{{ $action }}" method="{{ $method }}" @endif
    {{ $attributes->twMerge(['flex w-full flex-col gap-6']) }}>
    @if ($title || $description)
        <div class="space-y-1">
            @if ($title)
                <h2 class="text-lg font-semibold tracking-tight text-foreground">{{ $title }}</h2>
            @endif
            @if ($description)
                <p class="text-sm text-muted-foreground">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <p class="text-sm font-medium text-muted-foreground" x-text="stepLabelText()">{{ $stepLabelText() }}</p>
        @if ($showProgress)
            <x-ui::progress x-ref="progress" :value="1" :max="$total" aria-label="Form progress" />
        @endif
        <ol class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Steps">
            @foreach ($stepsList as $index => $step)
                <li>
                    <button type="button" x-on:click="goTo({{ $index }})"
                        x-bind:disabled="disabled || {{ $index }} > maxVisited"
                        x-bind:aria-current="step === {{ $index }} ? 'step' : null"
                        class="flex items-center gap-2 rounded-lg text-left outline-none focus-visible:ring-3 focus-visible:ring-ring/50 disabled:cursor-not-allowed">
                        <span data-slot="form-wizard-indicator" data-state="{{ $index === 0 ? $firstState : 'upcoming' }}"
                            x-bind:data-state="stepState({{ $index }})"
                            class="flex size-6 shrink-0 items-center justify-center rounded-full border text-xs font-medium transition-colors data-[state=complete]:border-primary data-[state=complete]:bg-primary data-[state=complete]:text-primary-foreground data-[state=current]:border-primary data-[state=current]:text-foreground data-[state=upcoming]:border-border data-[state=upcoming]:text-muted-foreground">
                            <span x-show="stepState({{ $index }}) === 'complete'" style="display:none">✓</span>
                            <span x-show="stepState({{ $index }}) !== 'complete'">{{ $index + 1 }}</span>
                        </span>
                        <span class="text-sm font-medium text-muted-foreground">{{ $step['title'] }}</span>
                    </button>
                </li>
            @endforeach
        </ol>
    </div>

    <div class="flex flex-col gap-6">
        @foreach ($stepsList as $stepIndex => $step)
            <div data-slot="form-wizard-step" data-wizard-step="{{ $stepIndex }}"
                x-show="step === {{ $stepIndex }}"
                @if ($stepIndex !== 0) style="display:none" @endif
                class="flex flex-col gap-4">
                <div class="space-y-1">
                    <h3 class="text-base font-semibold text-foreground">{{ $step['title'] }}</h3>
                    @if ($step['description'])
                        <p class="text-sm text-muted-foreground">{{ $step['description'] }}</p>
                    @endif
                </div>

                @foreach ($step['fields'] as $fieldIndex => $field)
                    @php
                        $fid = $fieldId($stepIndex, $fieldIndex);
                        $fname = $field['name'];
                        $ftype = $field['type'];
                        $describedBy = $field['description'] ? $fid.'-description' : null;
                    @endphp
                    @if ($ftype === 'checkbox')
                        <div class="flex items-start gap-2">
                            <x-ui::checkbox :id="$fid" :name="$fname" value="1" :checked="(bool) $field['value']"
                                :disabled="$disabled" :required="$field['required']" />
                            <div class="grid gap-1">
                                <label for="{{ $fid }}" class="text-sm leading-snug font-medium text-foreground">
                                    {{ $field['label'] }}@if ($field['required'])<span aria-hidden="true" class="text-destructive"> *</span>@endif
                                </label>
                                @if ($field['description'])
                                    <p id="{{ $fid }}-description" class="text-sm text-muted-foreground">{{ $field['description'] }}</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <x-ui::field class="gap-2">
                            <x-ui::field-label for="{{ $fid }}">
                                {{ $field['label'] }}@if ($field['required'])<span aria-hidden="true" class="text-destructive"> *</span>@endif
                            </x-ui::field-label>
                            @if ($ftype === 'textarea')
                                <x-ui::textarea :id="$fid" :name="$fname" :placeholder="$field['placeholder']"
                                    :required="$field['required']" :disabled="$disabled" :rows="$field['rows']"
                                    :aria-describedby="$describedBy">{{ $field['value'] }}</x-ui::textarea>
                            @elseif ($ftype === 'select')
                                <x-ui::native-select :id="$fid" :name="$fname" :required="$field['required']"
                                    :disabled="$disabled" :aria-describedby="$describedBy" class="w-full">
                                    @if ($field['placeholder'])
                                        <option value="">{{ $field['placeholder'] }}</option>
                                    @endif
                                    @foreach ($field['options'] as $option)
                                        <option value="{{ $option['value'] }}" @selected((string) $field['value'] === (string) $option['value'])>{{ $option['label'] }}</option>
                                    @endforeach
                                </x-ui::native-select>
                            @else
                                <x-ui::input :id="$fid" :type="$ftype" :name="$fname" :value="$field['value']"
                                    :placeholder="$field['placeholder']" :required="$field['required']"
                                    :disabled="$disabled" :autocomplete="$field['autocomplete']"
                                    :aria-describedby="$describedBy" />
                            @endif
                            @if ($field['description'])
                                <x-ui::field-description id="{{ $fid }}-description">{{ $field['description'] }}</x-ui::field-description>
                            @endif
                        </x-ui::field>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">
        <x-ui::button type="button" variant="outline" x-on:click="prev()" x-show="step > 0"
            style="display:none" x-bind:disabled="disabled">
            <x-ui::icon name="arrow-left" />
            {{ $backLabel }}
        </x-ui::button>
        <div class="ml-auto flex items-center gap-2">
            <x-ui::button type="button" x-on:click="next()" x-show="step < total - 1"
                x-bind:disabled="disabled">
                {{ $nextLabel }}
                <x-ui::icon name="arrow-right" />
            </x-ui::button>
            <x-ui::button type="submit" x-show="step === total - 1" style="display:none"
                x-bind:disabled="disabled">
                <x-ui::icon name="check" />
                {{ $submitLabel }}
            </x-ui::button>
        </div>
    </div>
</form>
