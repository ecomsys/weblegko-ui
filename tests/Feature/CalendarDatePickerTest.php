<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('calendar renders responsive container classes and range data attributes', function () {
    $html = BladeTestApp::render('<x-ui::calendar mode="range" start="2026-12-05" end="2026-12-10" month="2026-12" />');

    expect($html)->toContain('data-slot="calendar"')
        ->toContain('data-slot="calendar-grid"')
        ->toContain('role="grid"')
        ->toContain('role="row"')
        ->toContain('role="columnheader"')
        ->toContain('role="gridcell"')
        ->toContain('w-fit')
        ->toContain('min-w-[12.25rem]')
        ->toContain('max-w-[24rem]');
});

test('date picker renders trigger and hidden input', function () {
    $html = BladeTestApp::render('<x-ui::date-picker mode="range" name="appointment" />');

    expect($html)->toContain('data-slot="date-picker"')
        ->toContain('data-slot="date-picker-trigger"')
        ->toContain('data-slot="date-picker-content"')
        ->toContain('name="appointment"');
});

test('calendar user classes override defaults', function () {
    $html = BladeTestApp::render('<x-ui::calendar class="w-96 bg-card p-6" />');
    $tokens = componentClassTokens($html, 'calendar');

    expect($tokens)->toContain('w-96')
        ->toContain('bg-card')
        ->toContain('p-6')
        ->toContain('rounded-lg')
        ->not->toContain('w-fit');
});