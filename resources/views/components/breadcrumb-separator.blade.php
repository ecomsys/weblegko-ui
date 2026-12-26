<li role="presentation" aria-hidden="true" data-slot="breadcrumb-separator" {{ $attributes->twMerge(['[&>svg]:size-3.5']) }}>
    @if ($slot->isEmpty())
        <x-ui::icon name="chevron-right" class="size-3.5" />
    @else
        {{ $slot }}
    @endif
</li>
