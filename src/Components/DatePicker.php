<?php

namespace Weblegko\UI\Components;

class DatePicker extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $value = null,
        public string $placeholder = 'Pick a date',
        public ?string $min = null,
        public ?string $max = null,
        public bool $disabled = false,
        public string $mode = 'single',
        public ?string $start = null,
        public ?string $end = null,
        public ?string $locale = null,
    ) {
    }
}