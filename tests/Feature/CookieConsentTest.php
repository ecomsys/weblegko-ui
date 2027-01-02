<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('cookie consent renders banner and categories', function () {
    $html = BladeTestApp::render('<x-ui::cookie-consent title="Cookies" :categories="[
        [\'key\' => \'necessary\', \'label\' => \'Necessary\', \'required\' => true],
        [\'key\' => \'analytics\', \'label\' => \'Analytics\', \'default\' => false],
    ]" />');

    expect($html)->toContain('data-slot="cookie-consent"')
        ->toContain('Cookies')
        ->toContain('data-slot="cookie-preferences"')
        ->toContain('Necessary')
        ->toContain('Analytics')
        ->toContain('&quot;expires&quot;:365');
});

test('cookie consent hides preferences when no categories', function () {
    $html = BladeTestApp::render('<x-ui::cookie-consent title="Cookies" />');

    expect($html)->not->toContain('data-slot="cookie-preferences"');
});

test('cookie consent passes position and expiry', function () {
    $html = BladeTestApp::render('<x-ui::cookie-consent position="top" :expires="30" />');

    expect($html)->toContain('top-4')
        ->toContain('&quot;expires&quot;:30');
});