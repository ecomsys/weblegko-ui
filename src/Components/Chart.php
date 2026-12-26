<?php

namespace Weblegko\UI\Components;

class Chart extends Component
{
    protected array $rows = [];

    public function __construct(
        public string $type = 'bar',
        array $data = [],
        public array $config = [],
        public bool $showLegend = true,
        public bool $showTooltip = true,
        public string $tooltip = 'follow',
        public bool $showGrid = true,
        public bool $showXAxis = true,
        public bool $showYAxis = true,
        public ?int $height = null,
        public string $format = 'number',
        public ?float $fillOpacity = null,
        public ?float $donutThickness = null,
        public ?string $centerLabel = null,
        public bool $showCenter = true,
        public ?string $title = null,
    ) {
        $this->rows = array_values($data);
    }

    public function labels(): array
    {
        return array_map(fn ($row) => (string) ($row['label'] ?? ''), $this->rows);
    }

    public function dataRows(): array
    {
        return $this->rows;
    }

    public function isCircular(): bool
    {
        return in_array($this->type, ['pie', 'donut'], true);
    }

    public function isHorizontal(): bool
    {
        return $this->type === 'horizontal-bar' || $this->type === 'hbar';
    }

    public function series(): array
    {
        if ($this->isCircular()) {
            return [];
        }

        $keys = array_keys($this->config);
        if ($keys === [] && $this->rows !== []) {
            $first = $this->rows[0]['values'] ?? [];
            $keys = is_array($first) ? array_keys($first) : [];
        }

        $out = [];
        $index = 1;
        foreach ($keys as $key) {
            $item = is_array($this->config[$key] ?? null) ? $this->config[$key] : [];
            $color = $item['color'] ?? 'var(--chart-'.min(5, max(1, $index)).')';
            $out[] = [
                'key' => (string) $key,
                'label' => (string) ($item['label'] ?? ucfirst((string) $key)),
                'color' => (string) $color,
                'fillOpacity' => (float) ($item['fillOpacity'] ?? $this->fillOpacity ?? 0.2),
            ];
            $index++;
        }

        return $out;
    }

    public function segments(): array
    {
        if (! $this->isCircular()) {
            return [];
        }

        $rows = $this->rows;
        $series = $this->series();
        $firstKey = $series[0]['key'] ?? null;
        $out = [];
        $index = 1;

        foreach ($rows as $row) {
            $value = $row['value'] ?? null;
            if ($value === null && is_array($row['values'] ?? null)) {
                if ($firstKey !== null && isset($row['values'][$firstKey])) {
                    $value = $row['values'][$firstKey];
                } else {
                    $numeric = array_values(array_filter($row['values'], 'is_numeric'));
                    $value = $numeric[0] ?? 0;
                }
            }
            if ($value === null) {
                $value = $row[$firstKey ?? 'value'] ?? 0;
            }

            $color = $row['color'] ?? null;
            if ($color === null && $firstKey !== null) {
                foreach ($series as $item) {
                    if ($item['key'] === $firstKey) {
                        $color = $item['color'];
                    }
                }
            }
            if ($color === null) {
                $color = 'var(--chart-'.min(5, max(1, $index)).')';
            }

            $out[] = [
                'label' => (string) ($row['label'] ?? ''),
                'value' => (float) $value,
                'color' => (string) $color,
            ];
            $index++;
        }

        return $out;
    }

    public function legendItems(): array
    {
        return $this->isCircular() ? $this->segments() : $this->series();
    }

    public function alpineOptions(): array
    {
        return [
            'type' => $this->type,
            'labels' => $this->labels(),
            'series' => $this->series(),
            'segments' => $this->segments(),
            'rows' => $this->rows,
            'tooltip' => $this->showTooltip ? $this->tooltip : 'none',
            'grid' => $this->showGrid,
            'xAxis' => $this->showXAxis,
            'yAxis' => $this->showYAxis,
            'legend' => $this->showLegend,
            'height' => $this->height,
            'format' => $this->format,
            'fillOpacity' => $this->fillOpacity,
            'donutThickness' => $this->donutThickness,
            'centerLabel' => $this->centerLabel,
            'showCenter' => $this->showCenter,
            'title' => $this->title,
        ];
    }
}