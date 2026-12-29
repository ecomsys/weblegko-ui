import { createFloatingLayer } from '../floating.js';

// Date Time Picker: combined calendar and time selection with a single
// canonical value in local ISO format (YYYY-MM-DDTHH:mm, 24-hour clock).

function pad(value) {
  return String(value).padStart(2, '0');
}

function parseLocalValue(raw) {
  if (!raw) return null;
  const match = String(raw).trim().match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2}))?/);
  if (!match) return null;
  const year = Number(match[1]);
  const month = Number(match[2]);
  const day = Number(match[3]);
  if (month < 1 || month > 12 || day < 1 || day > 31) return null;
  const check = new Date(Date.UTC(year, month - 1, day));
  if (check.getUTCFullYear() !== year || check.getUTCMonth() !== month - 1 || check.getUTCDate() !== day) return null;
  const hour = match[4] !== undefined ? Math.min(23, Math.max(0, Number(match[4]))) : 0;
  const minute = match[5] !== undefined ? Math.min(59, Math.max(0, Number(match[5]))) : 0;
  const date = `${match[1]}-${match[2]}-${match[3]}`;
  return {
    date,
    time: `${pad(hour)}:${pad(minute)}`,
    year,
    month,
    day,
    hour,
    minute,
    hasTime: match[4] !== undefined,
  };
}

function normalizeBounds(raw, endOfDay) {
  if (!raw) return '';
  const match = String(raw).trim().match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2}))?/);
  if (!match) return '';
  const parsed = parseLocalValue(raw);
  if (!parsed) return '';
  const time = match[4] !== undefined ? parsed.time : (endOfDay ? '23:59' : '00:00');
  return `${parsed.date}T${time}`;
}

function normalizeDisabledTime(raw) {
  const value = String(raw ?? '').trim();
  if (!value) return '';
  if (value.includes('T') || value.includes(' ')) {
    return normalizeBounds(value, false);
  }
  const match = value.match(/^(\d{1,2}):(\d{2})/);
  if (!match) return '';
  const hour = Math.min(23, Math.max(0, Number(match[1])));
  const minute = Math.min(59, Math.max(0, Number(match[2])));
  return `${pad(hour)}:${pad(minute)}`;
}

function getNowParts(timeZone) {
  if (timeZone) {
    try {
      const formatter = new Intl.DateTimeFormat('en-GB', {
        timeZone,
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
      });
      const parts = {};
      formatter.formatToParts(new Date()).forEach((part) => {
        if (part.type !== 'literal') parts[part.type] = part.value;
      });
      if (parts.year && parts.month && parts.day && parts.hour && parts.minute) {
        return {
          date: `${parts.year}-${parts.month}-${parts.day}`,
          time: `${parts.hour}:${parts.minute}`,
        };
      }
    } catch {
      // Fall back to the browser timezone when the IANA name is invalid.
    }
  }
  const now = new Date();
  return {
    date: `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`,
    time: `${pad(now.getHours())}:${pad(now.getMinutes())}`,
  };
}

function timezoneName(timeZone, locale) {
  if (!timeZone) return '';
  try {
    const formatter = new Intl.DateTimeFormat(locale || 'en-US', {
      timeZone,
      timeZoneName: 'short',
    });
    const part = formatter.formatToParts(new Date()).find((item) => item.type === 'timeZoneName');
    return part?.value || timeZone;
  } catch {
    return timeZone;
  }
}

function resolvedTimezone(timeZone) {
  if (timeZone) return timeZone;
  try {
    return Intl.DateTimeFormat().resolvedOptions().timeZone || '';
  } catch {
    return '';
  }
}

function wallTimeToUtcIso(date, time, timeZone) {
  const [year, month, day] = date.split('-').map(Number);
  const [hour, minute] = time.split(':').map(Number);
  const guess = Date.UTC(year, month - 1, day, hour, minute, 0);
  if (!timeZone) return new Date(guess).toISOString();
  try {
    const formatter = new Intl.DateTimeFormat('en-GB', {
      timeZone,
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hourCycle: 'h23',
    });
    const offsetAt = (timestamp) => {
      const parts = {};
      formatter.formatToParts(new Date(timestamp)).forEach((part) => {
        if (part.type !== 'literal') parts[part.type] = part.value;
      });
      const asUtc = Date.UTC(
        Number(parts.year),
        Number(parts.month) - 1,
        Number(parts.day),
        Number(parts.hour),
        Number(parts.minute),
        Number(parts.second),
      );
      return asUtc - timestamp;
    };
    let timestamp = guess - offsetAt(guess);
    timestamp = guess - offsetAt(timestamp);
    return new Date(timestamp).toISOString();
  } catch {
    return new Date(guess).toISOString();
  }
}

