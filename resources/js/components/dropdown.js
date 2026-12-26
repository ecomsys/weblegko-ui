import { createFloatingLayer } from '../floating.js';

// Dropdown menu. The menu panel is portaled to the shared portal root, so
// element references and events always use the original root element.
export function registerDropdown(Alpine) {
  Alpine.data('uiDropdown', () => {
    let rootEl = null;
    let triggerEl = null;
    let menuEl = null;
    let layer = null;

    return {
      open: false,

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="dropdown-menu-trigger"]');
        menuEl = rootEl.querySelector('[data-slot="dropdown-menu-content"]');
        layer = createFloatingLayer({
          panel: () => menuEl,
          anchor: () => triggerEl,
          side: () => menuEl?.dataset.side || 'bottom',
          align: () => menuEl?.dataset.align || 'start',
          sideOffset: 0.25,
          hideOffscreen: true,
          onDismiss: () => this.hide(),
        });
      },

      destroy() {
        layer?.destroy();
      },

      isInside(target) {
        return rootEl?.contains(target) || menuEl?.contains(target);
      },

      show(focusFirst = true) {
        if (this.open) return;
        this.open = true;
        this.$nextTick(() => {
          layer?.start();
          if (focusFirst) this.focusItem(0);
        });
      },

      hide(restoreFocus = false) {
        if (!this.open) return;
        layer?.stop();
        this.open = false;
        if (restoreFocus) triggerEl?.focus();
      },

      toggle(event) {
        const trigger = event?.currentTarget;
        if (trigger && (trigger.disabled || trigger.getAttribute('aria-disabled') === 'true')) return;
        if (this.open) this.hide(); else this.show(false);
      },

      items() {
        if (!menuEl) return [];
        return [...menuEl.querySelectorAll('[role="menuitem"]:not([disabled]):not([aria-disabled="true"]), [role="menuitemcheckbox"], [role="menuitemradio"]')]
          .filter((el) => !el.disabled && el.getAttribute('aria-disabled') !== 'true');
      },

      focusItem(index) {
        const items = this.items();
        if (!items.length) return;
        items[(index + items.length) % items.length].focus();
      },

      onKeydown(event) {
        if (!this.open) return;
        const items = this.items();
        const current = items.indexOf(document.activeElement);
        if (event.key === 'ArrowDown') { event.preventDefault(); this.focusItem(current + 1); }
        else if (event.key === 'ArrowUp') { event.preventDefault(); this.focusItem(current - 1); }
        else if (event.key === 'Home') { event.preventDefault(); this.focusItem(0); }
        else if (event.key === 'End') { event.preventDefault(); this.focusItem(items.length - 1); }
        else if (event.key === 'Escape') { event.preventDefault(); event.stopPropagation(); this.hide(true); }
        else if (event.key === 'Tab') { this.hide(); }
      },

      select() {
        this.hide(true);
      },
    };
  });
}
