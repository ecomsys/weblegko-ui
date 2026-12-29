<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('command renders combobox, listbox and option roles', function () {
    $html = BladeTestApp::render('
        <x-ui::command>
            <x-ui::command-input placeholder="Search..." />
            <x-ui::command-list>
                <x-ui::command-empty>No results.</x-ui::command-empty>
                <x-ui::command-group heading="Actions">
                    <x-ui::command-item value="copy">Copy</x-ui::command-item>
                </x-ui::command-group>
            </x-ui::command-list>
        </x-ui::command>
    ');

    expect($html)->toContain('data-slot="command"')
        ->toContain('role="combobox"')
        ->toContain('role="listbox"')
        ->toContain('role="option"')
        ->toContain('aria-autocomplete="list"')
        ->toContain('aria-expanded="true"');
});

test('command item stores keywords and disabled state', function () {
    $html = BladeTestApp::render('
        <x-ui::command>
            <x-ui::command-input placeholder="Search..." />
            <x-ui::command-list>
                <x-ui::command-item value="copy" keywords="clipboard url" disabled>Copy</x-ui::command-item>
            </x-ui::command-list>
        </x-ui::command>
    ');

    expect($html)->toContain('data-keywords="clipboard url"')
        ->toContain('data-disabled="true"')
        ->toContain('aria-disabled="true"');
});

test('command loading renders its slot and status role', function () {
    $html = BladeTestApp::render('<x-ui::command-loading>Loading commands...</x-ui::command-loading>');

    expect($html)->toContain('data-slot="command-loading"')
        ->toContain('role="status"')
        ->toContain('Loading commands...');
});

test('command dialog renders trigger and dialog content', function () {
    $html = BladeTestApp::render('
        <x-ui::command-dialog title="Palette">
            <x-ui::command>
                <x-ui::command-input placeholder="Search..." />
                <x-ui::command-list>
                    <x-ui::command-empty>No results.</x-ui::command-empty>
                </x-ui::command-list>
            </x-ui::command>
        </x-ui::command-dialog>
    ');

    expect($html)->toContain('data-slot="command-dialog"')
        ->toContain('data-slot="dialog-trigger"')
        ->toContain('data-slot="dialog-content"')
        ->toContain('Palette');
});
