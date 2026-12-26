<div role="group" data-slot="input-group-addon" data-align="{{ $align }}" x-data="uiInputGroupAddon" x-on:click="focusInput($event)" {{ $attributes->twMerge([$classes()]) }}>{{ $slot }}</div>
