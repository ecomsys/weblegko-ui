<?php

namespace Weblegko\UI\Components;

use Illuminate\Support\Str;
use Illuminate\View\Component as BaseComponent;
use Weblegko\UI\Support\ClassNames;

abstract class Component extends BaseComponent
{
    public function render()
    {
        return view('ui::components.'.Str::kebab(class_basename(static::class)));
    }

    /**
     * @param  string|array<int|string, mixed>  ...$parts
     */
    public function cx(string|array ...$parts): string
    {
        return ClassNames::merge(...$parts);
    }

    public function resolveVariant(string $component, string $group, array $defaults, ?string $value, string $fallback = 'default'): string
    {
        $custom = config("weblegko-ui.{$component}.{$group}", []);
        $map = array_merge($defaults, is_array($custom) ? $custom : []);

        return (string) ($map[$value ?? $fallback] ?? $map[$fallback] ?? '');
    }

    public function alpine(string $expression, array $options = []): string
    {
        if ($options === []) {
            return $expression;
        }

        return $expression.'('.json_encode($options, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).')';
    }
}
