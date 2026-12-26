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

    return {
      open: !!options.open,
      value: options.value || '',
      placeholder: options.placeholder || 'Pick a date',
      disabled: !!options.disabled,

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

      get label() {
        if (!this.value) return '';
        const match = String(this.value).match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (!match) return this.value;
        const date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
        return new Intl.DateTimeFormat('en-US', { month: 'long', day: 'numeric', year: 'numeric' }).format(date);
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
        const value = event?.detail?.value;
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
