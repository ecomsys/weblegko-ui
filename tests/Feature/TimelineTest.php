<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('timeline renders multiple items with statuses and markers', function () {
    $html = BladeTestApp::render('<x-ui::timeline :items="[
        [\'date\' => \'2027-01-01\', \'title\' => \'Created\', \'description\' => \'Order created.\', \'status\' => \'success\', \'icon\' => \'check\'],
        [\'title\' => \'Pending\', \'status\' => \'muted\'],
    ]" />');

    expect($html)->toContain('data-slot="timeline"')
        ->toContain('role="list"')
        ->toContain('data-slot="timeline-item"')
        ->toContain('Created')
        ->toContain('Pending')
        ->toContain('Order created.')
        ->toContain('bg-success')
        ->toContain('bg-muted');
});

test('timeline renders missing date and description', function () {
    $html = BladeTestApp::render('<x-ui::timeline :items="[[\'title\' => \'Only title\']]" />');

    expect($html)->toContain('Only title')
        ->toContain('role="listitem"');
});

test('timeline renders long text without breaking', function () {
    $long = str_repeat('Lorem ipsum dolor sit amet. ', 20);
    $html = BladeTestApp::render('<x-ui::timeline :items="[[\'title\' => \'Long\', \'description\' => \''.$long.'\']]" />');

    expect($html)->toContain('Long')
        ->toContain('Lorem ipsum');
});

test('timeline renders empty data', function () {
    $html = BladeTestApp::render('<x-ui::timeline :items="[]" />');

    expect($html)->toContain('data-slot="timeline"')
        ->not->toContain('data-slot="timeline-item"');
});

test('timeline horizontal orientation', function () {
    $html = BladeTestApp::render('<x-ui::timeline orientation="horizontal" :items="[[\'title\' => \'A\'], [\'title\' => \'B\']]" />');

    expect($html)->toContain('overflow-x-auto')
        ->toContain('min-w-[12rem]');
});

test('timeline sizes', function () {
    $html = BladeTestApp::render('<x-ui::timeline size="sm" :items="[[\'title\' => \'A\']]" />');

    expect($html)->toContain('size-5');
});