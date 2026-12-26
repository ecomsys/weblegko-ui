import { portalPanel, removePanel } from '../floating.js';

// Context menu opens at pointer position. The menu is portaled to the shared
// portal root, closes on any page or nested container scroll, and stays within
// the viewport.
export function registerContextMenu(Alpine) {
  Alpine.data('uiContextMenu', () => {
    let rootEl = null;
    let menuEl = null;
    let triggerEl = null;
    let cleanup = null;

    return {
      open: false,
      x: 0,
      y: 0,

      init() {
        rootEl = this.$el;
        menuEl = rootEl.querySelector('[data-slot="context-menu-content"]');
        triggerEl = rootEl.querySelector('[data-slot="context-menu-trigger"]');
      },

      destroy() {
        this.stopTracking();
        removePanel(menuEl);
      },

      openAt(event) {
        event.preventDefault();
        if (event.currentTarget) triggerEl = event.currentTarget;
        this.x = event.clientX;
        this.y = event.clientY;
        this.open = true;
        this.stopTracking();
        this.$nextTick(() => {
          if (!menuEl) return;
          portalPanel(menuEl);
          // Use layout sizes: getBoundingClientRect() includes the scale
          // of the enter animation and gives a wrong size on the first frame.
          const rem = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
          const edge = 0.5 * rem;
          this.x = Math.max(edge, Math.min(this.x, window.innerWidth - menuEl.offsetWidth - edge));
          this.y = Math.max(edge, Math.min(this.y, window.innerHeight - menuEl.offsetHeight - edge));
          this.focusItem(0);
          this.startTracking();
        });
      },

      startTracking() {
        const onScroll = (event) => {
          if (menuEl && event.target instanceof Node && menuEl.contains(event.target)) return;
          this.hide();
        };
        const onResize = () => this.hide();
        document.addEventListener('scroll', onScroll, true);
        window.addEventListener('resize', onResize);
        cleanup = () => {
          document.removeEventListener('scroll', onScroll, true);
          window.removeEventListener('resize', onResize);
        };
      },

      stopTracking() {
        if (cleanup) {
          cleanup();
          cleanup = null;
        }
      },

      hide(restoreFocus = false) {
        if (!this.open) return;
        this.stopTracking();
        this.open = false;
        if (restoreFocus) triggerEl?.focus?.();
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
