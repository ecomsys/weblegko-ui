<div data-slot="command-dialog"
    x-data="{{ $alpine('uiDialog', ['open' => $open, 'closeOnBackdrop' => true]) }}"
    x-on:keydown.escape.window="if (open) hide()"
    {{ $attributes->twMerge(['contents']) }}>
    <x-ui::dialog-trigger>
        {{ $trigger ?? 'Open command palette' }}
    </x-ui::dialog-trigger>

    <x-ui::dialog-content class="top-1/3 translate-y-0 overflow-hidden rounded-xl p-0">
        <x-ui::dialog-header class="sr-only">
            <x-ui::dialog-title>{{ $title }}</x-ui::dialog-title>
            <x-ui::dialog-description>{{ $description }}</x-ui::dialog-description>
        </x-ui::dialog-header>
        {{ $slot }}
    </x-ui::dialog-content>
</div>
