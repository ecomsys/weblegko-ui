@php
    $userClass = (string) ($attributes->get('class') ?? '');
    $hasWidth = (bool) preg_match('/(^|\s)!?w-/', $userClass);
    $hasMaxOrMin = (bool) preg_match('/(^|\s)!?(min-w|max-w)-/', $userClass);

    // A max/min width alone needs a width to act on: let the root fill the
    // container up to that limit. Without width classes the root stays compact.
    $rootClass = $userClass;
    if ($hasMaxOrMin && ! $hasWidth) {
        $rootClass = trim('w-full '.$userClass);
    }

    $initialDate = null;
    if ($value !== null && preg_match('/^(\d{4}-\d{2}-\d{2})/', trim((string) $value), $match)) {
        $initialDate = $match[1];
    }

    $minDate = null;
    if ($min !== null && preg_match('/^(\d{4}-\d{2}-\d{2})/', trim((string) $min), $match)) {
        $minDate = $match[1];
    }

    $maxDate = null;
    if ($max !== null && preg_match('/^(\d{4}-\d{2}-\d{2})/', trim((string) $max), $match)) {
        $maxDate = $match[1];
    }

    $calendarDisabled = [];
    foreach ($disabledDates as $disabledDate) {
        $disabledDate = trim((string) $disabledDate);
        if ($disabledDate !== '') {
            $calendarDisabled[] = substr($disabledDate, 0, 10);
        }
    }

    $initialDateTimeLabel = $placeholder;
    $dateTimeValue = trim((string) $value);
    if ($dateTimeValue !== '' && preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2}))?/', $dateTimeValue, $dateTimeMatch)) {
        $dtYear = (int) $dateTimeMatch[1];
        $dtMonth = (int) $dateTimeMatch[2];
        $dtDay = (int) $dateTimeMatch[3];
        $dtHour = isset($dateTimeMatch[4]) ? (int) $dateTimeMatch[4] : 0;
        $dtMinute = isset($dateTimeMatch[5]) ? (int) $dateTimeMatch[5] : 0;
        $dtHasTime = isset($dateTimeMatch[4]);
        try {
            $dtLocale = $locale ?: (function_exists('get_locale') ? get_locale() : 'en_US');
            $dtLocale = str_replace('_', '-', (string) $dtLocale);
            if ($dtLocale === '') {
                $dtLocale = 'en-US';
            }
            $dtDate = new \DateTime(
                sprintf('%04d-%02d-%02d %02d:%02d:00', $dtYear, $dtMonth, $dtDay, $dtHour, $dtMinute),
                new \DateTimeZone('UTC')
            );

            if (trim((string) $format) !== '') {
                $monthLongFmt = new \IntlDateFormatter($dtLocale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', \IntlDateFormatter::GREGORIAN, 'MMMM');
                $monthShortFmt = new \IntlDateFormatter($dtLocale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', \IntlDateFormatter::GREGORIAN, 'MMM');
                $weekdayLongFmt = new \IntlDateFormatter($dtLocale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', \IntlDateFormatter::GREGORIAN, 'EEEE');
                $weekdayShortFmt = new \IntlDateFormatter($dtLocale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', \IntlDateFormatter::GREGORIAN, 'EEE');
                $periodFmt = new \IntlDateFormatter($dtLocale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', \IntlDateFormatter::GREGORIAN, 'a');
                $monthLong = $monthLongFmt->format($dtDate);
                $monthShort = $monthShortFmt->format($dtDate);
                $weekdayLong = $weekdayLongFmt->format($dtDate);
                $weekdayShort = $weekdayShortFmt->format($dtDate);
                $period = $periodFmt->format($dtDate);
                $hour12Value = $dtHour % 12 ?: 12;

                $tokens = [
                    'YYYY' => sprintf('%04d', $dtYear),
                    'YY' => substr(sprintf('%04d', $dtYear), -2),
                    'MMMM' => $monthLong,
                    'MMM' => $monthShort,
                    'MM' => sprintf('%02d', $dtMonth),
                    'M' => (string) $dtMonth,
                    'DD' => sprintf('%02d', $dtDay),
                    'D' => (string) $dtDay,
                    'dddd' => $weekdayLong,
                    'ddd' => $weekdayShort,
                    'HH' => sprintf('%02d', $dtHour),
                    'H' => (string) $dtHour,
                    'hh' => sprintf('%02d', $hour12Value),
                    'h' => (string) $hour12Value,
                    'mm' => sprintf('%02d', $dtMinute),
                    'm' => (string) $dtMinute,
                    'A' => strtoupper($period),
                    'a' => strtolower($period),
                ];

                $chunks = preg_split('/(\[[^\]]*\])/', (string) $format, -1, PREG_SPLIT_DELIM_CAPTURE);
                $result = '';
                foreach ($chunks as $chunk) {
                    if ($chunk === '') {
                        continue;
                    }
                    if (str_starts_with($chunk, '[') && str_ends_with($chunk, ']')) {
                        $result .= substr($chunk, 1, -1);
                        continue;
                    }
                    $result .= preg_replace_callback(
                        '/YYYY|YY|MMMM|MMM|MM|M|DD|D|dddd|ddd|HH|H|hh|h|mm|m|A|a/',
                        static function (array $match) use ($tokens): string {
                            return $tokens[$match[0]] ?? $match[0];
                        },
                        $chunk
                    );
                }
                if ($result !== '') {
                    $initialDateTimeLabel = $result;
                }
            } else {
                $dtLocaleLower = strtolower(substr($dtLocale, 0, 2));
                if ($dtLocaleLower === 'de') {
                    $datePattern = "d. MMM yyyy";
                } elseif ($dtLocaleLower === 'ru') {
                    $datePattern = "d MMM yyyy 'г.'";
                } else {
                    $datePattern = "MMM d, yyyy";
                }
                $dateFmt = new \IntlDateFormatter(
                    $dtLocale,
                    \IntlDateFormatter::NONE,
                    \IntlDateFormatter::NONE,
                    'UTC',
                    \IntlDateFormatter::GREGORIAN,
                    $datePattern
                );
                $datePart = $dateFmt->format($dtDate);
                if ($hour12) {
                    $timeFmt = new \IntlDateFormatter(
                        $dtLocale,
                        \IntlDateFormatter::NONE,
                        \IntlDateFormatter::NONE,
                        'UTC',
                        \IntlDateFormatter::GREGORIAN,
                        'h:mm a'
                    );
                } else {
                    $timeFmt = new \IntlDateFormatter(
                        $dtLocale,
                        \IntlDateFormatter::NONE,
                        \IntlDateFormatter::NONE,
                        'UTC',
                        \IntlDateFormatter::GREGORIAN,
                        'HH:mm'
                    );
                }
                $timePart = $timeFmt->format($dtDate);
                if ($datePart !== false && $datePart !== '' && $timePart !== false && $timePart !== '') {
                    $initialDateTimeLabel = $datePart . ', ' . $timePart;
                }
            }
        } catch (\Throwable $e) {
            $initialDateTimeLabel = $value;
        }
    }

    $ariaLabel = $attributes->get('aria-label');
    $ariaLabelledby = $attributes->get('aria-labelledby');
    $ariaDescribedby = $attributes->get('aria-describedby');
    $rootAttributes = $attributes->except(['aria-label', 'aria-labelledby', 'aria-describedby']);

    $options = [
        'value' => $value,
        'placeholder' => $placeholder,
        'min' => $min,
        'max' => $max,
        'disabled' => $disabled,
        'required' => $required,
        'invalid' => $invalid,
        'clearable' => $clearable,
        'hour12' => $hour12,
        'minuteStep' => $minuteStep,
        'defaultTime' => $defaultTime,
        'defaultNow' => $defaultNow,
        'timezone' => $timezone,
        'locale' => $locale,
        'format' => $format,
        'disabledDates' => array_values($calendarDisabled),
        'disabledTimes' => array_values($disabledTimes),
        'describedBy' => (string) $ariaDescribedby,
    ];
@endphp
<div data-slot="date-time-picker"
    data-timezone="{{ $timezone }}"
    data-hour12="{{ $hour12 ? 'true' : 'false' }}"
    data-minute-step="{{ $minuteStep }}"
    x-data="{{ $alpine('uiDateTimePicker', $options) }}"
    x-on:click.outside="if (! isInside($event.target)) close()"
    x-on:pointerdown.outside="if (! isInside($event.target)) close()"
    x-on:keydown="onKeydown($event)"
    x-bind:data-state="open ? 'open' : 'closed'"
    x-bind:data-invalid="isInvalid ? 'true' : 'false'"
    @php $rootAttributes['class'] = $rootClass; @endphp
    {{ $rootAttributes->twMerge(['relative inline-block w-64 text-sm']) }}>
    <button type="button" role="combobox" data-slot="date-time-picker-trigger" x-ref="trigger" @if ($id) id="{{ $id }}" @endif
        aria-haspopup="dialog"
        @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
        @if ($ariaLabelledby) aria-labelledby="{{ $ariaLabelledby }}" @endif
        x-bind:aria-expanded="open ? 'true' : 'false'"
        x-bind:aria-controls="panelId"
        @if ($required) aria-required="true" @endif
        @if ($invalid) aria-invalid="true" @endif
        x-bind:aria-required="required ? 'true' : null"
        x-bind:aria-invalid="isInvalid ? 'true' : null"
        x-bind:aria-describedby="describedBy ? (requiredError ? describedBy + ' ' + errorId : describedBy) : (requiredError ? errorId : null)"
        x-bind:data-state="open ? 'open' : 'closed'"
        x-bind:title="label || null"
        @disabled($disabled) x-on:click="toggle()" x-on:keydown="onTriggerKeydown($event)"
        {{ $attributes->only('class')->twMerge(['flex h-8 w-full items-center justify-between gap-2 rounded-lg border border-border bg-background px-2.5 '.($clearable ? 'pe-14' : 'pe-8').' text-left text-sm font-medium whitespace-nowrap transition-all outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-3 aria-invalid:ring-destructive/20 dark:aria-invalid:border-destructive/50 dark:aria-invalid:ring-destructive/40']) }}>
        <span data-slot="date-time-picker-value" x-text="label || placeholder" x-bind:class="label ? '' : 'text-muted-foreground'" class="truncate">{{ $initialDateTimeLabel }}</span>
    </button>
    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center gap-1 pr-2.5">
        <button type="button" data-slot="date-time-picker-clear" {{ ($value && $clearable && !$disabled) ? '' : 'hidden' }} x-bind:hidden="!canClear"
            x-bind:aria-label="labels.clearValue" x-bind:title="labels.clearValue"
            x-on:click="clear()"
            class="pointer-events-auto inline-flex size-5 items-center justify-center rounded-md text-muted-foreground transition-colors outline-none hover:bg-muted hover:text-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">
            <x-ui::icon name="x" class="size-3.5" />
        </button>
        <x-ui::icon name="calendar-clock" class="size-4 shrink-0 text-muted-foreground" />
    </div>
    <p data-slot="date-time-picker-error" role="alert" x-show="requiredError" x-cloak
        x-bind:id="errorId" x-text="requiredError ? labels.required : ''"
        class="mt-1.5 text-sm leading-normal text-destructive"></p>
    <span data-slot="date-time-picker-live" class="sr-only" role="status" aria-live="polite" aria-atomic="true" x-text="announcement"></span>
    <div data-slot="date-time-picker-content" role="dialog" x-ref="menu" x-data="{}" x-show="open" x-cloak
        x-bind:id="panelId"
        x-bind:aria-label="labels.dialog"
        x-bind:data-state="open ? 'open' : 'closed'"
        x-on:keydown="onKeydown($event)" x-on:ui-calendar-change="onCalendarPick($event)"
        class="fixed z-50 w-[15.5rem] max-w-[calc(100vw-1rem)] overflow-hidden rounded-lg border border-border bg-popover p-0 text-popover-foreground shadow-md outline-hidden duration-100 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 motion-reduce:animate-none sm:w-auto">
        <div class="flex max-sm:flex-col sm:flex-row">
            <div data-slot="date-time-picker-calendar" class="w-full min-w-0 sm:w-auto">
                <x-ui::calendar :value="$initialDate" :min="$minDate" :max="$maxDate" :disabled="$calendarDisabled"
                    :locale="$locale" :week-starts-on="$weekStartsOn" :show-outside-days="$showOutsideDays"
                    class="w-full border-0 bg-transparent sm:w-fit" />
            </div>
            <div data-slot="date-time-picker-time" class="flex min-w-0 flex-col gap-2 border-t border-border p-2.5 max-sm:w-full sm:w-[10rem] sm:border-t-0 sm:border-l">
                <div class="flex h-5 items-center justify-between gap-2">
                    <span class="text-xs font-medium text-muted-foreground" x-text="labels.time">Time</span>
                    <span x-show="timezoneLabel" class="truncate text-[0.7rem] text-muted-foreground/80" x-bind:title="timezoneLabel" x-text="timezoneLabel"></span>
                </div>
                <div class="flex min-h-0 flex-1 gap-1.5">
                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                        <span class="px-1.5 text-[0.7rem] font-medium tracking-wide text-muted-foreground uppercase" x-text="labels.hours">Hours</span>
                        <div data-slot="date-time-picker-hours" role="listbox" tabindex="-1" x-ref="hourList" x-bind:aria-label="labels.hours"
                            class="h-[9rem] overflow-y-auto rounded-md border border-border/70 bg-background p-1 sm:h-[10.5rem]">
                            <template x-for="opt in hourOptions" :key="opt.value">
                                <button type="button" role="option" data-slot="date-time-picker-hour"
                                    x-bind:data-value="opt.value"
                                    x-bind:data-selected="opt.selected ? 'true' : 'false'"
                                    x-bind:aria-selected="opt.selected ? 'true' : 'false'"
                                    x-bind:disabled="opt.disabled"
                                    x-bind:tabindex="opt.tabindex"
                                    x-on:click="selectHour(opt.value)"
                                    x-on:keydown="onOptionKeydown($event, 'hour', opt)"
                                    x-text="opt.label"
                                    class="flex h-7 w-full items-center justify-center rounded-sm text-sm tabular-nums transition-colors outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-40"
                                    x-bind:class="opt.selected ? 'bg-primary text-primary-foreground hover:bg-primary' : ''"></button>
                            </template>
                        </div>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                        <span class="px-1.5 text-[0.7rem] font-medium tracking-wide text-muted-foreground uppercase" x-text="labels.minutes">Minutes</span>
                        <div data-slot="date-time-picker-minutes" role="listbox" tabindex="-1" x-ref="minuteList" x-bind:aria-label="labels.minutes"
                            class="h-[9rem] overflow-y-auto rounded-md border border-border/70 bg-background p-1 sm:h-[10.5rem]">
                            <template x-for="opt in minuteOptions" :key="opt.value">
                                <button type="button" role="option" data-slot="date-time-picker-minute"
                                    x-bind:data-value="opt.value"
                                    x-bind:data-selected="opt.selected ? 'true' : 'false'"
                                    x-bind:aria-selected="opt.selected ? 'true' : 'false'"
                                    x-bind:disabled="opt.disabled"
                                    x-bind:tabindex="opt.tabindex"
                                    x-on:click="selectMinute(opt.value)"
                                    x-on:keydown="onOptionKeydown($event, 'minute', opt)"
                                    x-text="opt.label"
                                    class="flex h-7 w-full items-center justify-center rounded-sm text-sm tabular-nums transition-colors outline-none select-none hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-40"
                                    x-bind:class="opt.selected ? 'bg-primary text-primary-foreground hover:bg-primary' : ''"></button>
                            </template>
                        </div>
                    </div>
                </div>
                <div x-show="hour12" x-cloak class="grid grid-cols-2 gap-0.5 rounded-lg bg-muted p-[0.1875rem]" role="group" x-bind:aria-label="labels.period">
                    <button type="button" data-slot="date-time-picker-period"
                        x-bind:data-selected="period === 'am' ? 'true' : 'false'"
                        x-bind:aria-pressed="period === 'am' ? 'true' : 'false'"
                        x-bind:disabled="! periodAvailable('am')"
                        x-on:click="setPeriod('am')" x-text="periodLabels.am"
                        class="inline-flex h-7 items-center justify-center rounded-md px-2 text-xs font-medium transition-colors outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-40"
                        x-bind:class="period === 'am' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground'"></button>
                    <button type="button" data-slot="date-time-picker-period"
                        x-bind:data-selected="period === 'pm' ? 'true' : 'false'"
                        x-bind:aria-pressed="period === 'pm' ? 'true' : 'false'"
                        x-bind:disabled="! periodAvailable('pm')"
                        x-on:click="setPeriod('pm')" x-text="periodLabels.pm"
                        class="inline-flex h-7 items-center justify-center rounded-md px-2 text-xs font-medium transition-colors outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-40"
                        x-bind:class="period === 'pm' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground'"></button>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2 border-t border-border p-2">
            <x-ui::button variant="ghost" size="sm" type="button" x-show="canClear" x-cloak x-on:click="clear()">
                <span x-text="labels.clear">Clear</span>
            </x-ui::button>
            <x-ui::button size="sm" type="button" class="ms-auto" x-on:click="close(true)">
                <span x-text="labels.done">Done</span>
            </x-ui::button>
        </div>
    </div>
    @if ($name)
        <input type="hidden" data-slot="date-time-picker-input" name="{{ $name }}" value="{{ $value }}" x-bind:value="value" @disabled($disabled) />
    @endif
</div>
