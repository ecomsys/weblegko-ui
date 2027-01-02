@php
    $items = $normalizedFiles();
    $count = count($items);
    $resolvedLayout = $resolvedLayout();
    $metaFiles = array_map(static fn (array $item): array => [
        'name' => $item['name'],
        'type' => $item['type'],
        'size' => $item['size'],
    ], $items);
    $options = ['count' => $count, 'files' => $metaFiles];
@endphp
<section data-slot="file-preview" data-layout="{{ $resolvedLayout }}"
    x-data="{{ $alpine('uiFilePreview', $options) }}"
    {{ $attributes->twMerge(['flex w-full flex-col gap-3']) }}>
    @if ($title)
        <h3 class="text-sm font-medium text-foreground">{{ $title }}</h3>
    @endif

    @if ($count === 0)
        <p data-slot="file-preview-empty" class="rounded-lg border border-dashed border-border p-4 text-center text-sm text-muted-foreground">{{ $emptyLabel }}</p>
    @else
        <ul class="{{ $resolvedLayout === 'grid' ? 'grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3' : 'flex flex-col gap-2' }}">
            @foreach ($items as $index => $file)
                <li data-slot="file-preview-item" data-index="{{ $index }}"
                    class="{{ $resolvedLayout === 'grid' ? 'relative flex flex-col gap-3 rounded-xl border border-border bg-card p-3' : 'relative flex items-center gap-3 rounded-xl border border-border bg-card p-3' }}"
                    x-show="!removed.includes({{ $index }})">
                    <div data-slot="file-preview-thumbnail"
                        class="{{ $resolvedLayout === 'grid' ? 'flex h-28 w-full items-center justify-center overflow-hidden rounded-lg bg-muted/50' : 'flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-muted/50' }}">
                        @if ($file['thumbnail'])
                            <img src="{{ $file['thumbnail'] }}" alt="{{ $file['name'] }}" class="h-full w-full object-cover" loading="lazy" />
                        @elseif ($file['url'] && $isImage($file))
                            <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="h-full w-full object-cover" loading="lazy" />
                        @else
                            <x-ui::icon :name="$file['icon']" class="size-5 text-muted-foreground" />
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        @if ($file['url'])
                            <a href="{{ $file['url'] }}" target="_blank" rel="noopener" class="block truncate text-sm font-medium text-foreground hover:underline">{{ $file['name'] }}</a>
                        @else
                            <p class="truncate text-sm font-medium text-foreground">{{ $file['name'] }}</p>
                        @endif
                        @if (($showType || $showSize) && ($file['typeLabel'] !== '' || $file['sizeLabel'] !== null))
                            <p class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs text-muted-foreground">
                                @if ($showType)
                                    <span data-slot="file-preview-type">{{ $file['typeLabel'] }}</span>
                                @endif
                                @if ($showType && $showSize && $file['sizeLabel'] !== null)
                                    <span aria-hidden="true">·</span>
                                @endif
                                @if ($showSize && $file['sizeLabel'] !== null)
                                    <span data-slot="file-preview-size">{{ $file['sizeLabel'] }}</span>
                                @endif
                            </p>
                        @endif
                    </div>
                    @if ($removable)
                        <button type="button" data-slot="file-preview-remove" x-on:click="remove({{ $index }})"
                            @disabled($disabled)
                            aria-label="{{ $removeLabel }}: {{ $file['name'] }}"
                            class="{{ $cx('inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50', $resolvedLayout === 'grid' ? 'absolute top-4 right-4 z-10 bg-background/80 backdrop-blur-sm' : 'self-start sm:self-center') }}">
                            <x-ui::icon name="x" class="size-4" />
                        </button>
                    @endif
                </li>
            @endforeach
        </ul>
        <p data-slot="file-preview-empty" class="rounded-lg border border-dashed border-border p-4 text-center text-sm text-muted-foreground"
            x-show="removed.length >= count" style="display:none">{{ $emptyLabel }}</p>
    @endif
</section>
