<div
  data-slot="alert"
  role="alert"
  data-variant="{{ $variant }}"
  @if ($dismissible)
    x-data="uiAlert()"
    x-show="open"
  @endif
  {{ $attributes->twMerge([$classes()]) }}
>
  {{ $slot }}

  @if ($dismissible)
    <button
      type="button"
      x-on:click="dismiss()"
      aria-label="Close alert"
      class="absolute top-2 right-2 z-10 inline-flex size-8 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-accent hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
    >
      <x-ui::icon name="x" class="size-4" />
    </button>
  @endif
</div>