<?php $isEmpty = trim(strip_tags((string) $slot)) === ''; ?>
<div data-slot="combobox-empty" x-show="! hasVisible()" {{ $attributes->twMerge(['flex w-full justify-center py-2 text-center text-sm text-muted-foreground']) }}>{{ $isEmpty ? 'No items found.' : $slot }}</div>
