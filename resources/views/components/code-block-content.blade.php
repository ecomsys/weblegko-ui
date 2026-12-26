@php($lines = $lines())
<pre data-slot="code-block-content" @if ($wrap) data-wrap="true" @endif @if ($lineNumbers) data-numbered="true" @endif dir="ltr" tabindex="0" style="counter-reset: line {{ $startLine - 1 }}"
    {{ $attributes->twMerge(['min-h-0 min-w-0 overflow-auto px-3 py-3 text-start font-mono leading-relaxed outline-none group-has-data-[slot=code-block-footer]/code-block:pb-2 group-has-data-[slot=code-block-header]/code-block:pt-2 group-data-[size=sm]/code-block:px-2.5 group-data-[size=sm]/code-block:py-2.5 group-data-[size=sm]/code-block:group-has-data-[slot=code-block-header]/code-block:pt-1.5 data-wrap:wrap-break-word data-wrap:whitespace-pre-wrap']) }}><code data-slot="code-block-code" class="grid min-h-lh min-w-max content-start in-data-numbered:grid-cols-[auto_1fr] in-data-wrap:min-w-0">@if ($lineNumbers && $code !== null)
@foreach ($lines as $line)
<span data-slot="code-block-line" data-variant="default" class="relative -mx-3 block min-h-lh px-3 group-data-[size=sm]/code-block:-mx-2.5 group-data-[size=sm]/code-block:px-2.5 before:min-w-6 before:text-end before:text-muted-foreground after:absolute after:start-1 after:top-0 after:text-muted-foreground after:select-none in-data-numbered:col-span-2 in-data-numbered:grid in-data-numbered:grid-cols-subgrid in-data-numbered:gap-x-3 in-data-numbered:[counter-increment:line] in-data-numbered:before:content-[counter(line)] in-data-numbered:before:select-none"><span data-slot="code-block-line-content" class="min-w-0">{{ $line === '' ? "\n" : $line }}</span></span>
@endforeach
@elseif ($code !== null)
{{ $code }}
@else
{!! $slot !!}
@endif</code></pre>
