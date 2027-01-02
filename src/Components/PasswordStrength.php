<?php

namespace Weblegko\UI\Components;

/**
 * Поле пароля с индикатором надёжности и списком критериев.
 */
class PasswordStrength extends Component
{
    public function __construct(
        public string $name = 'password',
        public ?string $id = null,
        public string $value = '',
        public string $label = 'Password',
        public ?string $description = null,
        public string $placeholder = 'Enter password',
        public int $minLength = 8,
        public bool $showCriteria = true,
        public bool $showToggle = true,
        public bool $disabled = false,
        public bool $required = false,
        public bool $invalid = false,
        public string $autocomplete = 'new-password',
        public array $labels = [],
    ) {
    }

    public function inputId(): string
    {
        return $this->id ?? 'password-strength-'.spl_object_id($this);
    }

    public function resolvedMinLength(): int
    {
        return max(1, $this->minLength);
    }

    /**
     * @return array<string, string>
     */
    public function resolvedLabels(): array
    {
        $defaults = [
            'weak' => 'Weak',
            'fair' => 'Fair',
            'good' => 'Good',
            'strong' => 'Strong',
            'length' => 'At least {min} characters',
            'lowercase' => 'One lowercase letter',
            'uppercase' => 'One uppercase letter',
            'digit' => 'One digit',
            'symbol' => 'One symbol',
            'show' => 'Show password',
            'hide' => 'Hide password',
        ];

        $merged = array_merge($defaults, $this->labels);
        $merged['length'] = str_replace('{min}', (string) $this->resolvedMinLength(), $merged['length']);

        return $merged;
    }

    /**
     * @return array<string, string>
     */
    public function criteria(): array
    {
        $labels = $this->resolvedLabels();

        return [
            'length' => $labels['length'],
            'lowercase' => $labels['lowercase'],
            'uppercase' => $labels['uppercase'],
            'digit' => $labels['digit'],
            'symbol' => $labels['symbol'],
        ];
    }

    /**
     * @return array<string, bool>
     */
    public function initialChecks(): array
    {
        $value = $this->value;

        return [
            'length' => mb_strlen($value) >= $this->resolvedMinLength(),
            'lowercase' => (bool) preg_match('/[a-z]/', $value),
            'uppercase' => (bool) preg_match('/[A-Z]/', $value),
            'digit' => (bool) preg_match('/\d/', $value),
            'symbol' => (bool) preg_match('/[^A-Za-z0-9]/', $value),
        ];
    }

    public function initialStrength(): string
    {
        if ($this->value === '') {
            return 'none';
        }

        $count = count(array_filter($this->initialChecks()));

        return match (true) {
            $count <= 1 => 'weak',
            $count === 2 => 'fair',
            $count === 3 => 'good',
            default => 'strong',
        };
    }

    public function initialScore(): int
    {
        return match ($this->initialStrength()) {
            'weak' => 1,
            'fair' => 2,
            'good' => 3,
            'strong' => 4,
            default => 0,
        };
    }

    public function initialStrengthLabel(): string
    {
        $strength = $this->initialStrength();
        if ($strength === 'none') {
            return '';
        }

        return $this->resolvedLabels()[$strength] ?? '';
    }
}
