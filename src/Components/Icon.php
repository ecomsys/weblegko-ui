<?php

namespace Weblegko\UI\Components;

use Illuminate\Support\Str;
use Illuminate\View\Component;
use Weblegko\UI\Support\ClassNames;

/**
 * Inline SVG icon adapter for the Lucide icon set.
 */
class Icon extends Component
{
    public function __construct(
        public string $name,
        public string $class = 'size-4',
        public ?string $size = null,
        public ?string $strokeWidth = null,
    ) {
    }

    public function render(): \Closure
    {
        return function (array $data): string {
            $prefix = (string) config('weblegko-ui.icon.prefix', 'lucide');
            $name = Str::kebab($this->name);

            if ($prefix !== '' && ! Str::startsWith($name, $prefix.'-')) {
                $name = $prefix.'-'.$name;
            }

            $bag = $data['attributes'] ?? null;

            $attributes = $bag instanceof \Illuminate\View\ComponentAttributeBag
                ? $bag->getAttributes()
                : (is_array($bag) ? $bag : []);

            $class = ClassNames::merge(
                $this->class,
                $this->size !== null && $this->size !== '' ? 'size-'.$this->size : '',
                (string) ($attributes['class'] ?? ''),
            );

            unset($attributes['class']);

            if ($this->strokeWidth !== null && $this->strokeWidth !== '' && ! isset($attributes['stroke-width'])) {
                $attributes['stroke-width'] = $this->strokeWidth;
            }

            if (isset($attributes['strokeWidth']) && ! isset($attributes['stroke-width'])) {
                $attributes['stroke-width'] = $attributes['strokeWidth'];
                unset($attributes['strokeWidth']);
            }

            $hasLabel = isset($attributes['aria-label']) && $attributes['aria-label'] !== '';
            $hasTitle = isset($attributes['title']) && $attributes['title'] !== '';

            if (! array_key_exists('aria-hidden', $attributes)) {
                $attributes['aria-hidden'] = ($hasLabel || $hasTitle) ? 'false' : 'true';
            }

            if (! function_exists('svg')) {
                return $this->diagnostic('svg() helper is not available; install blade-ui-kit/blade-icons.');
            }

            try {
                $svg = \svg($name, $class, $attributes);

                return $svg->toHtml();
            } catch (\BladeUI\Icons\Exceptions\SvgNotFound $exception) {
                return $this->diagnostic(sprintf('Icon "%s" was not found.', $this->name));
            } catch (\Throwable $exception) {
                return $this->diagnostic('Icon could not be rendered.');
            }
        };
    }

    private function diagnostic(string $message): string
    {
        if ((bool) config('app.debug', false)) {
            return sprintf('<!-- Weblegko UI: %s -->', e($message));
        }

        return '';
    }
}
