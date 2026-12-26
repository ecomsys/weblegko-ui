<?php

namespace Weblegko\UI\Components;

class Progress extends Component
{
    public function __construct(public string|int|float $value = 0, public string|int|float $max = 100)
    {
    }

    /**
     * Значение для ARIA и data-атрибутов: в диапазоне 0..max.
     */
    public function currentValue(): float
    {
        $max = $this->resolvedMax();
        if ($max <= 0) {
            return 0.0;
        }

        return max(0.0, min($max, $this->toNumber($this->value)));
    }

    /**
     * Верхняя граница: отрицательный или нечисловой max считается нулём.
     */
    public function resolvedMax(): float
    {
        return max(0.0, $this->toNumber($this->max));
    }

    /**
     * Процент заполнения от 0 до 100.
     */
    public function percentage(): float
    {
        $max = $this->resolvedMax();
        if ($max <= 0) {
            return 0.0;
        }

        return ($this->currentValue() / $max) * 100;
    }

    private function toNumber(string|int|float $value): float
    {
        if (is_string($value) && ! is_numeric($value)) {
            return 0.0;
        }

        return (float) $value;
    }
}
