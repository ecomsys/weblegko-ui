<?php

use Weblegko\UI\Support\ClassNames;

dataset('tailwind conflicts', [
    'size' => [['size-4', 'size-6'], 'size-6'],
    'spacing' => [['px-4 py-2', 'px-8'], 'py-2 px-8'],
    'color' => [['text-muted-foreground', 'text-primary'], 'text-primary'],
    'responsive' => [['size-4 md:size-6', 'size-8'], 'md:size-6 size-8'],
    'states' => [['bg-muted hover:bg-muted', 'bg-primary hover:bg-accent'], 'bg-primary hover:bg-accent'],
    'arbitrary value' => [['w-10', 'w-[120px]'], 'w-[120px]'],
    'negative spacing' => [['-mx-2 mt-4', 'mx-0'], 'mt-4 mx-0'],
    'arbitrary modifier' => [['supports-[backdrop-filter]:bg-black/10', 'supports-[backdrop-filter]:bg-transparent'], 'supports-[backdrop-filter]:bg-transparent'],
    'data state' => [['data-[state=open]:opacity-100', 'data-[state=open]:opacity-50'], 'data-[state=open]:opacity-50'],
    'arbitrary variant' => [['[&>svg]:size-4', '[&>svg]:size-6'], '[&>svg]:size-6'],
    'dark mode' => [['bg-white dark:bg-black', 'bg-gray-100 dark:bg-white'], 'bg-gray-100 dark:bg-white'],
    'focus' => [['focus:ring-2', 'focus:ring-0'], 'focus:ring-0'],
    'disabled' => [['disabled:opacity-50', 'disabled:opacity-100'], 'disabled:opacity-100'],
    'arbitrary text size' => [['text-sm', 'text-[14px]'], 'text-[14px]'],
    'related size groups' => [['h-8 px-2.5', 'h-12 px-6'], 'h-12 px-6'],
    'ring width and color' => [['ring-1 ring-foreground/10', 'ring-0'], 'ring-foreground/10 ring-0'],
    'overflow' => [['overflow-hidden', 'overflow-visible'], 'overflow-visible'],
    'radius' => [['rounded-full', 'rounded-lg'], 'rounded-lg'],
    'position' => [['top-2 right-2 inset-0', 'top-4 right-4'], 'inset-0 top-4 right-4'],
    'responsive overrides' => [['md:px-4 lg:px-6', 'md:px-8'], 'lg:px-6 md:px-8'],
    'custom classes are kept' => [['my-widget group/card size-4', 'size-6'], 'my-widget group/card size-6'],
    'array input' => [[['size-4', 'px-2'], 'size-6'], 'px-2 size-6'],
]);

test('ClassNames merges Tailwind conflicts', function (array $classes, string $expected) {
    expect(ClassNames::merge(...$classes))->toBe($expected);
})->with('tailwind conflicts');

test('ClassNames keeps order of non-conflicting classes', function () {
    expect(ClassNames::merge('flex items-center', 'gap-2', 'px-4'))->toBe('flex items-center gap-2 px-4');
});
