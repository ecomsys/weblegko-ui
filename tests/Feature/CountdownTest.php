<?php

use Weblegko\UI\Components\Countdown;
use Weblegko\UI\Tests\Support\BladeTestApp;

test('countdown renders timer semantics and initial units', function () {
    $html = BladeTestApp::render('<x-ui::countdown :duration="30" show-labels />');

    expect($html)->toContain('data-slot="countdown"')
        ->toContain('role="timer"')
        ->toContain('x-data="uiCountdown(')
        ->toContain('&quot;remaining&quot;:30')
        ->toContain('data-slot="countdown-expired"')
        ->toContain('Time is up');
});

test('countdown renders expired state for past target', function () {
    $html = BladeTestApp::render('<x-ui::countdown to="2000-01-01 00:00:00" expired-label="Finished" />');

    expect($html)->toContain('style="display:none"')
        ->toContain('Finished');
});

test('countdown renders invalid date as expired', function () {
    $html = BladeTestApp::render('<x-ui::countdown to="not-a-date" />');

    expect($html)->toContain('data-slot="countdown-expired"')
        ->toContain('Time is up');
});

test('countdown renders zero duration as expired', function () {
    $html = BladeTestApp::render('<x-ui::countdown :duration="0" />');

    expect($html)->toContain('data-slot="countdown-expired"');
});

test('countdown units calculation', function () {
    $component = new Countdown(showDays: true, showHours: true, showMinutes: true, showSeconds: true);

    expect($component->unitsFromSeconds(90061))->toBe([
        'days' => 1,
        'hours' => 1,
        'minutes' => 1,
        'seconds' => 1,
    ]);
});

test('countdown compact units calculation', function () {
    $component = new Countdown(showDays: false, showHours: true, showMinutes: true, showSeconds: true);

    expect($component->unitsFromSeconds(3661))->toBe([
        'days' => 0,
        'hours' => 1,
        'minutes' => 1,
        'seconds' => 1,
    ]);
});

test('countdown target timestamp supports date string, integer and duration', function () {
    $dateComponent = new Countdown(to: '2030-01-01 00:00:00');
    expect($dateComponent->targetTimestamp())->toBeGreaterThan(time());

    $intComponent = new Countdown(to: 1735689600);
    expect($intComponent->targetTimestamp())->toBe(1735689600);

    $durationComponent = new Countdown(duration: 120);
    expect($durationComponent->targetTimestamp())->toBeGreaterThanOrEqual(time() + 119);
});

test('countdown pad and labels', function () {
    $component = new Countdown(labels: ['seconds' => 'Sec']);

    expect($component->pad(5))->toBe('05')
        ->and($component->pad(12))->toBe('12')
        ->and($component->resolvedLabels()['seconds'])->toBe('Sec')
        ->and($component->resolvedLabels()['days'])->toBe('Days');
});

test('countdown size classes', function () {
    $small = new Countdown(size: 'sm');
    $large = new Countdown(size: 'lg');

    expect($small->numberClass())->toBe('text-base')
        ->and($large->boxClass())->toBe('min-w-20 px-4 py-3');
});