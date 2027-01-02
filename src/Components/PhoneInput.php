<?php

namespace Weblegko\UI\Components;

use Weblegko\UI\Support\Countries;

/**
 * Телефонное поле с выбором кода страны.
 */
class PhoneInput extends Component
{
    public function __construct(
        public string $name = 'phone',
        public ?string $id = null,
        public string $value = '',
        public string $country = 'US',
        public array $countries = [],
        public string $label = 'Phone number',
        public ?string $description = null,
        public string $placeholder = 'Phone number',
        public bool $disabled = false,
        public bool $required = false,
        public bool $invalid = false,
        public bool $showFlags = true,
        public ?string $countryName = null,
        public string $countryLabel = 'Country code',
    ) {
    }

    public function inputId(): string
    {
        return $this->id ?? 'phone-input-'.spl_object_id($this);
    }

    public function countryFieldName(): string
    {
        return $this->countryName ?? $this->name.'_country';
    }

    /**
     * @return array<int, array{code: string, dial: string, name: string, flag: string}>
     */
    public function countryList(): array
    {
        return Countries::normalize($this->countries);
    }

    public function selectedCountry(): string
    {
        $list = $this->countryList();
        $code = strtoupper($this->country);

        foreach ($list as $item) {
            if ($item['code'] === $code) {
                return $code;
            }
        }

        return $list[0]['code'] ?? 'US';
    }
}
