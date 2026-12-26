// Alert: закрытие уведомления и повторное открытие через ui-alert-set.
export function registerAlert(Alpine) {
  Alpine.data('uiAlert', (options = {}) => ({
    open: options.open !== false,

    init() {
      this.$el.addEventListener('ui-alert-set', (event) => {
        if (event.detail && event.detail.open !== undefined) this.setOpen(event.detail.open);
      });
    },

    dismiss() {
      if (!this.open) return;
      this.open = false;
      this.$dispatch('ui-alert-dismiss', { open: false });
      this.$dispatch('ui-alert-change', { open: false });
    },

    setOpen(value) {
      const next = !!value;
      if (next === this.open) return;
      this.open = next;
      this.$dispatch('ui-alert-change', { open: next });
    },
  }));
}
