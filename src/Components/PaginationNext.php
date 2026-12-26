<?php

namespace Weblegko\UI\Components;

class PaginationNext extends Component
{
    public function __construct(public ?string $href = null, public string $text = 'Next')
    {
    }
}
