@php
    $normalizedGroups = [];
    foreach ($groups as $groupKey => $group) {
        if (! is_array($group)) {
            continue;
        }
        $groupName = (string) ($group['name'] ?? (is_string($groupKey) ? $groupKey : 'option-' . $groupKey));
        $type = ($group['type'] ?? 'text') === 'color' ? 'color' : 'text';
        $optionsList = [];
        foreach (($group['options'] ?? []) as $optionKey => $option) {
            if (is_string($option)) {
                $option = ['value' => $option, 'label' => $option];
            }
            if (! is_array($option)) {
                continue;
            }
            $optionValue = (string) ($option['value'] ?? (is_string($optionKey) ? $optionKey : (string) $optionKey));
            $optionsList[] = [
                'value' => $optionValue,
                'label' => (string) ($option['label'] ?? $optionValue),
                'color' => (string) ($option['color'] ?? ''),
                'disabled' => ! empty($option['disabled']),
            ];
        }
        $selected = $group['value'] ?? null;
        $selected = $selected === null ? null : (string) $selected;
        if ($selected !== null && ! in_array($selected, array_column($optionsList, 'value'), true)) {
            $selected = null;
        }
        $normalizedGroups[] = [
            'name' => $groupName,
            'label' => (string) ($group['label'] ?? ucfirst($groupName)),
            'type' => $type,
            'options' => $optionsList,
            'value' => $selected,
        ];
    }
    $initialValues = [];
    foreach ($normalizedGroups as $group) {
        $initialValues[$group['name']] = $group['value'];
    }
    $unavailableList = [];
    foreach ($unavailable as $combo) {
        if (is_array($combo) && $combo !== []) {
            $unavailableList[] = $combo;
        }
    }
    $options = [
        'groups' => $normalizedGroups,
        'unavailable' => $unavailableList,
        'disabled' => $disabled,
        'readonly' => $readonly,
        'clearable' => $clearable,
        'initial' => $initialValues,
    ];
@endphp
<div data-slot="product-variants"
    x-data="{{ $alpine('uiProductVariants', $options) }}"
    role="group"
    aria-label="{{ $label }}"
    @if ($disabled) aria-disabled="true" @endif
    @if ($readonly) aria-readonly="true" @endif
    @if ($invalid) aria-invalid="true" @endif
    {{ $attributes->twMerge(['flex flex-col gap-5 text-sm']) }}>
    @foreach ($normalizedGroups as $group)
        <div data-slot="product-variant-group" data-group="{{ $group['name'] }}" data-type="{{ $group['type'] }}"
            role="radiogroup" aria-label="{{ $group['label'] }}"
            x-on:keydown="onGroupKeydown($event, @js($group['name']))"
            class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-baseline gap-2">
                    <span class="text-sm font-medium text-foreground">{{ $group['label'] }}</span>
                    <span data-slot="variant-selected-label" class="text-xs text-muted-foreground" x-text="selectedLabel(@js($group['name']))"></span>
                </div>
                @if ($clearable)
                    <button type="button" data-slot="variant-clear"
                        x-show="values[@js($group['name'])] !== null && values[@js($group['name'])] !== undefined && values[@js($group['name'])] !== ''"
                        x-cloak
                        x-on:click="clearGroup(@js($group['name']))"
                        class="rounded text-xs text-muted-foreground underline-offset-2 transition-colors hover:text-foreground hover:underline focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">Clear</button>
                @endif
            </div>

            @if ($group['type'] === 'color')
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($group['options'] as $i => $option)
                        <button type="button" role="radio" data-slot="variant-option"
                            data-group="{{ $group['name'] }}" data-value="{{ $option['value'] }}"
                            aria-label="{{ $option['label'] }}"
                            title="{{ $option['label'] }}"
                            aria-checked="{{ $group['value'] === $option['value'] ? 'true' : 'false' }}"
                            x-bind:aria-checked="isSelected(@js($group['name']), @js($option['value'])) ? 'true' : 'false'"
                            x-bind:tabindex="tabIndex(@js($group['name']), {{ $i }}) === {{ $i }} ? '0' : '-1'"
                            x-bind:disabled="isDisabled(@js($group['name']), @js($option['value']))"
                            @if ($option['disabled'] || $disabled) disabled @endif
                            x-on:click="select(@js($group['name']), @js($option['value']))"
                            class="group relative inline-flex size-8 items-center justify-center rounded-full focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none disabled:pointer-events-none disabled:opacity-40">
                            <span class="block h-full w-full rounded-full border border-border shadow-sm transition-shadow"
                                style="background-color: {{ $option['color'] ?: '#9ca3af' }}"
                                x-bind:class="isSelected(@js($group['name']), @js($option['value'])) ? 'ring-2 ring-ring ring-offset-2 ring-offset-background' : ''"></span>
                            @if ($option['disabled'])
                                <span class="pointer-events-none absolute inset-0 overflow-hidden rounded-full" aria-hidden="true">
                                    <span class="absolute top-1/2 left-1/2 h-[0.125rem] w-[150%] -translate-x-1/2 -translate-y-1/2 rotate-45 bg-destructive"></span>
                                </span>
                            @endif
                            <span class="pointer-events-none absolute -top-8 left-1/2 z-10 -translate-x-1/2 rounded-md bg-foreground px-2 py-1 text-xs whitespace-nowrap text-background opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100"
                                aria-hidden="true">{{ $option['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="flex flex-wrap gap-2">
                    @foreach ($group['options'] as $i => $option)
                        <button type="button" role="radio" data-slot="variant-option"
                            data-group="{{ $group['name'] }}" data-value="{{ $option['value'] }}"
                            aria-label="{{ $group['label'] }}: {{ $option['label'] }}"
                            aria-checked="{{ $group['value'] === $option['value'] ? 'true' : 'false' }}"
                            x-bind:aria-checked="isSelected(@js($group['name']), @js($option['value'])) ? 'true' : 'false'"
                            x-bind:tabindex="tabIndex(@js($group['name']), {{ $i }}) === {{ $i }} ? '0' : '-1'"
                            x-bind:disabled="isDisabled(@js($group['name']), @js($option['value']))"
                            @if ($option['disabled'] || $disabled) disabled @endif
                            x-on:click="select(@js($group['name']), @js($option['value']))"
                            class="inline-flex min-w-9 items-center justify-center rounded-lg border px-3 py-1.5 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                            x-bind:class="isSelected(@js($group['name']), @js($option['value'])) ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-background text-foreground hover:bg-muted'">
                            {{ $option['label'] }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach

    <span class="sr-only" data-slot="variant-live" role="status" aria-live="polite" x-text="announcement"></span>
    @if ($name)
        @foreach ($normalizedGroups as $group)
            <input type="hidden" data-slot="variant-input" name="{{ $name }}[{{ $group['name'] }}]"
                value="{{ $group['value'] ?? '' }}"
                x-bind:value="values[@js($group['name'])] ?? ''"
                @disabled($disabled) />
        @endforeach
    @endif
</div>
