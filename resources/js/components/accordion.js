export function registerAccordion(Alpine) {
  Alpine.data('uiAccordion', (options = {}) => ({
    type: options.type === 'multiple' ? 'multiple' : 'single',
    collapsible: options.collapsible !== false,
    values: (() => {
      const v = options.value ?? options.defaultValue ?? null;
      if (Array.isArray(v)) return v.map(String);
      return v === null || v === '' ? [] : [String(v)];
    })(),
    isOpen(value) {
      return this.values.includes(String(value));
    },
    toggle(value) {
      value = String(value);
      if (this.type === 'multiple') {
        this.values = this.values.includes(value)
          ? this.values.filter((v) => v !== value)
          : [...this.values, value];
      } else if (this.values.includes(value)) {
        if (this.collapsible) this.values = [];
      } else {
        this.values = [value];
      }
      this.$dispatch('ui-accordion-change', { value: this.values });
    },
    onKeydown(event) {
      const triggers = [...this.$el.querySelectorAll('[data-slot="accordion-trigger"]:not([disabled])')];
      const current = triggers.indexOf(document.activeElement);
      if (current < 0) return;
      let next = null;
      if (event.key === 'ArrowDown') next = (current + 1) % triggers.length;
      else if (event.key === 'ArrowUp') next = (current - 1 + triggers.length) % triggers.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = triggers.length - 1;
      if (next !== null) { event.preventDefault(); triggers[next].focus(); }
    },
  }));
}
