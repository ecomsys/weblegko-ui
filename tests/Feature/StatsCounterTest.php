<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('stats counter renders value and label', function () {
    $html = BladeTestApp::render('<x-ui::stats-counter :value="1234" label="Users" />');

    expect($html)->toContain('data-slot="stats-counter"')
        ->toContain('x-data="uiStatsCounter(')
        ->toContain('&quot;value&quot;:1234')
        ->toContain('Users');
});

test('stats counter supports alignment and sizes', function () {
    $html = BladeTestApp::render('<x-ui::stats-counter :value="10" label="Total" align="center" size="xl" label-size="lg" />');

    expect($html)->toContain('items-center')
        ->toContain('text-center')
        ->toContain('text-6xl')
        ->toContain('text-base');
});

test('stats counter renders icon and description', function () {
    $html = BladeTestApp::render('<x-ui::stats-counter :value="5" icon="users" description="Active now" />');

    expect($html)->toContain('<svg')
        ->toContain('Active now');
});

test('stats counter horizontal layout', function () {
    $html = BladeTestApp::render('<x-ui::stats-counter :value="5" layout="horizontal" spacing="lg" />');

    expect($html)->toContain('flex-row')
        ->toContain('gap-4');
});

test('stats counter omits label when empty', function () {
    $html = BladeTestApp::render('<x-ui::stats-counter :value="0" />');

    expect($html)->toContain('data-slot="stats-counter"')
        ->not->toContain('text-muted-foreground">');
});