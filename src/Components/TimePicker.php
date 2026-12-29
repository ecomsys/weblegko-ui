<?php

namespace Weblegko\UI\Components;

class TimePicker extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $value = null,
        public string $placeholder = 'Pick time',
        public ?string $min = null,
        public ?string $max = null,
        public bool $disabled = false,
        public bool $required = false,
        public bool $invalid = false,
        public bool $clearable = true,
        public bool $hour12 = false,
        public int $minuteStep = 1,
        public bool $defaultNow = false,
        public ?string $timezone = null,
        public ?string $locale = null,
        public array $disabledTimes = [],
    ) {
    }
}
