// Command palette: search, filtering and keyboard navigation.
export function registerCommand(Alpine) {
  Alpine.data('uiCommand', () => {
    let rootEl = null;
    return {
    query: '',
    value: null,
    activeEl: null,

    init() {
      rootEl = this.$el;
      this.$nextTick(() => this.resetActive());
    },

    matches(el) {
      if (!el) return false;
      const q = this.query.trim().toLowerCase();
      if (!q) return true;
      const haystack = (el.dataset.value || el.textContent || '').toLowerCase();
      return q.split(/\s+/).every((part) => haystack.includes(part));
    },

    items() {
      return rootEl ? [...rootEl.querySelectorAll('[data-slot="command-item"]')].filter(
        (el) => el.dataset.disabled !== 'true' && !el.disabled
      ) : [];
    },

    visibleItems() {
      return this.items().filter((el) => this.matches(el));
    },

    groupVisible(group) {
      return [...group.querySelectorAll('[data-slot="command-item"]')].some((el) => this.matches(el));
    },

    hasVisible() {
      // Disabled items are still shown when they match; only hide the empty state
      // when no item at all matches the query.
      if (!rootEl) return false;
      return [...rootEl.querySelectorAll('[data-slot="command-item"]')].some((el) => this.matches(el));
    },

    setActive(el) {
      this.items().forEach((item) => { item.setAttribute('data-selected', 'false'); item.setAttribute('aria-selected', 'false'); });
      this.activeEl = el || null;
      if (el) {
        el.setAttribute('data-selected', 'true');
        el.setAttribute('aria-selected', 'true');
        el.scrollIntoView({ block: 'nearest' });
      }
    },

    resetActive() {
      this.setActive(this.visibleItems()[0] ?? null);
    },

    onInput() {
      this.$nextTick(() => {
        if (this.activeEl && !this.matches(this.activeEl)) this.activeEl = null;
        this.resetActive();
      });
    },

    onMouseMove(el) {
      if (el.dataset.disabled === 'true') return;
      if (this.activeEl !== el) this.setActive(el);
    },

    onKeydown(event) {
      const items = this.visibleItems();
      const current = items.indexOf(this.activeEl);
      if (event.key === 'ArrowDown') {
        event.preventDefault();
        if (items.length) this.setActive(items[(current + 1 + items.length) % items.length]);
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (items.length) this.setActive(items[(current - 1 + items.length) % items.length]);
      } else if (event.key === 'Home' && items.length) {
        event.preventDefault();
        this.setActive(items[0]);
      } else if (event.key === 'End' && items.length) {
        event.preventDefault();
        this.setActive(items[items.length - 1]);
      } else if (event.key === 'Enter') {
        event.preventDefault();
        if (this.activeEl && this.matches(this.activeEl)) this.select(this.activeEl);
      }
    },

    select(el) {
      if (!el || el.dataset.disabled === 'true') return;
      this.value = el.dataset.value || el.textContent.trim();
      this.items().forEach((item) => item.setAttribute('data-checked', 'false'));
      el.setAttribute('data-checked', 'true');
      rootEl?.dispatchEvent(new CustomEvent('ui-command-select', { detail: { value: this.value }, bubbles: true }));
    },
    };
  });
}
