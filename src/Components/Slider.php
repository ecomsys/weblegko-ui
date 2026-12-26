<?php

namespace Weblegko\UI\Components;

class Slider extends Component
{
    public function __construct(
        public ?string $name = null,
        public ?string $id = null,
        public string|int|float|array $value = 0,
        public string|int|float $min = 0,
        public string|int|float $max = 100,
        public string|int|float $step = 1,
        public bool $disabled = false,
        public string $orientation = 'horizontal',
        public string|array|null $labels = null,
    ) {
    }

    /**
     * Начальные значения бегунков в виде массива чисел.
     *
     * @return array<int, int|float>
     */
    public function initialValues(): array
    {
        $values = is_array($this->value) ? array_values($this->value) : [$this->value];
        if ($values === []) {
            $values = [0];
        }

        $values = array_map(static fn ($item) => is_numeric($item) ? $item + 0 : 0, $values);
        sort($values);

        return $values;
    }

    /**
     * Подпись (aria-label) для бегунка с указанным индексом.
     */
    public function labelFor(int $index, ?string $fallback = null): string
    {
        if (is_array($this->labels)) {
            $labels = array_values($this->labels);
            if (isset($labels[$index]) && $labels[$index] !== '') {
                return (string) $labels[$index];
            }
        } elseif (is_string($this->labels) && $this->labels !== '') {
            return $this->labels;
        }

        if ($fallback !== null && $fallback !== '') {
            return count($this->initialValues()) > 1 ? $fallback.' '.($index + 1) : $fallback;
        }

        return count($this->initialValues()) > 1 ? 'Value '.($index + 1) : 'Value';
    }
}
