// Calendar: month navigation, date selection, keyboard support.
function pad(n) {
  return String(n).padStart(2, '0');
}

function toIso(year, month, day) {
  return `${year}-${pad(month + 1)}-${pad(day)}`;
}

function parseIso(value) {
  if (!value) return null;
  const match = String(value).match(/^(\d{4})-(\d{2})-(\d{2})/);
  if (!match) return null;
  return { year: Number(match[1]), month: Number(match[2]) - 1, day: Number(match[3]) };
}

function todayParts() {
  const now = new Date();
  return { year: now.getFullYear(), month: now.getMonth(), day: now.getDate() };
}

function cmpIso(a, b) {
  return String(a).localeCompare(String(b));
}

export function registerCalendar(Alpine) {
  Alpine.data('uiCalendar', (options = {}) => ({
    rootEl: null,
    mode: options.mode === 'range' ? 'range' : 'single',
    value: options.value || '',
    rangeStart: options.start || options.rangeStart || '',
    rangeEnd: options.end || options.rangeEnd || '',
    viewYear: 2026,
    viewMonth: 0,
    min: options.min || '',
    max: options.max || '',
    disabledDates: Array.isArray(options.disabled) ? options.disabled.map(String) : [],
    weekStartsOn: Number.isInteger(options.weekStartsOn) ? options.weekStartsOn : 0,
    showOutsideDays: options.showOutsideDays !== false,
    locale: options.locale || '',
    focusedIso: '',

    init() {
      this.rootEl = this.$el;
      const selected = this.mode === 'range' ? parseIso(this.rangeStart) : parseIso(this.value);
      const start = parseIso(options.month ? `${options.month}-01` : null) || selected || todayParts();
      this.viewYear = start.year;
      this.viewMonth = start.month;
      const today = todayParts();
      let focusIso = (this.mode === 'range' ? this.rangeStart : this.value) || toIso(today.year, today.month, today.day);
      const inView = (iso) => {
        const parsed = parseIso(iso);
        return parsed && parsed.year === this.viewYear && parsed.month === this.viewMonth;
      };
      if (!inView(focusIso)) focusIso = toIso(this.viewYear, this.viewMonth, 1);
      this.focusedIso = focusIso;
      this.syncValue();
    },

    get localeTag() {
      return this.locale || (typeof document !== 'undefined' ? document.documentElement?.lang : '') || 'en-US';
    },

    get prevLabel() {
      return String(this.localeTag).toLowerCase().startsWith('ru') ? 'Предыдущий месяц' : 'Go to previous month';
    },

    get nextLabel() {
      return String(this.localeTag).toLowerCase().startsWith('ru') ? 'Следующий месяц' : 'Go to next month';
    },

    get monthLabel() {
      return new Intl.DateTimeFormat(this.localeTag, { month: 'long', year: 'numeric' }).format(
        new Date(this.viewYear, this.viewMonth, 1)
      );
    },

    get weekdayLabels() {
      const labels = [];
      for (let i = 0; i < 7; i++) {
        const day = new Date(2024, 0, 7 + ((this.weekStartsOn + i) % 7));
        labels.push(new Intl.DateTimeFormat(this.localeTag, { weekday: 'short' }).format(day).slice(0, 2));
      }
      return labels;
    },

    get weeks() {
      const first = new Date(this.viewYear, this.viewMonth, 1);
      const offset = (first.getDay() - this.weekStartsOn + 7) % 7;
      const start = new Date(this.viewYear, this.viewMonth, 1 - offset);
      const today = todayParts();
      const weeks = [];

      const lo = this.rangeStart && this.rangeEnd
        ? (cmpIso(this.rangeStart, this.rangeEnd) <= 0 ? this.rangeStart : this.rangeEnd)
        : '';
      const hi = this.rangeStart && this.rangeEnd
        ? (cmpIso(this.rangeStart, this.rangeEnd) >= 0 ? this.rangeStart : this.rangeEnd)
        : '';

      for (let w = 0; w < 6; w++) {
        const days = [];
        for (let d = 0; d < 7; d++) {
          const date = new Date(start.getFullYear(), start.getMonth(), start.getDate() + w * 7 + d);
          const dayIso = toIso(date.getFullYear(), date.getMonth(), date.getDate());
          const rangeStart = this.mode === 'range' && dayIso === this.rangeStart;
          const rangeEnd = this.mode === 'range' && !!this.rangeEnd && dayIso === this.rangeEnd;
          const rangeMiddle = this.mode === 'range' && !!this.rangeStart && !!this.rangeEnd
            && cmpIso(dayIso, lo) > 0 && cmpIso(dayIso, hi) < 0;
          const selected = this.mode === 'single'
            ? dayIso === this.value
            : (rangeStart || rangeEnd);
          days.push({
            iso: dayIso,
            day: date.getDate(),
            outside: date.getMonth() !== this.viewMonth || date.getFullYear() !== this.viewYear,
            today: date.getFullYear() === today.year && date.getMonth() === today.month && date.getDate() === today.day,
            selected,
            rangeStart,
            rangeMiddle,
            rangeEnd,
            disabled: this.isDisabled(dayIso),
            tabindex: dayIso === this.focusedIso ? 0 : -1,
            ariaLabel: new Intl.DateTimeFormat(this.localeTag, {
              weekday: 'long',
              month: 'long',
              day: 'numeric',
              year: 'numeric',
            }).format(date),
          });
        }
        weeks.push(days);
      }
      return weeks;
    },

    syncValue() {
      if (this.mode !== 'range') return;
      if (this.rangeStart && this.rangeEnd) {
        const lo = cmpIso(this.rangeStart, this.rangeEnd) <= 0 ? this.rangeStart : this.rangeEnd;
        const hi = cmpIso(this.rangeStart, this.rangeEnd) >= 0 ? this.rangeStart : this.rangeEnd;
        this.value = `${lo}/${hi}`;
      } else {
        this.value = this.rangeStart || '';
      }
    },

    // Позволяет внешнему компоненту (например, Date Time Picker) менять
    // выбранную дату без пересоздания календаря.
    setValueFromEvent(event) {
      if (this.mode === 'range') return;
      const raw = event?.detail?.value ?? '';
      const next = raw ? String(raw).slice(0, 10) : '';
      this.value = next;
      if (!next) {
        const today = todayParts();
        const todayIso = toIso(today.year, today.month, today.day);
        if (!this.isDisabled(todayIso)) {
          this.focusedIso = todayIso;
          this.viewYear = today.year;
          this.viewMonth = today.month;
        }
        return;
      }
      const parsed = parseIso(next);
      if (!parsed) {
        this.value = '';
        return;
      }
      this.focusedIso = next;
      this.viewYear = parsed.year;
      this.viewMonth = parsed.month;
    },

    isDisabled(dayIso) {
      if (this.min && dayIso < this.min) return true;
      if (this.max && dayIso > this.max) return true;
      return this.disabledDates.includes(dayIso);
    },

    canPrev() {
      if (!this.min) return true;
      const min = parseIso(this.min);
      return this.viewYear > min.year || (this.viewYear === min.year && this.viewMonth > min.month);
    },

    canNext() {
      if (!this.max) return true;
      const max = parseIso(this.max);
      return this.viewYear < max.year || (this.viewYear === max.year && this.viewMonth < max.month);
    },

    prevMonth() {
      this.shiftMonth(-1);
    },

    nextMonth() {
      this.shiftMonth(1);
    },

    shiftMonth(delta) {
      let month = this.viewMonth + delta;
      let year = this.viewYear;
      year += Math.floor(month / 12);
      month = ((month % 12) + 12) % 12;
      this.viewYear = year;
      this.viewMonth = month;
      const prev = parseIso(this.focusedIso);
      const maxDay = new Date(year, month + 1, 0).getDate();
      const day = Math.min(prev?.day ?? 1, maxDay);
      this.focusedIso = toIso(year, month, day);
    },

    select(day) {
      if (day.disabled) return;
      if (this.mode === 'single') {
        this.value = day.iso;
        this.focusedIso = day.iso;
        const parsed = parseIso(day.iso);
        if (parsed && day.outside) {
          this.viewYear = parsed.year;
          this.viewMonth = parsed.month;
        }
        this.$dispatch('ui-calendar-change', { value: this.value });
        this.$nextTick(() => this.focusFocused());
        return;
      }

      // range mode
      if (!this.rangeStart || (this.rangeStart && this.rangeEnd)) {
        this.rangeStart = day.iso;
        this.rangeEnd = '';
      } else {
        if (cmpIso(day.iso, this.rangeStart) < 0) {
          this.rangeEnd = this.rangeStart;
          this.rangeStart = day.iso;
        } else {
          this.rangeEnd = day.iso;
        }
      }
      this.syncValue();
      this.focusedIso = day.iso;
      const parsed = parseIso(day.iso);
      if (parsed && day.outside) {
        this.viewYear = parsed.year;
        this.viewMonth = parsed.month;
      }
      this.$dispatch('ui-calendar-change', { value: this.value, start: this.rangeStart, end: this.rangeEnd });
      this.$nextTick(() => this.focusFocused());
    },

    focusFocused() {
      (this.rootEl ?? this.$el).querySelector(`[data-day="${this.focusedIso}"]`)?.focus();
    },

    weekdayIndex(dayIso) {
      const parsed = parseIso(dayIso);
      return (new Date(parsed.year, parsed.month, parsed.day).getDay() - this.weekStartsOn + 7) % 7;
    },

    onDayKeydown(event, day) {
      let deltaDays = 0;
      let deltaMonth = 0;
      switch (event.key) {
        case 'ArrowLeft': deltaDays = -1; break;
        case 'ArrowRight': deltaDays = 1; break;
        case 'ArrowUp': deltaDays = -7; break;
        case 'ArrowDown': deltaDays = 7; break;
        case 'Home': deltaDays = -this.weekdayIndex(day.iso); break;
        case 'End': deltaDays = 6 - this.weekdayIndex(day.iso); break;
        case 'PageUp': deltaMonth = event.shiftKey ? -12 : -1; break;
        case 'PageDown': deltaMonth = event.shiftKey ? 12 : 1; break;
        case 'Enter':
        case ' ':
          event.preventDefault();
          this.select(day);
          return;
        default:
          return;
      }
      event.preventDefault();
      const parsed = parseIso(day.iso);
      const start = new Date(parsed.year, parsed.month, parsed.day);

      if (deltaMonth) {
        const target = new Date(start.getFullYear(), start.getMonth() + deltaMonth, 1);
        const lastDay = new Date(target.getFullYear(), target.getMonth() + 1, 0).getDate();
        start.setFullYear(target.getFullYear(), target.getMonth(), Math.min(start.getDate(), lastDay));
        const iso = toIso(start.getFullYear(), start.getMonth(), start.getDate());
        if (this.min && toIso(target.getFullYear(), target.getMonth(), lastDay) < this.min) return;
        if (this.max && toIso(target.getFullYear(), target.getMonth(), 1) > this.max) return;
        if (this.isDisabled(iso)) {
          let found = null;
          for (let d = 1; d <= lastDay; d++) {
            const candidate = toIso(target.getFullYear(), target.getMonth(), d);
            if (!this.isDisabled(candidate)) { found = candidate; break; }
          }
          if (!found) return;
          const p = parseIso(found);
          this.focusedIso = found;
          this.viewYear = p.year;
          this.viewMonth = p.month;
          this.$nextTick(() => this.focusFocused());
          return;
        }
        this.focusedIso = iso;
        this.viewYear = target.getFullYear();
        this.viewMonth = target.getMonth();
        this.$nextTick(() => this.focusFocused());
        return;
      }

      const step = Math.sign(deltaDays) || 1;
      let date = start;
      for (let guard = 0; guard < 62; guard++) {
        date = new Date(start.getFullYear(), start.getMonth(), start.getDate() + deltaDays + guard * step);
        const iso = toIso(date.getFullYear(), date.getMonth(), date.getDate());
        if (!this.isDisabled(iso)) break;
        if (guard === 61) return;
      }
      const finalIso = toIso(date.getFullYear(), date.getMonth(), date.getDate());
      if (this.isDisabled(finalIso)) return;
      const viewChanged = this.viewYear !== date.getFullYear() || this.viewMonth !== date.getMonth();
      this.focusedIso = finalIso;
      this.viewYear = date.getFullYear();
      this.viewMonth = date.getMonth();
      if (!viewChanged) {
        const target = (this.rootEl ?? this.$el).querySelector(`[data-day="${finalIso}"]`);
        if (target && !target.disabled && target.getClientRects().length > 0) {
          target.focus();
          return;
        }
      }
      this.$nextTick(() => this.focusFocused());
    },
  }));
}