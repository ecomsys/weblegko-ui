<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

if (! function_exists('progressIndicatorStyle')) {
    function progressIndicatorStyle(string $html): string
    {
        if (! preg_match('/data-slot="progress-indicator"[^>]*style="([^"]*)"/', $html, $match)) {
            test()->fail('Progress indicator style not found in rendered HTML.');
        }

        return html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5);
    }
}

dataset('progress values', [
    'half' => [
        '<x-ui::progress value="50" aria-label="Half" />',
        ['now' => '50', 'max' => '100', 'fill' => 'transform: translateX(-50%)'],
    ],
    'empty' => [
        '<x-ui::progress value="0" aria-label="Empty" />',
        ['now' => '0', 'max' => '100', 'fill' => 'transform: translateX(-100%)'],
    ],
    'complete' => [
        '<x-ui::progress value="100" aria-label="Complete" />',
        ['now' => '100', 'max' => '100', 'fill' => 'transform: translateX(-0%)'],
    ],
    'fractional' => [
        '<x-ui::progress :value="1" :max="4" aria-label="Step" />',
        ['now' => '1', 'max' => '4', 'fill' => 'transform: translateX(-75%)'],
    ],
    'value 50 max 200' => [
        '<x-ui::progress :value="50" :max="200" aria-label="Half of 200" />',
        ['now' => '50', 'max' => '200', 'fill' => 'transform: translateX(-75%)'],
    ],
    'negative value clamps to zero' => [
        '<x-ui::progress :value="-20" aria-label="Negative" />',
        ['now' => '0', 'max' => '100', 'fill' => 'transform: translateX(-100%)'],
    ],
    'value above max clamps to max' => [
        '<x-ui::progress :value="250" aria-label="Over max" />',
        ['now' => '100', 'max' => '100', 'fill' => 'transform: translateX(-0%)'],
    ],
    'zero max renders empty' => [
        '<x-ui::progress :value="50" :max="0" aria-label="Zero max" />',
        ['now' => '0', 'max' => '0', 'fill' => 'transform: translateX(-100%)'],
    ],
    'non numeric values fall back to zero' => [
        '<x-ui::progress value="n/a" max="n/a" aria-label="Invalid" />',
        ['now' => '0', 'max' => '0', 'fill' => 'transform: translateX(-100%)'],
    ],
]);

test('Progress renders clamped values, ARIA and fill', function (string $template, array $expect) {
    $html = BladeTestApp::render($template);

    expect($html)->toContain('role="progressbar"')
        ->toContain('aria-valuemin="0"')
        ->toContain('aria-valuemax="'.$expect['max'].'"')
        ->toContain('aria-valuenow="'.$expect['now'].'"')
        ->toContain('data-value="'.$expect['now'].'"')
        ->toContain('data-max="'.$expect['max'].'"')
        ->toContain('x-data="uiProgress(')
        ->and(progressIndicatorStyle($html))->toBe($expect['fill']);
})->with('progress values');

test('Progress passes accessibility attributes and ignores reserved ARIA overrides', function () {
    $html = BladeTestApp::render('<x-ui::progress value="40" id="upload-progress" aria-label="Uploading file" aria-labelledby="upload-label" aria-valuetext="40 percent" aria-valuenow="999" aria-valuemax="999" />');

    expect($html)->toContain('id="upload-progress"')
        ->toContain('aria-label="Uploading file"')
        ->toContain('aria-labelledby="upload-label"')
        ->toContain('aria-valuetext="40 percent"')
        ->toContain('aria-valuenow="40"')
        ->toContain('aria-valuemax="100"')
        ->not->toContain('aria-valuenow="999"')
        ->not->toContain('aria-valuemax="999"');
});

test('Progress merges custom classes with Tailwind Merge and keeps structure', function () {
    $html = BladeTestApp::render('<x-ui::progress value="40" class="h-2 w-64 [&_[data-slot=progress-indicator]]:bg-emerald-500" aria-label="Styled" />');

    expect($html)->toContain('h-2')
        ->toContain('w-64')
        ->toContain('[&amp;_[data-slot=progress-indicator]]:bg-emerald-500')
        ->toContain('rounded-full')
        ->toContain('bg-muted')
        ->not->toContain('h-1')
        ->not->toContain('w-full')
        ->toContain('data-slot="progress-indicator"')
        ->toContain('motion-reduce:transition-none');
});
