import { createFloatingLayer } from '../floating.js';

// Time Picker: standalone time-only selection. The canonical value is local
// wall time in 24-hour format ("HH:mm"), independent of the display locale
// and 12/24-hour presentation.

function pad(value) {
  return String(value).padStart(2, '0');
}

function normalizeTime(raw) {
  const match = String(raw ?? '').trim().match(/^(\d{1,2}):(\d{2})$/);
  if (!match) return '';
  const hour = Number(match[1]);
  const minute = Number(match[2]);
  if (hour > 23 || minute > 59) return '';
  return `${pad(hour)}:${pad(minute)}`;
}

function getNowTime(timeZone) {
  if (timeZone) {
    try {
      const formatter = new Intl.DateTimeFormat('en-GB', {
        timeZone,
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
      });
      const parts = {};
      formatter.formatToParts(new Date()).forEach((part) => {
        if (part.type !== 'literal') parts[part.type] = part.value;
      });
      if (parts.hour && parts.minute) return `${parts.hour}:${parts.minute}`;
    } catch {
      // Fall back to the browser timezone when the IANA name is invalid.
    }
  }
  const now = new Date();
  return `${pad(now.getHours())}:${pad(now.getMinutes())}`;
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
      dialog: 'Выберите время',
      time: 'Время',
      hours: 'Часы',
      minutes: 'Минуты',
      period: 'До или после полудня',
      done: 'Готово',
      clear: 'Очистить',
      clearValue: 'Очистить значение',
      required: 'Выберите время',
      selected: 'Выбрано время',
      cleared: 'Значение очищено',
    };
  }
  return {
    dialog: 'Choose time',
    time: 'Time',
    hours: 'Hours',
    minutes: 'Minutes',
    period: 'AM or PM',
    done: 'Done',
    clear: 'Clear',
    clearValue: 'Clear value',
    required: 'Choose a time',
    selected: 'Selected time',
    cleared: 'Value cleared',
  };
}

function formatTimeLabel(value, settings) {
  const time = normalizeTime(value);
  if (!time) return '';
  const [hour, minute] = time.split(':').map(Number);
  const utc = new Date(Date.UTC(2024, 0, 1, hour, minute));
  try {
    return new Intl.DateTimeFormat(settings.locale, {
      hour: settings.hour12 ? 'numeric' : '2-digit',
      minute: '2-digit',
      hourCycle: settings.hour12 ? 'h12' : 'h23',
      timeZone: 'UTC',
    }).format(utc);
  } catch {
    return time;
  }
}

