import { createFloatingLayer } from '../floating.js';

export function registerPopover(Alpine) {
  Alpine.data('uiPopover', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let panelEl = null;
    let layer = null;

    return {
      open: !!options.open,

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="popover-trigger"]');
        panelEl = rootEl.querySelector('[data-slot="popover-content"]');
        layer = createFloatingLayer({
          panel: () => panelEl,
          anchor: () => triggerEl,
          side: () => panelEl?.dataset.side || 'bottom',
          align: () => panelEl?.dataset.align || 'start',
          sideOffset: 0.25,
          hideOffscreen: true,
          onDismiss: () => this.hide(),
        });
        if (this.open) this.$nextTick(() => layer?.start());
      },

      destroy() {
        layer?.destroy();
      },

      isInside(target) {
        return rootEl?.contains(target) || panelEl?.contains(target);
      },

      onFocusOut(event) {
        if (!this.isInside(event.relatedTarget)) this.hide();
      },

      show() {
        if (this.open) return;
        this.open = true;
        this.$nextTick(() => {
          layer?.start();
          panelEl?.focus?.({ preventScroll: true });
        });
      },

      hide() {
        if (!this.open) return;
        layer?.stop();
        this.open = false;
      },

      hideAndFocus() {
        if (!this.open) return;
        this.hide();
        triggerEl?.focus();
      },

      toggle() {
        if (this.open) this.hide(); else this.show();
      },
    };
  });
}
