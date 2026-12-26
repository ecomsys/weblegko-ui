<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('package config contains only supported keys', function () {
    $config = require dirname(__DIR__, 2).'/config/weblegko-ui.php';

    expect($config)->toHaveKeys(['button', 'badge', 'alert', 'toggle', 'icon', 'class_groups'])
        ->and($config['icon'])->toHaveKey('prefix')
        ->not->toHaveKey('set');
});

test('custom button variants and sizes from config are rendered', function () {
    BladeTestApp::setConfig('weblegko-ui.button.variants.brand', 'bg-brand text-white');
    BladeTestApp::setConfig('weblegko-ui.button.sizes.xl', 'h-12 px-6');

    try {
        $html = BladeTestApp::render('<x-ui::button variant="brand" size="xl">Brand</x-ui::button>');

        expect($html)->toContain('data-slot="button"')
            ->toContain('data-variant="brand"')
            ->toContain('data-size="xl"')
            ->toContain('bg-brand')
            ->toContain('h-12')
            ->toContain('px-6');
    } finally {
        BladeTestApp::setConfig('weblegko-ui.button.variants.brand', '');
        BladeTestApp::setConfig('weblegko-ui.button.sizes.xl', '');
    }
});

test('config class_groups are passed to Tailwind Merge after reset', function () {
    BladeTestApp::setConfig('weblegko-ui.class_groups', [
        'my-size' => [['my-size' => ['sm', 'lg']]],
    ]);

    try {
        \Weblegko\UI\Support\ClassNames::reset();
        expect(\Weblegko\UI\Support\ClassNames::merge('my-size-lg', 'my-size-sm'))->toBe('my-size-sm');
    } finally {
        BladeTestApp::setConfig('weblegko-ui.class_groups', []);
        \Weblegko\UI\Support\ClassNames::reset();
    }
});
