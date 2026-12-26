<?php
    $messages = [];
    foreach ($errors as $error) {
        if (is_array($error)) {
            $error = $error['message'] ?? '';
        }
        $error = trim((string) $error);
        if ($error !== '') {
            $messages[] = $error;
        }
    }
    $messages = array_values(array_unique($messages));
    $hasSlot = trim(strip_tags((string) $slot)) !== '';
?>
@if ($hasSlot || $messages !== [])
    <div role="alert" data-slot="field-error" {{ $attributes->twMerge(['text-sm font-normal text-destructive']) }}>
        @if ($hasSlot)
            {{ $slot }}
        @elseif (count($messages) === 1)
            {{ $messages[0] }}
        @else
            <ul class="ml-4 flex list-disc flex-col gap-1">
                @foreach ($messages as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
