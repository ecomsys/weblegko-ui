// Checkbox: native checkbox plus indeterminate support and state sync.
export function registerCheckbox(Alpine) {
  Alpine.data('uiCheckbox', (options = {}) => ({
    indeterminate: !!options.indeterminate,
    init() {
      const el = this.$refs.input;
      if (!el) return;
      el.indeterminate = this.indeterminate;
      this.sync();
    },
    sync() {
      const el = this.$refs.input;
      if (!el) return;
      this.indeterminate = el.indeterminate;
      if (this.$refs.box) {
        this.$refs.box.dataset.state = el.indeterminate ? 'indeterminate' : (el.checked ? 'checked' : 'unchecked');
      }
    },
    onChange() {
      const el = this.$refs.input;
      this.sync();
      this.$dispatch('ui-checkbox-change', { checked: !!el?.checked, indeterminate: !!el?.indeterminate });
    },
    setIndeterminate(value) {
      if (this.$refs.input) {
        this.$refs.input.indeterminate = !!value;
        this.sync();
      }
    },
    setChecked(value) {
      if (this.$refs.input) {
        this.$refs.input.checked = !!value;
        this.$refs.input.indeterminate = false;
        this.sync();
      }
    },
  }));
}
