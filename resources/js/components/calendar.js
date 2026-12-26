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

export function registerCalendar(Alpine) {
  Alpine.data('uiCalendar', (options = {}) => ({
    rootEl: null,
    value: options.value || '',
    viewYear: 2026,
    viewMonth: 0,
    min: options.min || '',
    max: options.max || '',
    disabledDates: Array.isArray(options.disabled) ? options.disabled.map(String) : [],
    weekStartsOn: Number.isInteger(options.weekStartsOn) ? options.weekStartsOn : 0,
    showOutsideDays: options.showOutsideDays !== false,
    focusedIso: '',

    init() {
      this.rootEl = this.$el;
      const selected = parseIso(this.value);
      const start = parseIso(options.month ? `${options.month}-01` : null) || selected || todayParts();
      this.viewYear = start.year;
      this.viewMonth = start.month;
      const today = todayParts();
      let focusIso = this.value || toIso(today.year, today.month, today.day);
      const inView = (iso) => {
        const parsed = parseIso(iso);
        return parsed && parsed.year === this.viewYear && parsed.month === this.viewMonth;
      };
      if (!inView(focusIso)) focusIso = toIso(this.viewYear, this.viewMonth, 1);
      this.focusedIso = focusIso;
    },

    get monthLabel() {
      return new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(
        new Date(this.viewYear, this.viewMonth, 1)
      );
    },

    get weekdayLabels() {
      const labels = [];
      for (let i = 0; i < 7; i++) {
        const day = new Date(2024, 0, 7 + ((this.weekStartsOn + i) % 7));
        labels.push(new Intl.DateTimeFormat('en-US', { weekday: 'short' }).format(day).slice(0, 2));
      }
      return labels;
    },

    get weeks() {
      const first = new Date(this.viewYear, this.viewMonth, 1);
      const offset = (first.getDay() - this.weekStartsOn + 7) % 7;
      const start = new Date(this.viewYear, this.viewMonth, 1 - offset);
      const today = todayParts();
      const weeks = [];

      for (let w = 0; w < 6; w++) {
        const days = [];
        for (let d = 0; d < 7; d++) {
          const date = new Date(start.getFullYear(), start.getMonth(), start.getDate() + w * 7 + d);
          const dayIso = toIso(date.getFullYear(), date.getMonth(), date.getDate());
          days.push({
            iso: dayIso,
            day: date.getDate(),
            outside: date.getMonth() !== this.viewMonth || date.getFullYear() !== this.viewYear,
            today: date.getFullYear() === today.year && date.getMonth() === today.month && date.getDate() === today.day,
            selected: dayIso === this.value,
            disabled: this.isDisabled(dayIso),
            tabindex: dayIso === this.focusedIso ? 0 : -1,
            ariaLabel: new Intl.DateTimeFormat('en-US', {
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
      this.value = day.iso;
      this.focusedIso = day.iso;
      const parsed = parseIso(day.iso);
      if (parsed && day.outside) {
        this.viewYear = parsed.year;
        this.viewMonth = parsed.month;
      }
      this.$dispatch('ui-calendar-change', { value: this.value });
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
          // Ищем ближайший доступный день в целевом месяце.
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
      this.focusedIso = finalIso;
      this.viewYear = date.getFullYear();
      this.viewMonth = date.getMonth();
      this.$nextTick(() => this.focusFocused());
    },
  }));
}
