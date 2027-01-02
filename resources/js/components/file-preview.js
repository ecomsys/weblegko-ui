// File preview: remove items and dispatch remove event.
export function registerFilePreview(Alpine) {
  Alpine.data('uiFilePreview', (options = {}) => ({
    count: Number(options.count ?? 0),
    files: Array.isArray(options.files) ? options.files : [],
    removed: [],

    remove(index) {
      const idx = Number(index);
      if (!Number.isInteger(idx) || idx < 0 || idx >= this.count || this.removed.includes(idx)) return;
      this.removed.push(idx);
      this.$el.dispatchEvent(new CustomEvent('ui-file-remove', {
        detail: {
          index: idx,
          file: this.files[idx] ?? null,
          remaining: this.count - this.removed.length,
        },
        bubbles: true,
        composed: true,
      }));
    },

    restore() {
      this.removed = [];
    },
  }));
}
