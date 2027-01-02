// Product comparison: remove columns and dispatch change events.
export function registerProductComparison(Alpine) {
  Alpine.data('uiProductComparison', (options = {}) => ({
    count: Number(options.count ?? 0),
    ids: Array.isArray(options.ids) ? options.ids : [],
    removed: [],

    remove(index) {
      const idx = Number(index);
      if (!Number.isInteger(idx) || idx < 0 || idx >= this.count || this.removed.includes(idx)) return;
      this.removed.push(idx);
      const remainingIds = this.ids.filter((_, i) => !this.removed.includes(i));
      this.$el.dispatchEvent(new CustomEvent('ui-comparison-remove', {
        detail: {
          index: idx,
          id: this.ids[idx] ?? idx,
          remaining: remainingIds,
        },
        bubbles: true,
        composed: true,
      }));
      this.$el.dispatchEvent(new CustomEvent('ui-comparison-change', {
        detail: { removed: [...this.removed], remaining: remainingIds },
        bubbles: true,
        composed: true,
      }));
    },

    restore() {
      this.removed = [];
    },
  }));
}
