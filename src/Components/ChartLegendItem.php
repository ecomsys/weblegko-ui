<?php

namespace Weblegko\UI\Components;

class ChartLegendItem extends Component
{
    public function __construct(public string $label = '', public string $color = 'var(--chart-1)')
    {
    }
}