export function registerTimePicker(Alpine) {
  Alpine.data('uiTimePicker', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let panelEl = null;
    let layer = null;
    let formEl = null;
    let onFormSubmit = null;
    let onDocumentFocusIn = null;
    let focusFrame = null;

    return {
      idPrefix: 'time-picker',
      panelId: null,
      errorId: null,
      open: false,
      value: '',
      announcement: '',
      lastAnnounced: '',
      describedBy: options.describedBy || '',
      pendingTime: '00:00',
      placeholder: options.placeholder || 'Pick time',
      disabled: !!options.disabled,
      required: !!options.required,
      invalidProp: !!options.invalid,
      clearable: options.clearable !== false,
      hour12: !!options.hour12,
      minuteStep: 1,
      defaultNow: !!options.defaultNow,
      timezone: options.timezone || '',
      locale: options.locale || '',
      minValue: '',
      maxValue: '',
      disabledTimes: [],
      requiredError: false,
      labels: buildLabels(''),
      periodLabels: { am: 'AM', pm: 'PM' },

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="time-picker-trigger"]');
        panelEl = rootEl.querySelector('[data-slot="time-picker-content"]');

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
        this.minValue = normalizeTime(options.min);
        this.maxValue = normalizeTime(options.max);
        this.disabledTimes = Array.isArray(options.disabledTimes)
          ? options.disabledTimes.map(normalizeTime).filter(Boolean)
          : [];

        this.panelId = this.$id('time-picker-panel');
        this.errorId = this.$id('time-picker-error');

        layer = createFloatingLayer({
          panel: () => panelEl,
          anchor: () => triggerEl,
          side: 'bottom',
          align: 'start',
          sideOffset: 0.375,
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });

        const initial = normalizeTime(options.value);
        if (initial) {
          this.value = initial;
          this.pendingTime = initial;
        } else {
          const first = this.firstEnabledTime();
          this.pendingTime = first || '00:00';
          if (this.defaultNow) this.applyNow();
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

      get timeValue() {
        return normalizeTime(this.value) || this.pendingTime || '00:00';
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
        return formatTimeLabel(this.value, {
          locale: this.locale,
          hour12: this.hour12,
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
          const enabled = this.minuteValues.some((minute) => this.isTimeEnabled(option.value, minute));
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
          const enabled = this.isTimeEnabled(hour, minute);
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

      isTimeEnabled(hour, minute) {
        const time = `${pad(hour)}:${pad(minute)}`;
        if (this.disabledTimes.includes(time)) return false;
        if (this.minValue && time < this.minValue) return false;
        if (this.maxValue && time > this.maxValue) return false;
        return true;
      },

      resolveTime(preferredHour, preferredMinute) {
        const minutes = this.minuteValues;
        if (minutes.includes(preferredMinute) && this.isTimeEnabled(preferredHour, preferredMinute)) {
          return { hour: preferredHour, minute: preferredMinute };
        }
        const sameHourMinute = minutes.find((minute) => this.isTimeEnabled(preferredHour, minute));
        if (sameHourMinute !== undefined) {
          return { hour: preferredHour, minute: sameHourMinute };
        }
        for (let hour = 0; hour < 24; hour++) {
          const minute = minutes.find((item) => this.isTimeEnabled(hour, item));
          if (minute !== undefined) return { hour, minute };
        }
        return null;
      },

      firstEnabledTime() {
        const minutes = this.minuteValues;
        for (let hour = 0; hour < 24; hour++) {
          const minute = minutes.find((item) => this.isTimeEnabled(hour, item));
          if (minute !== undefined) return `${pad(hour)}:${pad(minute)}`;
        }
        return '';
      },

      firstEnabledAtOrAfter(bound) {
        const minutes = this.minuteValues;
        for (let hour = 0; hour < 24; hour++) {
          for (const minute of minutes) {
            const time = `${pad(hour)}:${pad(minute)}`;
            if (time >= bound && this.isTimeEnabled(hour, minute)) {
              return { hour, minute };
            }
          }
        }
        return null;
      },

      lastEnabledAtOrBefore(bound) {
        const minutes = [...this.minuteValues].reverse();
        for (let hour = 23; hour >= 0; hour--) {
          for (const minute of minutes) {
            const time = `${pad(hour)}:${pad(minute)}`;
            if (time <= bound && this.isTimeEnabled(hour, minute)) {
              return { hour, minute };
            }
          }
        }
        return null;
      },

      periodAvailable(period) {
        for (let hour = 0; hour < 24; hour++) {
          if ((hour < 12 ? 'am' : 'pm') !== period) continue;
          if (this.minuteValues.some((minute) => this.isTimeEnabled(hour, minute))) {
            return true;
          }
        }
        return false;
      },

      applyNow() {
        const raw = getNowTime(this.timezone);
        const [hour, minute] = raw.split(':').map(Number);
        const minutes = this.minuteValues;
        const snappedMinute = [...minutes].reverse().find((item) => item <= minute) ?? minutes[0];
        const snapped = `${pad(hour)}:${pad(snappedMinute)}`;

        let resolved = null;
        if (this.minValue && snapped < this.minValue) {
          resolved = this.firstEnabledAtOrAfter(this.minValue);
        } else if (this.maxValue && snapped > this.maxValue) {
          resolved = this.lastEnabledAtOrBefore(this.maxValue);
        } else {
          resolved = this.resolveTime(hour, snappedMinute);
        }
        if (!resolved) resolved = this.resolveTime(hour, snappedMinute);
        if (!resolved) {
          const first = this.firstEnabledTime();
          if (first) {
            const [h, m] = first.split(':').map(Number);
            resolved = { hour: h, minute: m };
          }
        }
        if (resolved) {
          const next = `${pad(resolved.hour)}:${pad(resolved.minute)}`;
          this.value = next;
          this.pendingTime = next;
        }
      },

      emitChange() {
        const time = normalizeTime(this.value);
        if (time !== this.lastAnnounced) {
          this.lastAnnounced = time;
          this.announcement = time ? `${this.labels.selected}: ${this.label}` : this.labels.cleared;
        }
        rootEl?.dispatchEvent(new CustomEvent('ui-time-picker-change', {
          detail: {
            value: this.value,
            hour: time ? Number(time.slice(0, 2)) : null,
            minute: time ? Number(time.slice(3, 5)) : null,
            timezone: this.eventTimezone,
          },
          bubbles: true,
          composed: true,
          cancelable: true,
        }));
      },

      isInside(target) {
        return rootEl?.contains(target) || panelEl?.contains(target);
      },

      toggle() {
        if (this.disabled) return;
        if (this.open) this.close(true);
        else this.openPanel();
      },

      openPanel() {
        if (this.disabled || this.open) return;
        if (!this.value) {
          this.pendingTime = this.firstEnabledTime() || '00:00';
        } else {
          this.pendingTime = this.value;
        }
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
            this.focusSelectedHour();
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
        return panelEl?.querySelector('[data-slot="time-picker-hours"]') ?? null;
      },

      minuteListEl() {
        return panelEl?.querySelector('[data-slot="time-picker-minutes"]') ?? null;
      },

      focusSelectedHour() {
        const list = this.hourListEl();
        if (!list) return;
        const hour = list.querySelector('[tabindex="0"]:not([disabled])')
          ?? list.querySelector('button:not([disabled])');
        hour?.focus({ preventScroll: true });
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

      commitTime(hour, minute) {
        const resolved = this.resolveTime(hour, minute);
        if (!resolved) return false;
        const nextTime = `${pad(resolved.hour)}:${pad(resolved.minute)}`;
        this.pendingTime = nextTime;
        if (nextTime === this.value) return true;
        this.value = nextTime;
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
        const hadValue = !!this.value;
        this.value = '';
        this.pendingTime = this.firstEnabledTime() || '00:00';
        this.requiredError = false;
        if (hadValue) this.emitChange();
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
