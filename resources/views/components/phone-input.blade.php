@php
    $inputId = $inputId();
    $selected = $selectedCountry();
    $list = $countryList();
    $options = [
        'country' => $selected,
        'countries' => $list,
        'disabled' => $disabled,
    ];
@endphp
<div data-slot="phone-input" x-data="{{ $alpine('uiPhoneInput', $options) }}"
    {{ $attributes->twMerge(['w-full']) }}>
    <x-ui::field :invalid="$invalid" class="gap-2">
        <x-ui::field-label for="{{ $inputId }}">{{ $label }}</x-ui::field-label>
        <div class="flex items-center gap-2">
            <x-ui::native-select x-model="country" :name="$countryFieldName()" aria-label="{{ $countryLabel }}"
                :disabled="$disabled" x-on:change="onCountryChange()" class="shrink-0">
                @foreach ($list as $item)
                    <option value="{{ $item['code'] }}" @selected($selected === $item['code'])>{{ $showFlags ? $item['flag'].' ' : '' }}{{ $item['dial'] }}</option>
                @endforeach
            </x-ui::native-select>
            <x-ui::input x-ref="number" id="{{ $inputId }}" type="tel" name="{{ $name }}" value="{{ $value }}"
                placeholder="{{ $placeholder }}" inputmode="tel" autocomplete="tel-national"
                :disabled="$disabled" :required="$required"
                :aria-invalid="$invalid ? 'true' : null"
                :aria-describedby="$description ? $inputId.'-description' : null"
                x-on:input="onNumberInput($event)" />
        </div>
        @if ($description)
            <x-ui::field-description id="{{ $inputId }}-description">{{ $description }}</x-ui::field-description>
        @endif
    </x-ui::field>
</div>
