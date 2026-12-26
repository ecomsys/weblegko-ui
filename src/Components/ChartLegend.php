<?php

namespace Weblegko\UI\Components;

class ChartLegend extends Component
{
    public function __construct(public array $series = [], public array $config = [])
    {
    }

    public function items(): array
    {
        if ($this->series !== []) {
            return $this->series;
        }

        $items = [];
        $index = 1;
        foreach ($this->config as $key => $item) {
            $item = is_array($item) ? $item : [];
            $items[] = [
                'key' => $key,
                'label' => (string) ($item['label'] ?? ucfirst((string) $key)),
                'color' => (string) ($item['color'] ?? 'var(--chart-'.min(5, max(1, $index)).')'),
            ];
            $index++;
        }

        return $items;
    }
}
