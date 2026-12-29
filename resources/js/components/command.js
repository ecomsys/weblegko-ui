// Command palette: search, filtering and keyboard navigation.
export function registerCommand(Alpine) {
  Alpine.data('uiCommand', () => {
    let rootEl = null;
    return {
      query: '',
      value: null,
      activeEl: null,
      activeId: null,
      listId: null,
      labelId: null,

      init() {
        rootEl = this.$el;
        this.listId = this.$id('command-list');
        this.labelId = this.$id('command-label');
        this.$nextTick(() => this.resetActive());
      },

      keywords(el) {
        return (el?.dataset?.keywords || '').trim();
      },

      matches(el) {
        if (!el) return false;
        const q = this.query.trim().toLowerCase();
        if (!q) return true;
        const haystack = [el.dataset.value || '', this.keywords(el), el.textContent || '']
          .join(' ')
          .toLowerCase();
        return q.split(/\s+/).every((part) => haystack.includes(part));
      },

      items() {
        return rootEl ? [...rootEl.querySelectorAll('[data-slot="command-item"]')].filter(
          (el) => el.dataset.disabled !== 'true' && !el.disabled
        ) : [];
      },

      allItems() {
        return rootEl ? [...rootEl.querySelectorAll('[data-slot="command-item"]')] : [];
      },

      visibleItems() {
        return this.allItems().filter((el) => this.matches(el) && el.dataset.disabled !== 'true');
      },

      groupVisible(group) {
        return [...group.querySelectorAll('[data-slot="command-item"]')].some((el) => this.matches(el));
      },

      hasVisible() {
        return this.allItems().some((el) => this.matches(el));
      },

      setActive(el) {
        this.allItems().forEach((item) => {
          item.setAttribute('data-selected', 'false');
          item.setAttribute('aria-selected', 'false');
        });
        this.activeEl = el || null;
        this.activeId = el?.id || null;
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
        if (!el || el.dataset.disabled === 'true') return;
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
        } else if (event.key === 'Escape') {
          // Keep focus in the field; clearing the query is a safe, predictable fallback.
          if (this.query) {
            this.query = '';
            this.onInput();
          }
        }
      },

      select(el) {
        if (!el || el.dataset.disabled === 'true') return;
        this.value = el.dataset.value || el.textContent.trim();
        this.allItems().forEach((item) => item.setAttribute('data-checked', 'false'));
        el.setAttribute('data-checked', 'true');
        rootEl?.dispatchEvent(new CustomEvent('ui-command-select', { detail: { value: this.value }, bubbles: true }));
      },
    };
  });
}
