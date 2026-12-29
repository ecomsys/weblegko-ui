<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('date time picker renders trigger, calendar, time lists and hidden input', function () {
    $html = BladeTestApp::render('<x-ui::date-time-picker id="meeting" name="meeting_at" value="2026-12-29T14:30" required />');

    expect($html)->toContain('data-slot="date-time-picker"')
        ->toContain('data-slot="date-time-picker-trigger"')
        ->toContain('id="meeting"')
        ->toContain('data-slot="date-time-picker-content"')
        ->toContain('data-slot="date-time-picker-calendar"')
        ->toContain('data-slot="date-time-picker-time"')
        ->toContain('role="listbox"')
        ->toContain('data-slot="date-time-picker-hours"')
        ->toContain('data-slot="date-time-picker-minutes"')
        ->toContain('data-slot="date-time-picker-input"')
        ->toContain('name="meeting_at"')
        ->toContain('value="2026-12-29T14:30"')
        ->toContain('role="combobox"')
        ->toContain('aria-haspopup="dialog"')
        ->toContain('aria-required="true"')
        ->toContain('role="dialog"')
        ->toContain('data-slot="date-time-picker-live"')
        ->toContain('role="status"')
        ->toContain('tabindex="-1"')
        ->toContain('data-slot="calendar"')
        ->toContain('data-day')
        ->toContain('2026-12-29');
});

test('date time picker passes display and constraint options to Alpine', function () {
    $html = BladeTestApp::render('<x-ui::date-time-picker hour12 minute-step="15" timezone="Europe/Moscow" locale="ru-RU" format="DD.MM.YYYY HH:mm" default-now :clearable="false" :disabled-dates="[\'2026-12-24\']" :disabled-times="[\'12:00\']" />');

    expect($html)->toContain('&quot;hour12&quot;:true')
        ->toContain('&quot;minuteStep&quot;:15')
        ->toContain('&quot;timezone&quot;:&quot;Europe/Moscow&quot;')
        ->toContain('&quot;locale&quot;:&quot;ru-RU&quot;')
        ->toContain('&quot;format&quot;:&quot;DD.MM.YYYY HH:mm&quot;')
        ->toContain('&quot;defaultNow&quot;:true')
        ->toContain('&quot;clearable&quot;:false')
        ->toContain('&quot;disabledDates&quot;:[&quot;2026-12-24&quot;]')
        ->toContain('&quot;disabledTimes&quot;:[&quot;12:00&quot;]')
        ->toContain('data-slot="date-time-picker-period"')
        ->toContain('data-slot="date-time-picker-hour"')
        ->toContain('data-slot="date-time-picker-minute"');
});

test('date time picker renders disabled and invalid states', function () {
    $html = BladeTestApp::render('<x-ui::date-time-picker name="start" value="2026-12-29T14:30" disabled invalid />');

    expect($html)->toContain('aria-invalid="true"')
        ->toContain('disabled')
        ->toContain('data-slot="date-time-picker-input"')
        ->toContain('name="start"');
});

test('date time picker forwards aria attributes to the trigger', function () {
    $html = BladeTestApp::render('<x-ui::date-time-picker aria-label="Meeting time" aria-describedby="meeting-hint" />');

    expect($html)
        ->toContain('role="combobox"')
        ->toContain('aria-label="Meeting time"')
        ->toContain('&quot;describedBy&quot;:&quot;meeting-hint&quot;');
});

test('date time picker user classes override default width and calendar bounds are date only', function () {
    $html = BladeTestApp::render('<x-ui::date-time-picker value="2026-12-29T14:30" min="2026-12-10T08:00" max="2026-12-28T18:00" class="w-[20rem] bg-card" />');

    preg_match('/<div[^>]*data-slot="date-time-picker"[^>]*>/', $html, $tag);
    preg_match('/\bclass="([^"]*)"/', $tag[0] ?? '', $class);
    $tokens = preg_split('/\s+/', trim(html_entity_decode($class[1] ?? '', ENT_QUOTES | ENT_HTML5))) ?: [];

    expect($tokens)->toContain('w-[20rem]')
        ->toContain('bg-card')
        ->not->toContain('w-64');

    expect($html)->toContain('data-slot="date-time-picker-calendar"')
        ->toContain('&quot;min&quot;:&quot;2026-12-10T08:00&quot;')
        ->toContain('&quot;max&quot;:&quot;2026-12-28T18:00&quot;');
});
