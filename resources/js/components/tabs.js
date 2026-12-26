export function registerTabs(Alpine) {
  Alpine.data('uiTabs', (options = {}) => ({
    tab: options.value ?? '',
    orientation: options.orientation ?? 'horizontal',
    init() {
      this.$nextTick(() => {
        if (!this.tab) {
          const first = this.triggers()[0];
          if (first) this.tab = first.dataset.value ?? '';
        }
      });
    },
    triggers() {
      const list = this.$refs.list;
      if (!list) return [];
      return [...list.querySelectorAll('[data-slot="tabs-trigger"]:not([disabled])')];
    },
    select(value) {
      this.tab = value;
      this.$dispatch('ui-tabs-change', { value });
    },
    onKeydown(event) {
      const list = this.triggers();
      const current = list.indexOf(document.activeElement);
      if (current < 0) return;
      let next = null;
      const prevKey = this.orientation === 'vertical' ? 'ArrowUp' : 'ArrowLeft';
      const nextKey = this.orientation === 'vertical' ? 'ArrowDown' : 'ArrowRight';
      if (event.key === prevKey) next = (current - 1 + list.length) % list.length;
      else if (event.key === nextKey) next = (current + 1) % list.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = list.length - 1;
      if (next !== null) {
        event.preventDefault();
        list[next].focus();
        this.select(list[next].dataset.value);
      }
    },
  }));
}
