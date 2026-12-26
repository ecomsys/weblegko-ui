export function registerCollapsible(Alpine) {
  Alpine.data('uiCollapsible', (options = {}) => ({
    open: !!options.open,
    toggle() { this.open = !this.open; },
    show() { this.open = true; },
    hide() { this.open = false; },
  }));
}
