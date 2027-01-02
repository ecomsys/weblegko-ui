<?php

namespace Weblegko\UI\Components;

/**
 * Обратный отсчёт до даты или на заданную длительность.
 */
class Countdown extends Component
{
    public function __construct(
        public string|int|null $to = null,
        public ?int $duration = null,
        public string $label = 'Countdown',
        public string $expiredLabel = 'Time is up',
        public bool $showDays = true,
        public bool $showHours = true,
        public bool $showMinutes = true,
        public bool $showSeconds = true,
        public bool $showLabels = true,
        public string $size = 'default',
        public array $labels = [],
    ) {
    }

    public function targetTimestamp(): int
    {
        if (is_int($this->to) || (is_string($this->to) && ctype_digit(trim($this->to)))) {
            return (int) $this->to;
        }

        if (is_string($this->to) && trim($this->to) !== '') {
            $parsed = strtotime($this->to);
            if ($parsed !== false) {
                return $parsed;
            }
        }

        if ($this->duration !== null && $this->duration > 0) {
            return time() + $this->duration;
        }

        return time();
    }

    public function initialRemaining(): int
    {
        return max(0, $this->targetTimestamp() - time());
    }

    /**
     * @return array{days: int, hours: int, minutes: int, seconds: int}
     */
    public function initialUnits(): array
    {
        return $this->unitsFromSeconds($this->initialRemaining());
    }

    /**
     * @return array{days: int, hours: int, minutes: int, seconds: int}
     */
    public function unitsFromSeconds(int $totalSeconds): array
    {
        $remaining = max(0, $totalSeconds);
        $days = 0;
        $hours = 0;
        $minutes = 0;
        $seconds = 0;

        if ($this->showDays) {
            $days = intdiv($remaining, 86400);
            $remaining %= 86400;
        }
        if ($this->showHours) {
            $hours = intdiv($remaining, 3600);
            $remaining %= 3600;
        }
        if ($this->showMinutes) {
            $minutes = intdiv($remaining, 60);
            $remaining %= 60;
        }
        if ($this->showSeconds) {
            $seconds = $remaining;
        }

        return ['days' => $days, 'hours' => $hours, 'minutes' => $minutes, 'seconds' => $seconds];
    }

    /**
     * @return array<string, string>
     */
    public function resolvedLabels(): array
    {
        return array_merge([
            'days' => 'Days',
            'hours' => 'Hours',
            'minutes' => 'Minutes',
            'seconds' => 'Seconds',
        ], $this->labels);
    }

    public function numberClass(): string
    {
        return match ($this->size) {
            'sm' => 'text-base',
            'lg' => 'text-3xl',
            default => 'text-2xl',
        };
    }

    public function boxClass(): string
    {
        return match ($this->size) {
            'sm' => 'min-w-11 px-2 py-1.5',
            'lg' => 'min-w-20 px-4 py-3',
            default => 'min-w-14 px-3 py-2',
        };
    }

    public function pad(int $value): string
    {
        return str_pad((string) max(0, $value), 2, '0', STR_PAD_LEFT);
    }
}
