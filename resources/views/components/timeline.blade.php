@php
    $isHorizontal = $isHorizontal();
    $markerSize = $markerSize();
    $markerIconSize = $markerIconSize();
    $lineInset = $lineInset();
    $linePosition = $linePosition();
    $horizontalLineTop = $horizontalLineTop();
    $horizontalLineInset = $horizontalLineInset();
    $contentPadding = $contentPadding();
@endphp
<div data-slot="timeline" role="list"
    {{ $attributes->twMerge([$isHorizontal ? 'relative flex w-full flex-row gap-4 overflow-x-auto pb-2' : 'relative flex w-full flex-col gap-6']) }}>
    @if (count($items) > 1)
        <span class="absolute {{ $isHorizontal ? $horizontalLineInset.' '.$horizontalLineTop.' h-px' : $linePosition.' '.$lineInset.' w-px' }} bg-muted-foreground/40" aria-hidden="true"></span>
    @endif
    @foreach ($items as $index => $item)
        @php
            $title = is_array($item) ? ($item['title'] ?? '') : (string) $item;
            $description = is_array($item) ? ($item['description'] ?? '') : '';
            $date = is_array($item) ? ($item['date'] ?? null) : null;
            $icon = is_array($item) ? ($item['icon'] ?? null) : null;
            $status = is_array($item) ? ($item['status'] ?? 'default') : 'default';
            $markerColor = match ($status) {
                'success' => 'bg-success text-success-foreground border-success',
                'warning' => 'bg-warning text-warning-foreground border-warning',
                'destructive' => 'bg-destructive text-destructive-foreground border-destructive',
                'muted' => 'bg-muted text-muted-foreground border-border',
                default => 'bg-primary text-primary-foreground border-primary',
            };
        @endphp
        <div data-slot="timeline-item" role="listitem" class="{{ $isHorizontal ? 'relative min-w-[12rem] flex-1' : 'relative '.$contentPadding }}">
            <span class="absolute {{ $isHorizontal ? 'left-0 top-0' : 'left-0 top-0' }} inline-flex {{ $markerSize }} items-center justify-center rounded-full border-2 {{ $markerColor }}">
                @if ($icon)
                    <x-ui::icon name="{{ $icon }}" class="{{ $markerIconSize }}" />
                @else
                    <span class="size-2 rounded-full bg-current"></span>
                @endif
            </span>
            <div class="{{ $isHorizontal ? 'pt-10 space-y-1' : 'space-y-1' }}">
                @if ($date)
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">{{ $date }}</p>
                @endif
                <p class="text-sm font-semibold text-foreground">{{ $title }}</p>
                @if ($description !== '')
                    <p class="text-sm text-muted-foreground">{{ $description }}</p>
                @endif
            </div>
        </div>
    @endforeach
</div>