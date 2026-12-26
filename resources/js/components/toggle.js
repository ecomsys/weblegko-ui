export function registerToggle(Alpine) {
  Alpine.data('uiToggle', (options = {}) => ({
    pressed: !!options.pressed,
    toggle() {
      this.pressed = !this.pressed;
      this.$dispatch('ui-toggle-change', { pressed: this.pressed });
    },
  }));
}
