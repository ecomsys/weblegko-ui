<?php

namespace Weblegko\UI\Components;

class PaginationPrevious extends Component
{
    public function __construct(public ?string $href = null, public string $text = 'Previous')
    {
    }
}
