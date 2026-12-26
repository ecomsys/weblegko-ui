import { createFloatingLayer, rootFontSize } from '../floating.js';

export function registerTooltip(Alpine) {
  Alpine.data('uiTooltip', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let panelEl = null;
    let layer = null;

    return {
      open: !!options.open,

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="tooltip-trigger"]');
        panelEl = rootEl.querySelector('[data-slot="tooltip-content"]');
        layer = createFloatingLayer({
          panel: () => panelEl,
          anchor: () => triggerEl,
          side: () => panelEl?.dataset.side || 'top',
          align: () => panelEl?.dataset.align || 'center',
          sideOffset: () => {
            const px = parseFloat(panelEl?.dataset.offset);
            const value = Number.isFinite(px) ? px : 6;
            // The arrow is a 0.625rem square rotated 45 degrees; half of its
            // diagonal protrudes past the card edge. Measure offset to the tip.
            const arrow = panelEl?.querySelector('[data-slot="tooltip-arrow"]') ? 0.4419 : 0;
            return value / (rootFontSize() || 16) + arrow;
          },
          hideOffscreen: true,
          onDismiss: () => this.hide(),
        });
        if (this.open) this.$nextTick(() => layer?.start());
      },

      destroy() {
        layer?.destroy();
      },

      show() {
        if (this.open) return;
        this.open = true;
        this.$nextTick(() => layer?.start());
      },

      hide() {
        if (!this.open) return;
        layer?.stop();
        this.open = false;
      },

      refresh() {
        if (!this.open) return;
        this.$nextTick(() => layer?.update());
      },
    };
  });
}