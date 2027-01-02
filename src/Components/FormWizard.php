<?php

namespace Weblegko\UI\Components;

/**
 * Многошаговая форма с проверкой шагов, навигацией и сбором значений.
 */
class FormWizard extends Component
{
    public function __construct(
        public array $steps = [],
        public ?string $id = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $action = null,
        public string $method = 'post',
        public string $submitLabel = 'Submit',
        public string $nextLabel = 'Next',
        public string $backLabel = 'Previous',
        public string $stepLabel = 'Step {current} of {total}',
        public bool $showProgress = true,
        public bool $disabled = false,
    ) {
    }

    public function wizardId(): string
    {
        return $this->id ?? 'form-wizard-'.spl_object_id($this);
    }

    /**
     * @return array<int, array{id: string, title: string, description: ?string, fields: array<int, array<string, mixed>>}>
     */
    public function resolvedSteps(): array
    {
        $steps = [];

        foreach (array_values($this->steps) as $stepIndex => $step) {
            $step = is_array($step) ? $step : [];
            $fields = [];

            foreach (array_values((array) ($step['fields'] ?? [])) as $field) {
                if (! is_array($field)) {
                    continue;
                }
                $name = trim((string) ($field['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $type = (string) ($field['type'] ?? 'text');
                $allowed = ['text', 'email', 'password', 'number', 'tel', 'url', 'date', 'time', 'datetime-local', 'textarea', 'select', 'checkbox'];
                $type = in_array($type, $allowed, true) ? $type : 'text';
                $value = $field['value'] ?? ($type === 'checkbox' ? false : '');
                $fields[] = [
                    'name' => $name,
                    'label' => (string) ($field['label'] ?? ucfirst(str_replace('_', ' ', $name))),
                    'type' => $type,
                    'placeholder' => isset($field['placeholder']) ? (string) $field['placeholder'] : null,
                    'description' => isset($field['description']) ? (string) $field['description'] : null,
                    'required' => (bool) ($field['required'] ?? false),
                    'value' => is_scalar($value) || is_bool($value) ? $value : '',
                    'options' => $this->normalizeOptions((array) ($field['options'] ?? [])),
                    'autocomplete' => isset($field['autocomplete']) ? (string) $field['autocomplete'] : null,
                    'rows' => isset($field['rows']) ? max(1, (int) $field['rows']) : null,
                ];
            }

            $steps[] = [
                'id' => (string) ($step['id'] ?? 'step-'.($stepIndex + 1)),
                'title' => (string) ($step['title'] ?? 'Step '.($stepIndex + 1)),
                'description' => isset($step['description']) ? (string) $step['description'] : null,
                'fields' => $fields,
            ];
        }

        if ($steps === []) {
            $steps[] = ['id' => 'step-1', 'title' => 'Step 1', 'description' => null, 'fields' => []];
        }

        return $steps;
    }

    public function totalSteps(): int
    {
        return count($this->resolvedSteps());
    }

    public function fieldId(int $stepIndex, int $fieldIndex): string
    {
        return $this->wizardId().'-'.$stepIndex.'-'.$fieldIndex;
    }

    public function stepLabelText(int $current = 1): string
    {
        return str_replace(
            ['{current}', '{total}'],
            [(string) $current, (string) $this->totalSteps()],
            $this->stepLabel,
        );
    }

    /**
     * @param  array<int|string, mixed>  $options
     * @return array<int, array{value: string, label: string}>
     */
    public function normalizeOptions(array $options): array
    {
        $out = [];

        foreach ($options as $key => $option) {
            if (is_array($option)) {
                $value = (string) ($option['value'] ?? $key);
                $out[] = ['value' => $value, 'label' => (string) ($option['label'] ?? $value)];
            } elseif (is_int($key)) {
                $out[] = ['value' => (string) $option, 'label' => (string) $option];
            } else {
                $out[] = ['value' => (string) $key, 'label' => (string) $option];
            }
        }

        return $out;
    }
}
