// Switch: native checkbox switch with dynamic data-state and change event.
export function registerSwitch(Alpine) {
  Alpine.data('uiSwitch', (options = {}) => ({
    checked: !!options.checked,
    init() {
      this.sync();
    },
    sync() {
      const el = this.$refs.input;
      if (!el) return;
      this.checked = el.checked;
      const state = this.checked ? 'checked' : 'unchecked';
      if (this.$refs.track) this.$refs.track.dataset.state = state;
      if (this.$refs.thumb) this.$refs.thumb.dataset.state = state;
    },
    onChange() {
      this.sync();
      this.$dispatch('ui-switch-change', { checked: this.checked });
    },
  }));
}
