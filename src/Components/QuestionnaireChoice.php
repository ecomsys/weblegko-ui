<?php

namespace Weblegko\UI\Components;

class QuestionnaireChoice extends Component
{
    public function __construct(
        public string $value,
        public string $type = 'radio',
        public ?string $name = null,
        public bool $checked = false,
        public bool $disabled = false,
        public ?string $shortcut = null,
    ) {
    }
}