function periodLabels(locale) {
  const read = (hour, fallback) => {
    try {
      const formatter = new Intl.DateTimeFormat(locale || 'en-US', {
        hour: 'numeric',
        hour12: true,
      });
      const part = formatter.formatToParts(new Date(2024, 0, 1, hour)).find((item) => item.type === 'dayPeriod');
      return (part?.value || fallback).toUpperCase();
    } catch {
      return fallback;
    }
  };
  return { am: read(9, 'AM'), pm: read(21, 'PM') };
}

function buildLabels(locale) {
  const lang = String(locale || '').toLowerCase();
  if (lang.startsWith('ru')) {
    return {
      dialog: 'Выберите дату и время',
      time: 'Время',
      hours: 'Часы',
      minutes: 'Минуты',
      period: 'До или после полудня',
      done: 'Готово',
      clear: 'Очистить',
      clearValue: 'Очистить значение',
      required: 'Выберите дату и время',
      selected: 'Выбраны дата и время',
      cleared: 'Значение очищено',
    };
  }
  return {
    dialog: 'Choose date and time',
    time: 'Time',
    hours: 'Hours',
    minutes: 'Minutes',
    period: 'AM or PM',
    done: 'Done',
    clear: 'Clear',
    clearValue: 'Clear value',
    required: 'Choose a date and time',
    selected: 'Selected date and time',
    cleared: 'Value cleared',
  };
}

function formatDateTimeLabel(value, settings) {
  const parsed = parseLocalValue(value);
  if (!parsed) return '';
  const { locale, hour12, format, period } = settings;
  const utc = new Date(Date.UTC(parsed.year, parsed.month - 1, parsed.day, parsed.hour, parsed.minute));
  const formatter = (options) => new Intl.DateTimeFormat(locale, { ...options, timeZone: 'UTC' });

  if (!format) {
    try {
      return formatter({
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: hour12 ? 'numeric' : '2-digit',
        minute: '2-digit',
        hourCycle: hour12 ? 'h12' : 'h23',
      }).format(utc);
    } catch {
      return `${parsed.date} ${parsed.time}`;
    }
  }

  let monthLong = '';
  let monthShort = '';
  let weekdayLong = '';
  let weekdayShort = '';
  try {
    monthLong = formatter({ month: 'long' }).format(utc);
    monthShort = formatter({ month: 'short' }).format(utc);
    weekdayLong = formatter({ weekday: 'long' }).format(utc);
    weekdayShort = formatter({ weekday: 'short' }).format(utc);
  } catch {
    monthLong = String(parsed.month);
    monthShort = String(parsed.month);
    weekdayLong = '';
    weekdayShort = '';
  }

  const hour12Value = parsed.hour % 12 || 12;
  const tokens = {
    YYYY: String(parsed.year),
    YY: String(parsed.year).slice(-2),
    MMMM: monthLong,
    MMM: monthShort,
    MM: pad(parsed.month),
    M: String(parsed.month),
    DD: pad(parsed.day),
    D: String(parsed.day),
    dddd: weekdayLong,
    ddd: weekdayShort,
    HH: pad(parsed.hour),
    H: String(parsed.hour),
    hh: pad(hour12Value),
    h: String(hour12Value),
    mm: pad(parsed.minute),
    m: String(parsed.minute),
    A: parsed.hour < 12 ? period.am : period.pm,
    a: (parsed.hour < 12 ? period.am : period.pm).toLowerCase(),
  };

  // Bracketed text stays literal: [at] is not parsed as tokens.
  return String(format)
    .split(/(\[[^\]]*\])/g)
    .map((chunk) => {
      if (!chunk) return '';
      if (chunk.startsWith('[') && chunk.endsWith(']')) return chunk.slice(1, -1);
      return chunk.replace(/YYYY|YY|MMMM|MMM|MM|M|DD|D|dddd|ddd|HH|H|hh|h|mm|m|A|a/g, (token) => tokens[token] ?? token);
    })
    .join('');
}

