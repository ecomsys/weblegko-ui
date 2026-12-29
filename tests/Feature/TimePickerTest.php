<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('time picker renders trigger, time lists and hidden input', function () {
    $html = BladeTestApp::render('<x-ui::time-picker id="start" name="start_time" value="14:30" required />');

    expect($html)->toContain('data-slot="time-picker"')
        ->toContain('data-slot="time-picker-trigger"')
        ->toContain('id="start"')
        ->toContain('data-slot="time-picker-content"')
        ->toContain('data-slot="time-picker-hours"')
        ->toContain('data-slot="time-picker-minutes"')
        ->toContain('role="listbox"')
        ->toContain('data-slot="time-picker-input"')
        ->toContain('name="start_time"')
        ->toContain('value="14:30"')
        ->toContain('role="combobox"')
        ->toContain('aria-haspopup="dialog"')
        ->toContain('aria-required="true"')
        ->toContain('role="dialog"')
        ->toContain('data-slot="time-picker-live"')
        ->toContain('role="status"')
        ->toContain('tabindex="-1"')
        ->not->toContain('data-slot="calendar"')
        ->not->toContain('date-time-picker');
});

test('time picker passes display and constraint options to Alpine', function () {
    $html = BladeTestApp::render('<x-ui::time-picker hour12 minute-step="15" min="08:00" max="18:00" timezone="Europe/Moscow" locale="ru-RU" default-now :clearable="false" :disabled-times="[\'12:00\', \'14:30\']" />');

    expect($html)->toContain('&quot;hour12&quot;:true')
        ->toContain('&quot;minuteStep&quot;:15')
        ->toContain('&quot;min&quot;:&quot;08:00&quot;')
        ->toContain('&quot;max&quot;:&quot;18:00&quot;')
        ->toContain('&quot;timezone&quot;:&quot;Europe/Moscow&quot;')
        ->toContain('&quot;locale&quot;:&quot;ru-RU&quot;')
        ->toContain('&quot;defaultNow&quot;:true')
        ->toContain('&quot;clearable&quot;:false')
        ->toContain('&quot;disabledTimes&quot;:[&quot;12:00&quot;,&quot;14:30&quot;]')
        ->toContain('data-slot="time-picker-period"')
        ->toContain('data-slot="time-picker-hour"')
        ->toContain('data-slot="time-picker-minute"');
});

test('time picker renders disabled and invalid states', function () {
    $html = BladeTestApp::render('<x-ui::time-picker name="start" value="14:30" disabled invalid />');

    expect($html)->toContain('aria-invalid="true"')
        ->toContain('disabled')
        ->toContain('data-slot="time-picker-input"')
        ->toContain('name="start"');
});

test('time picker forwards aria attributes to the trigger', function () {
    $html = BladeTestApp::render('<x-ui::time-picker aria-label="Start time" aria-describedby="start-hint" />');

    expect($html)
        ->toContain('role="combobox"')
        ->toContain('aria-label="Start time"')
        ->toContain('&quot;describedBy&quot;:&quot;start-hint&quot;');
});

test('time picker user classes override default width', function () {
    $html = BladeTestApp::render('<x-ui::time-picker value="14:30" min="08:00" max="18:00" class="w-[20rem] bg-card" />');

    preg_match('/<div[^>]*data-slot="time-picker"[^>]*>/', $html, $tag);
    preg_match('/\bclass="([^"]*)"/', $tag[0] ?? '', $class);
    $tokens = preg_split('/\s+/', trim(html_entity_decode($class[1] ?? '', ENT_QUOTES | ENT_HTML5))) ?: [];

    expect($tokens)->toContain('w-[20rem]')
        ->toContain('bg-card')
        ->not->toContain('w-40');

    expect($html)->toContain('&quot;min&quot;:&quot;08:00&quot;')
        ->toContain('&quot;max&quot;:&quot;18:00&quot;');
});
