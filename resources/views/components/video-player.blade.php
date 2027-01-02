@php
    $resolvedAspect = $resolvedAspect();
    $tracks = $normalizedTracks();
    $ariaLabel = $ariaLabel();
    $aspectClasses = [
        'video' => 'aspect-video',
        'square' => 'aspect-square',
        'wide' => 'aspect-[21/9]',
        'auto' => '',
    ];
    $options = ['src' => $src];
@endphp
<figure data-slot="video-player" data-aspect="{{ $resolvedAspect }}"
    x-data="{{ $alpine('uiVideoPlayer', $options) }}"
    {{ $attributes->twMerge(['flex w-full flex-col gap-2']) }}>
    <div data-slot="video-player-frame" class="{{ $cx('relative w-full overflow-hidden rounded-xl border border-border bg-black', $aspectClasses[$resolvedAspect]) }}">
        <video data-slot="video-player-video" x-ref="video"
            @if ($poster) poster="{{ $poster }}" @endif
            @if ($controls) controls @endif
            @if ($autoplay) autoplay @endif
            @if ($muted) muted @endif
            @if ($loop) loop @endif
            @if ($playsinline) playsinline @endif
            preload="{{ $preload }}"
            @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
            class="{{ $cx('block bg-black', $resolvedAspect === 'auto' ? 'h-auto w-full' : 'h-full w-full object-contain') }}"
            x-on:play="emit('play', $event)"
            x-on:pause="emit('pause', $event)"
            x-on:ended="emit('ended', $event)"
            x-on:loadedmetadata="emit('ready', $event)"
            x-on:error="emit('error', $event)"
            @if (! $controls) x-on:click="togglePlay()" @endif>
            <source src="{{ $src }}" type="{{ $type }}" />
            @foreach ($tracks as $track)
                <track src="{{ $track['src'] }}" kind="{{ $track['kind'] }}" srclang="{{ $track['srclang'] }}"
                    label="{{ $track['label'] }}" @if ($track['default']) default @endif />
            @endforeach
            Your browser does not support the video tag.
        </video>
    </div>
    @if ($caption)
        <figcaption data-slot="video-player-caption" class="text-xs text-muted-foreground">{{ $caption }}</figcaption>
    @endif
</figure>
