@if ($tag() === 'a')
    <a href="{{ $href }}" data-slot="hover-card-trigger" x-ref="trigger" x-on:focus="showNow()" {{ $attributes }}>{{ $slot }}</a>
@else
    <button type="button" data-slot="hover-card-trigger" x-ref="trigger" x-on:focus="showNow()" {{ $attributes }}>{{ $slot }}</button>
@endif