function snapTime(raw, step) {
  const match = String(raw || '').trim().match(/^(\d{1,2}):(\d{2})/);
  const hour = match ? Math.min(23, Math.max(0, Number(match[1]))) : 0;
  let minute = match ? Math.min(59, Math.max(0, Number(match[2]))) : 0;
  const values = [];
  for (let value = 0; value < 60; value += step) values.push(value);
  if (!values.includes(minute)) {
    const lower = values.filter((value) => value <= minute).pop();
    minute = lower !== undefined ? lower : values[0];
  }
  return { hour, minute };
}

export function registerDateTimePicker(Alpine) {
  Alpine.data('uiDateTimePicker', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let panelEl = null;
    let calendarEl = null;
    let layer = null;
    let formEl = null;
    let onFormSubmit = null;
    let onDocumentFocusIn = null;
    let focusFrame = null;

    return {
      idPrefix: 'date-time-picker',
      panelId: null,
      errorId: null,
      open: false,
      value: '',
      announcement: '',
      lastAnnounced: '',
      describedBy: options.describedBy || '',
      pendingTime: '00:00',
      placeholder: options.placeholder || 'Pick date and time',
      disabled: !!options.disabled,
      required: !!options.required,
      invalidProp: !!options.invalid,
      clearable: options.clearable !== false,
      hour12: !!options.hour12,
      minuteStep: 1,
      defaultTime: options.defaultTime ?? '00:00',
      defaultNow: !!options.defaultNow,
      timezone: options.timezone || '',
      locale: options.locale || '',
      format: options.format || '',
      minValue: '',
      maxValue: '',
      minDate: '',
      maxDate: '',
      disabledDates: [],
      disabledTimes: [],
      requiredError: false,
      labels: buildLabels(''),
      periodLabels: { am: 'AM', pm: 'PM' },

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="date-time-picker-trigger"]');
        panelEl = rootEl.querySelector('[data-slot="date-time-picker-content"]');
        calendarEl = panelEl?.querySelector('[data-slot="calendar"]');

        this.minuteStep = Math.min(60, Math.max(1, parseInt(options.minuteStep, 10) || 1));
        this.locale = options.locale || (typeof document !== 'undefined' ? document.documentElement?.lang : '') || 'en-US';
        if (triggerEl
          && !triggerEl.hasAttribute('aria-label')
          && !triggerEl.hasAttribute('aria-labelledby')
          && !(triggerEl.labels && triggerEl.labels.length)) {
          triggerEl.setAttribute('aria-label', this.placeholder || this.labels.time);
        }
        this.labels = buildLabels(this.locale);
        this.periodLabels = periodLabels(this.locale);
        this.minValue = normalizeBounds(options.min, false);
        this.maxValue = normalizeBounds(options.max, true);
        this.minDate = this.minValue ? this.minValue.slice(0, 10) : '';
        this.maxDate = this.maxValue ? this.maxValue.slice(0, 10) : '';
        this.disabledDates = Array.isArray(options.disabledDates)
          ? options.disabledDates.map((item) => String(item).trim().slice(0, 10)).filter(Boolean)
          : [];
        this.disabledTimes = Array.isArray(options.disabledTimes)
          ? options.disabledTimes.map(normalizeDisabledTime).filter(Boolean)
          : [];

        this.panelId = this.$id('date-time-picker-panel');
        this.errorId = this.$id('date-time-picker-error');

        layer = createFloatingLayer({
          panel: () => panelEl,
          anchor: () => triggerEl,
          side: 'bottom',
          align: 'start',
          sideOffset: 0.375,
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });

        const parsed = parseLocalValue(options.value);
        if (parsed) {
          this.value = `${parsed.date}T${parsed.time}`;
          this.pendingTime = parsed.time;
        } else {
          const snapped = snapTime(this.defaultTime, this.minuteStep);
          this.pendingTime = `${pad(snapped.hour)}:${pad(snapped.minute)}`;
          if (this.defaultNow) {
            this.applyNow();
          }
        }

        if (this.required) {
          formEl = rootEl.closest('form');
          if (formEl) {
            onFormSubmit = (event) => {
              if (this.disabled || this.value) return;
              event.preventDefault();
              event.stopImmediatePropagation();
              this.requiredError = true;
              this.$nextTick(() => triggerEl?.focus());
            };
            formEl.addEventListener('submit', onFormSubmit, true);
          }
        }

        this.lastAnnounced = this.value;
        this.$nextTick(() => this.syncCalendar());
      },

      destroy() {
        if (focusFrame !== null) {
          cancelAnimationFrame(focusFrame);
          focusFrame = null;
        }
        if (onDocumentFocusIn) {
          document.removeEventListener('focusin', onDocumentFocusIn, true);
          onDocumentFocusIn = null;
        }
        layer?.destroy();
        if (formEl && onFormSubmit) {
          formEl.removeEventListener('submit', onFormSubmit, true);
        }
      },

      get isInvalid() {
        return this.invalidProp || this.requiredError;
      },

      get canClear() {
        return this.clearable && !this.disabled && !!this.value;
      },

      get activeDate() {
        const parsed = parseLocalValue(this.value);
        return parsed ? parsed.date : '';
      },

      get timeValue() {
        const parsed = parseLocalValue(this.value);
        return parsed ? parsed.time : this.pendingTime;
      },

      get currentHour() {
        return Number(this.timeValue.slice(0, 2));
      },

      get currentMinute() {
        return Number(this.timeValue.slice(3, 5));
      },

      get period() {
        return this.currentHour < 12 ? 'am' : 'pm';
      },

      get label() {
        return formatDateTimeLabel(this.value, {
          locale: this.locale,
          hour12: this.hour12,
          format: this.format,
          period: this.periodLabels,
        });
      },

      get timezoneLabel() {
        return this.timezone ? timezoneName(this.timezone, this.locale) : '';
      },

      get eventTimezone() {
        return resolvedTimezone(this.timezone);
      },

      get minuteValues() {
        const values = [];
        for (let minute = 0; minute < 60; minute += this.minuteStep) values.push(minute);
        return values;
      },

      get hourOptions() {
        const selectedHour = this.currentHour;
        const base = this.hour12
          ? [12, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11].map((display) => ({
            value: this.from12Hour(display, this.period),
            label: pad(display),
          }))
          : Array.from({ length: 24 }, (_, hour) => ({ value: hour, label: pad(hour) }));

        const optionsList = base.map((option) => {
          const enabled = this.minuteValues.some((minute) => this.isTimeEnabled(this.activeDate, option.value, minute));
          return {
            ...option,
            selected: option.value === selectedHour,
            disabled: !enabled,
          };
        });
        const selected = optionsList.find((option) => option.selected && !option.disabled);
        const tabbable = selected || optionsList.find((option) => !option.disabled);
        return optionsList.map((option) => ({
          ...option,
          tabindex: tabbable && option === tabbable ? 0 : -1,
        }));
      },

      get minuteOptions() {
        const selectedMinute = this.currentMinute;
        const hour = this.currentHour;
        const optionsList = this.minuteValues.map((minute) => {
          const enabled = this.isTimeEnabled(this.activeDate, hour, minute);
          return {
            value: minute,
            label: pad(minute),
            selected: minute === selectedMinute,
            disabled: !enabled,
          };
        });
        const selected = optionsList.find((option) => option.selected && !option.disabled);
        const tabbable = selected || optionsList.find((option) => !option.disabled);
        return optionsList.map((option) => ({
          ...option,
          tabindex: tabbable && option === tabbable ? 0 : -1,
        }));
      },

      from12Hour(displayHour, period) {
        const hour = ((Number(displayHour) % 12) + 12) % 12;
        return period === 'pm' ? hour + 12 : hour;
      },

      isDateDisabled(date) {
        if (!date) return false;
        if (this.minDate && date < this.minDate) return true;
        if (this.maxDate && date > this.maxDate) return true;
        return this.disabledDates.includes(date);
      },

      isTimeEnabled(date, hour, minute) {
        const time = `${pad(hour)}:${pad(minute)}`;
        if (this.disabledTimes.includes(time)) return false;
        if (!date) return true;
        if (this.isDateDisabled(date)) return false;
        if (this.disabledTimes.includes(`${date}T${time}`)) return false;
        const candidate = `${date}T${time}`;
        if (this.minValue && candidate < this.minValue) return false;
        if (this.maxValue && candidate > this.maxValue) return false;
        return true;
      },

      resolveTimeForDate(date, preferredHour, preferredMinute) {
        if (this.isTimeEnabled(date, preferredHour, preferredMinute)) {
          return { hour: preferredHour, minute: preferredMinute };
        }
        const minutes = this.minuteValues;
        const sameHourMinute = minutes.find((minute) => this.isTimeEnabled(date, preferredHour, minute));
        if (sameHourMinute !== undefined) {
          return { hour: preferredHour, minute: sameHourMinute };
        }
        for (let hour = 0; hour < 24; hour++) {
          const minute = minutes.find((item) => this.isTimeEnabled(date, hour, item));
          if (minute !== undefined) return { hour, minute };
        }
        return null;
      },

      periodAvailable(period) {
        for (let hour = 0; hour < 24; hour++) {
          if ((hour < 12 ? 'am' : 'pm') !== period) continue;
          if (this.minuteValues.some((minute) => this.isTimeEnabled(this.activeDate, hour, minute))) {
            return true;
          }
        }
        return false;
      },

      applyNow() {
        const now = getNowParts(this.timezone);
        const snapped = snapTime(now.time, this.minuteStep);
        let date = now.date;
        let hour = snapped.hour;
        let minute = snapped.minute;

        if (this.minDate && date < this.minDate) {
          date = this.minDate;
          const bound = parseLocalValue(this.minValue);
          if (bound) { hour = bound.hour; minute = bound.minute; }
        }
        if (this.maxDate && date > this.maxDate) {
          date = this.maxDate;
          const bound = parseLocalValue(this.maxValue);
          if (bound) { hour = bound.hour; minute = bound.minute; }
        }

        let resolved = null;
        if (!this.isDateDisabled(date)) {
          resolved = this.resolveTimeForDate(date, hour, minute);
        }
        if (!resolved) {
          const stepDate = (isoDate, delta) => {
            const [year, month, day] = isoDate.split('-').map(Number);
            const shifted = new Date(Date.UTC(year, month - 1, day + delta));
            return `${shifted.getUTCFullYear()}-${pad(shifted.getUTCMonth() + 1)}-${pad(shifted.getUTCDate())}`;
          };
          for (let offset = 1; offset <= 370 && !resolved; offset++) {
            for (const delta of [offset, -offset]) {
              const candidate = stepDate(date, delta);
              if (this.isDateDisabled(candidate)) continue;
              resolved = this.resolveTimeForDate(candidate, hour, minute);
              if (resolved) { date = candidate; break; }
            }
          }
        }
        if (resolved) {
          this.value = `${date}T${pad(resolved.hour)}:${pad(resolved.minute)}`;
          this.pendingTime = `${pad(resolved.hour)}:${pad(resolved.minute)}`;
        }
      },

      emitChange() {
        const parsed = parseLocalValue(this.value);
        const canonical = parseLocalValue(this.value) ? this.value : '';
        if (canonical !== this.lastAnnounced) {
          this.lastAnnounced = canonical;
          this.announcement = canonical ? `${this.labels.selected}: ${this.label}` : this.labels.cleared;
        }
        rootEl?.dispatchEvent(new CustomEvent('ui-date-time-picker-change', {
          detail: {
            value: this.value,
            date: parsed ? parsed.date : '',
            time: parsed ? parsed.time : '',
            timezone: this.eventTimezone,
            utc: parsed ? wallTimeToUtcIso(parsed.date, parsed.time, this.eventTimezone) : '',
          },
          bubbles: true,
          composed: true,
          cancelable: true,
        }));
      },

      syncCalendar() {
        if (!calendarEl) return;
        calendarEl.dispatchEvent(new CustomEvent('ui-calendar-set', {
          detail: { value: this.activeDate },
        }));
      },

      isInside(target) {
        return rootEl?.contains(target) || panelEl?.contains(target);
      },

      toggle() {
        if (this.disabled) return;
        if (this.open) this.close();
        else this.openPanel();
      },

      openPanel() {
        if (this.disabled || this.open) return;
        this.open = true;
        if (!onDocumentFocusIn) {
          onDocumentFocusIn = (event) => {
            if (!this.open) return;
            if (this.isInside(event.target)) return;
            this.close();
          };
          document.addEventListener('focusin', onDocumentFocusIn, true);
        }
        this.$nextTick(() => {
          layer?.start();
          let frames = 0;
          const reveal = () => {
            focusFrame = null;
            if (!this.open || !panelEl) return;
            if (panelEl.getClientRects().length === 0 && frames++ < 60) {
              focusFrame = requestAnimationFrame(reveal);
              return;
            }
            this.scrollSelectedIntoView();
            this.focusCalendarDay();
          };
          focusFrame = requestAnimationFrame(reveal);
        });
      },

      close(focusTrigger = false) {
        if (!this.open) return;
        if (focusFrame !== null) {
          cancelAnimationFrame(focusFrame);
          focusFrame = null;
        }
        if (onDocumentFocusIn) {
          document.removeEventListener('focusin', onDocumentFocusIn, true);
          onDocumentFocusIn = null;
        }
        layer?.stop();
        this.open = false;
        if (focusTrigger) triggerEl?.focus({ preventScroll: true });
      },

      hourListEl() {
        return panelEl?.querySelector('[data-slot="date-time-picker-hours"]') ?? null;
      },

      minuteListEl() {
        return panelEl?.querySelector('[data-slot="date-time-picker-minutes"]') ?? null;
      },

      focusCalendarDay() {
        if (!panelEl) return;
        const target = panelEl.querySelector('[data-slot="calendar-day"][tabindex="0"]:not([disabled])')
          ?? panelEl.querySelector('[data-slot="calendar-day"]:not([disabled])')
          ?? this.hourListEl()?.querySelector('button:not([disabled])')
          ?? panelEl.querySelector('button:not([disabled])');
        target?.focus({ preventScroll: true });
      },

      scrollSelectedIntoView() {
        const scrollList = (list) => {
          if (!list) return;
          const selected = list.querySelector('[data-selected="true"]:not([disabled])')
            ?? list.querySelector('button:not([disabled])');
          if (!selected) return;
          const listRect = list.getBoundingClientRect();
          const selectedRect = selected.getBoundingClientRect();
          if (!listRect.height) return;
          list.scrollTop += (selectedRect.top - listRect.top) - (list.clientHeight - selectedRect.height) / 2;
        };
        scrollList(this.hourListEl());
        scrollList(this.minuteListEl());
      },

      onCalendarPick(event) {
        const date = String(event?.detail?.value || '').slice(0, 10);
        if (!date) {
          this.syncCalendar();
          return;
        }
        if (this.isDateDisabled(date)) {
          this.syncCalendar();
          return;
        }
        const time = this.timeValue;
        const hour = Number(time.slice(0, 2));
        const minute = Number(time.slice(3, 5));
        const resolved = this.resolveTimeForDate(date, hour, minute);
        if (!resolved) {
          this.syncCalendar();
          return;
        }
        const nextTime = `${pad(resolved.hour)}:${pad(resolved.minute)}`;
        this.value = `${date}T${nextTime}`;
        this.pendingTime = nextTime;
        this.requiredError = false;
        this.emitChange();
      },

      commitTime(hour, minute) {
        const date = this.activeDate;
        const resolved = this.resolveTimeForDate(date, hour, minute);
        if (!resolved) return false;
        const nextTime = `${pad(resolved.hour)}:${pad(resolved.minute)}`;
        if (!date) {
          this.pendingTime = nextTime;
          return true;
        }
        const next = `${date}T${nextTime}`;
        if (next === this.value) {
          this.pendingTime = nextTime;
          return true;
        }
        this.value = next;
        this.pendingTime = nextTime;
        this.requiredError = false;
        this.emitChange();
        return true;
      },

      selectHour(hour) {
        const hourNumber = Number(hour);
        if (Number.isNaN(hourNumber)) return;
        this.commitTime(hourNumber, this.currentMinute);
      },

      selectMinute(minute) {
        const minuteNumber = Number(minute);
        if (Number.isNaN(minuteNumber)) return;
        this.commitTime(this.currentHour, minuteNumber);
      },

      setPeriod(period) {
        if (!this.hour12 || !this.periodAvailable(period)) return;
        const hour12Value = this.currentHour % 12 || 12;
        this.commitTime(this.from12Hour(hour12Value, period), this.currentMinute);
      },

      focusOption(kind, value) {
        const list = kind === 'hour' ? this.hourListEl() : this.minuteListEl();
        if (!list) return;
        const target = list.querySelector(`[data-value="${value}"]`);
        if (target) {
          target.focus();
          return;
        }
        this.$nextTick(() => {
          list.querySelector(`[data-value="${value}"]`)?.focus();
        });
      },

      focusListTarget(kind) {
        const list = kind === 'hour' ? this.hourListEl() : this.minuteListEl();
        if (!list) return;
        const value = kind === 'hour' ? this.currentHour : this.currentMinute;
        const current = list.querySelector(`[data-value="${value}"]:not([disabled])`);
        const target = current
          ?? list.querySelector('[tabindex="0"]:not([disabled])')
          ?? list.querySelector('button:not([disabled])');
        target?.focus();
      },

      onOptionKeydown(event, kind, option) {
        const optionsList = kind === 'hour' ? this.hourOptions : this.minuteOptions;
        const enabled = optionsList.filter((item) => !item.disabled);
        if (!enabled.length) return;
        const index = enabled.findIndex((item) => item.value === option.value);
        if (index === -1) return;
        let nextIndex = index;
        switch (event.key) {
          case 'ArrowDown':
            nextIndex = Math.min(enabled.length - 1, index + 1);
            break;
          case 'ArrowUp':
            nextIndex = Math.max(0, index - 1);
            break;
          case 'Home':
            nextIndex = 0;
            break;
          case 'End':
            nextIndex = enabled.length - 1;
            break;
          case 'ArrowRight':
            event.preventDefault();
            if (kind === 'hour') this.focusListTarget('minute');
            return;
          case 'ArrowLeft':
            event.preventDefault();
            if (kind === 'minute') this.focusListTarget('hour');
            return;
          default:
            return;
        }
        event.preventDefault();
        const next = enabled[nextIndex];
        if (kind === 'hour') this.selectHour(next.value);
        else this.selectMinute(next.value);
        this.focusOption(kind, next.value);
      },

      clear() {
        if (this.disabled || !this.clearable) return;
        this.value = '';
        const snapped = snapTime(this.defaultTime, this.minuteStep);
        this.pendingTime = `${pad(snapped.hour)}:${pad(snapped.minute)}`;
        this.requiredError = false;
        this.syncCalendar();
        this.emitChange();
        if (this.open) this.close(true);
        else triggerEl?.focus({ preventScroll: true });
      },

      panelFocusables() {
        if (!panelEl) return [];
        const selector = 'button:not([disabled]):not([tabindex="-1"]), a[href]:not([tabindex="-1"]), input:not([disabled]):not([type="hidden"]):not([tabindex="-1"]), select:not([disabled]):not([tabindex="-1"]), textarea:not([disabled]):not([tabindex="-1"]), [tabindex]:not([tabindex="-1"])';
        return Array.from(panelEl.querySelectorAll(selector)).filter((el) => el.getClientRects().length > 0);
      },

      focusAfterRoot() {
        const selector = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
        const candidates = Array.from(document.querySelectorAll(selector)).filter((el) => {
          if (rootEl?.contains(el) || panelEl?.contains(el)) return false;
          if (el.getClientRects().length === 0) return false;
          return !!(rootEl.compareDocumentPosition(el) & Node.DOCUMENT_POSITION_FOLLOWING);
        });
        if (candidates.length) candidates[0].focus();
        else triggerEl?.focus({ preventScroll: true });
      },

      onTriggerKeydown(event) {
        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
          event.preventDefault();
          if (this.open) this.close(true);
          else this.openPanel();
        }
      },

      onKeydown(event) {
        if (event.key === 'Escape' && this.open) {
          event.preventDefault();
          event.stopPropagation();
          this.close(true);
          return;
        }
        if (event.key === 'Tab' && this.open && panelEl?.contains(event.target)) {
          const items = this.panelFocusables();
          if (!items.length) return;
          const first = items[0];
          const last = items[items.length - 1];
          if (event.shiftKey) {
            if (event.target === first || event.target === panelEl) {
              event.preventDefault();
              this.close(true);
            }
            return;
          }
          if (event.target === last) {
            event.preventDefault();
            this.close(false);
            this.focusAfterRoot();
          }
        }
      },
    };
  });
}
