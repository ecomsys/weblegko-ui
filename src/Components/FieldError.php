<?php

namespace Weblegko\UI\Components;

class FieldError extends Component
{
    public function __construct(public array $errors = [])
    {
    }
}
