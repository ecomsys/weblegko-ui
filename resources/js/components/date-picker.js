import { createFloatingLayer } from '../floating.js';

// Date picker: popover trigger + calendar value. The calendar popup is
// portaled to the shared portal root.
export function registerDatePicker(Alpine) {
  Alpine.data('uiDatePicker', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let panelEl = null;
    let layer = null;

    const emit = (name, detail) => {
      rootEl?.dispatchEvent(new CustomEvent(name, { detail, bubbles: true }));
    };

    const formatLabel = (iso, locale) => {
      if (!iso) return '';
      const match = String(iso).match(/^(\d{4})-(\d{2})-(\d{2})/);
      if (!match) return iso;
      const date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
      return new Intl.DateTimeFormat(locale || 'en-US', { month: 'long', day: 'numeric', year: 'numeric' }).format(date);
    };

    return {
      open: !!options.open,
      mode: options.mode === 'range' ? 'range' : 'single',
      value: options.value || '',
      rangeStart: options.start || options.rangeStart || '',
      rangeEnd: options.end || options.rangeEnd || '',
      placeholder: options.placeholder || 'Pick a date',
      disabled: !!options.disabled,
      min: options.min || '',
      max: options.max || '',
      locale: options.locale || '',

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="date-picker-trigger"]');
        panelEl = rootEl.querySelector('[data-slot="date-picker-content"]');
        layer = createFloatingLayer({
          panel: () => panelEl,
          anchor: () => triggerEl,
          side: 'bottom',
          align: 'start',
          sideOffset: 0.375,
          matchWidth: options.matchWidth ? 'width' : undefined,
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });
        if (this.open) this.$nextTick(() => layer?.start());
      },

      destroy() {
        layer?.destroy();
      },

      isInside(target) {
        return rootEl?.contains(target) || panelEl?.contains(target);
      },

      get resolvedLocale() {
        return this.locale || (typeof document !== 'undefined' ? document.documentElement?.lang : '') || 'en-US';
      },

      get label() {
        if (this.mode === 'range') {
          if (this.rangeStart && this.rangeEnd) {
            return `${formatLabel(this.rangeStart, this.resolvedLocale)} – ${formatLabel(this.rangeEnd, this.resolvedLocale)}`;
          }
          if (this.rangeStart) return formatLabel(this.rangeStart, this.resolvedLocale);
          return '';
        }
        if (!this.value) return '';
        return formatLabel(this.value, this.resolvedLocale);
      },

      get rangeValue() {
        if (this.mode === 'range') {
          if (this.rangeStart && this.rangeEnd) return `${this.rangeStart}/${this.rangeEnd}`;
          return this.rangeStart || '';
        }
        return this.value;
      },

      toggle() {
        if (this.disabled) return;
        this.open = !this.open;
        if (this.open) {
          this.$nextTick(() => {
            layer?.start();
            this.focusCalendar();
          });
        } else {
          layer?.stop();
        }
      },

      focusCalendar() {
        if (!panelEl) return;
        this.$nextTick(() => {
          setTimeout(() => {
            const day = panelEl.querySelector('[data-slot="calendar-day"][tabindex="0"]:not([disabled])')
              ?? panelEl.querySelector('[data-slot="calendar-day"]:not([disabled])');
            day?.focus({ preventScroll: true });
          }, 50);
        });
      },

      close(focusTrigger = false) {
        if (!this.open) return;
        layer?.stop();
        this.open = false;
        if (focusTrigger) triggerEl?.focus();
      },

      pick(event) {
        const detail = event?.detail || {};
        if (this.mode === 'range') {
          const start = detail.start || detail.value || '';
          const end = detail.end || '';
          if (start) this.rangeStart = start;
          if (end) this.rangeEnd = end;
          if (this.rangeStart && this.rangeEnd) {
            emit('ui-date-picker-change', { value: this.rangeValue, start: this.rangeStart, end: this.rangeEnd });
            this.close(true);
          } else {
            emit('ui-date-picker-change', { value: this.rangeValue, start: this.rangeStart, end: this.rangeEnd });
          }
          return;
        }
        const value = detail.value;
        if (!value) return;
        this.value = value;
        this.close(true);
        emit('ui-date-picker-change', { value: this.value });
      },

      onTriggerKeydown(event) {
        if (['ArrowDown', 'Enter', ' '].includes(event.key)) {
          event.preventDefault();
          if (this.open) this.close(); else this.toggle();
        }
      },

      onKeydown(event) {
        if (event.key === 'Escape' && this.open) {
          event.preventDefault();
          event.stopPropagation();
          this.close(true);
        }
      },
    };
  });
}