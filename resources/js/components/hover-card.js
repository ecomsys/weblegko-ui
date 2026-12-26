import { createFloatingLayer } from '../floating.js';

// Hover Card: opens on hover/focus with open and close delays. The card is
// portaled to the shared portal root and follows its trigger on scroll.
export function registerHoverCard(Alpine) {
  Alpine.data('uiHoverCard', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let panelEl = null;
    let layer = null;

    return {
      open: !!options.open,
      openDelay: Number.isFinite(options.openDelay) ? options.openDelay : 700,
      closeDelay: Number.isFinite(options.closeDelay) ? options.closeDelay : 300,
      openTimer: null,
      closeTimer: null,

      init() {
        this.clearTimers();
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="hover-card-trigger"]');
        panelEl = rootEl.querySelector('[data-slot="hover-card-content"]');
        layer = createFloatingLayer({
          panel: () => panelEl,
          anchor: () => triggerEl,
          side: () => panelEl?.dataset.side || 'bottom',
          align: () => panelEl?.dataset.align || 'center',
          sideOffset: 0.25,
          hideOffscreen: true,
          onDismiss: () => this.hideNow(),
        });
        if (this.open) this.$nextTick(() => layer?.start());
      },

      destroy() {
        this.clearTimers();
        layer?.destroy();
      },

      isInside(target) {
        return rootEl?.contains(target) || panelEl?.contains(target);
      },

      focusables() {
        if (!panelEl) return [];
        return [...panelEl.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])')]
          .filter((el) => el.offsetParent !== null);
      },

      onRootTab(event) {
        if (!this.open || event.shiftKey) return;
        if (document.activeElement !== triggerEl) return;
        const items = this.focusables();
        if (!items.length) return;
        event.preventDefault();
        items[0].focus();
      },

      onPanelKeydown(event) {
        if (!this.open) return;
        if (event.key !== 'Tab' || !event.shiftKey) return;
        const items = this.focusables();
        if (items.length && document.activeElement === items[0]) {
          event.preventDefault();
          triggerEl?.focus();
        }
      },

      clearTimers() {
        clearTimeout(this.openTimer);
        clearTimeout(this.closeTimer);
        this.openTimer = null;
        this.closeTimer = null;
      },

      show() {
        clearTimeout(this.closeTimer);
        this.closeTimer = null;
        clearTimeout(this.openTimer);
        this.openTimer = null;
        if (this.open) return;
        this.openTimer = setTimeout(() => {
          this.openTimer = null;
          this.open = true;
          this.$nextTick(() => layer?.start());
        }, this.openDelay);
      },

      hide() {
        clearTimeout(this.openTimer);
        this.openTimer = null;
        if (!this.open) {
          clearTimeout(this.closeTimer);
          this.closeTimer = null;
          return;
        }
        clearTimeout(this.closeTimer);
        this.closeTimer = setTimeout(() => {
          this.closeTimer = null;
          layer?.stop();
          this.open = false;
        }, this.closeDelay);
      },

      showNow() {
        this.clearTimers();
        this.open = true;
        this.$nextTick(() => layer?.start());
      },

      hideNow() {
        this.clearTimers();
        layer?.stop();
        this.open = false;
      },
    };
  });
}
