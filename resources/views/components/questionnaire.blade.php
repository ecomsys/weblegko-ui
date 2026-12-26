<form data-slot="questionnaire" x-data="uiQuestionnaire" x-on:submit.prevent="finish()" {{ $attributes->twMerge(['flex w-full min-w-0 flex-col gap-4']) }}>{{ $slot }}</form>
