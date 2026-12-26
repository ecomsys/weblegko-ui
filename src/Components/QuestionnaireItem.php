<?php

namespace Weblegko\UI\Components;

class QuestionnaireItem extends Component
{
    public function __construct(
        public string $name,
        public bool $required = false,
        public bool $skippable = false,
    ) {
    }
}
