export function registerToggleGroup(Alpine) {
  Alpine.data('uiToggleGroup', (options = {}) => ({
    type: options.type === 'multiple' ? 'multiple' : 'single',
    values: (() => {
      const v = options.value ?? options.defaultValue ?? null;
      const list = Array.isArray(v) ? v : (v === null || v === '' ? [] : [v]);
      return list.map(String);
    })(),
    orientation: options.orientation ?? 'horizontal',
    init() {
      // Наследуем variant и size группы элементами без своих значений.
      this.$nextTick(() => {
        const group = this.$refs.group;
        if (!group) return;
        group.querySelectorAll('[data-slot="toggle-group-item"]').forEach((item) => {
          if (!item.hasAttribute('data-variant') && options.variant) item.dataset.variant = options.variant;
          if (!item.hasAttribute('data-size') && options.size) item.dataset.size = options.size;
          if (!item.hasAttribute('data-spacing')) item.dataset.spacing = group.dataset.spacing ?? '2';
        });
      });
    },
    isOn(value) { return this.values.includes(String(value)); },
    toggle(value) {
      value = String(value);
      if (this.type === 'multiple') {
        this.values = this.values.includes(value)
          ? this.values.filter((v) => v !== value)
          : [...this.values, value];
      } else {
        this.values = this.values.includes(value) ? [] : [value];
      }
      this.$dispatch('ui-toggle-group-change', { value: this.values, type: this.type });
    },
    onKeydown(event) {
      const items = [...this.$refs.group.querySelectorAll('[data-slot="toggle-group-item"]:not([disabled])')];
      const current = items.indexOf(document.activeElement);
      if (current < 0) return;
      const prevKey = this.orientation === 'vertical' ? 'ArrowUp' : 'ArrowLeft';
      const nextKey = this.orientation === 'vertical' ? 'ArrowDown' : 'ArrowRight';
      let next = null;
      if (event.key === prevKey) next = (current - 1 + items.length) % items.length;
      else if (event.key === nextKey) next = (current + 1) % items.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = items.length - 1;
      if (next !== null) { event.preventDefault(); items[next].focus(); }
    },
  }));
}
