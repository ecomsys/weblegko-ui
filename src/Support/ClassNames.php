<?php

namespace Weblegko\UI\Support;

use TalesFromADev\TailwindMerge\TailwindMerge;

/**
 * Единый helper объединения Tailwind-классов.
 *
 * Поздние классы перекрывают ранние по правилам tailwind-merge.
 * Собственные группы классов можно добавить в config/weblegko-ui.php:
 * 'class_groups' => ['my-size' => [['my-size' => ['sm', 'lg']]]]
 */
final class ClassNames
{
    private static ?TailwindMerge $merger = null;

    /**
     * @param  string|array<int|string, mixed>  ...$classes
     */
    public static function merge(string|array ...$classes): string
    {
        return self::merger()->merge(...$classes);
    }

    public static function reset(): void
    {
        self::$merger = null;
    }

    private static function merger(): TailwindMerge
    {
        if (self::$merger !== null) {
            return self::$merger;
        }

        $configuration = [];
        $groups = self::configuredGroups();

        if ($groups !== []) {
            $configuration['classGroups'] = $groups;
        }

        return self::$merger = new TailwindMerge($configuration);
    }

    /**
     * @return array<string, mixed>
     */
    private static function configuredGroups(): array
    {
        if (! function_exists('config')) {
            return [];
        }

        try {
            $groups = config('weblegko-ui.class_groups', []);
        } catch (\Throwable) {
            return [];
        }

        return is_array($groups) ? $groups : [];
    }
}
