@php
    $categories = $normalizedCategories();
    $options = [
        'storageKey' => $storageKey,
        'expires' => $expires,
        'showPreferences' => $showPreferences && count($categories) > 0,
        'categories' => $categories,
        'labels' => [
            'accept' => $acceptLabel,
            'reject' => $rejectLabel,
            'preferences' => $preferencesLabel,
            'save' => $saveLabel,
            'acceptAll' => $acceptAllLabel,
            'rejectAll' => $rejectAllLabel,
            'preferencesTitle' => $preferencesTitle,
            'preferencesDescription' => $preferencesDescription,
        ],
    ];
@endphp
<div data-slot="cookie-consent" x-data="{{ $alpine('uiCookieConsent', $options) }}" class="contents">
    <div x-show="visible" style="display:none"
        {{ $attributes->twMerge(['fixed inset-x-0 z-50 flex justify-center px-4', $positionClass()]) }}>
        <div class="w-full max-w-2xl rounded-xl border border-border bg-card p-4 text-card-foreground shadow-lg sm:p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-1">
                    <p class="text-sm font-semibold text-foreground">{{ $title }}</p>
                    <p class="text-sm text-muted-foreground">{{ $description }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                    @if ($showPreferences && count($categories) > 0)
                        <x-ui::button variant="ghost" size="sm" type="button" x-on:click="openPreferences()">
                            {{ $preferencesLabel }}
                        </x-ui::button>
                    @endif
                    <x-ui::button variant="outline" size="sm" type="button" x-on:click="reject()">
                        {{ $rejectLabel }}
                    </x-ui::button>
                    <x-ui::button size="sm" type="button" x-on:click="accept()">
                        {{ $acceptLabel }}
                    </x-ui::button>
                </div>
            </div>
        </div>
    </div>

    @if ($showPreferences && count($categories) > 0)
        <div data-slot="cookie-preferences" x-show="open" style="display:none"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            role="dialog" aria-modal="true" aria-labelledby="cookie-preferences-title"
            x-on:click="close()" x-on:keydown.escape.window="close()">
            <div class="w-full max-w-lg rounded-xl border border-border bg-card p-6 text-card-foreground shadow-lg" x-on:click.stop>
                <div class="space-y-1">
                    <p id="cookie-preferences-title" class="text-lg font-semibold text-foreground">{{ $preferencesTitle }}</p>
                    <p class="text-sm text-muted-foreground">{{ $preferencesDescription }}</p>
                </div>
                <div class="mt-4 space-y-3">
                    <template x-for="category in categories" :key="category.key">
                        <label class="flex items-start gap-3 rounded-lg border border-border p-3">
                            <input type="checkbox" class="mt-1 size-4 rounded border-border"
                                x-model="state[category.key]"
                                x-bind:disabled="category.required" />
                            <span class="space-y-0.5">
                                <span class="block text-sm font-medium text-foreground">
                                    <span x-text="category.label"></span>
                                    <template x-if="category.required">
                                        <span class="text-xs text-muted-foreground">(required)</span>
                                    </template>
                                </span>
                                <template x-if="category.description">
                                    <span class="block text-xs text-muted-foreground" x-text="category.description"></span>
                                </template>
                            </span>
                        </label>
                    </template>
                </div>
                <div class="mt-5 flex flex-wrap justify-end gap-2">
                    <x-ui::button variant="ghost" size="sm" type="button" x-on:click="rejectAll()">
                        {{ $rejectAllLabel }}
                    </x-ui::button>
                    <x-ui::button variant="outline" size="sm" type="button" x-on:click="acceptAll()">
                        {{ $acceptAllLabel }}
                    </x-ui::button>
                    <x-ui::button size="sm" type="button" x-on:click="save()">
                        {{ $saveLabel }}
                    </x-ui::button>
                </div>
            </div>
        </div>
    @endif
</div>
