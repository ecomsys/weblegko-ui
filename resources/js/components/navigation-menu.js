import { createFloatingLayer, removePanel } from '../floating.js';

// Navigation menu: top-level items with expandable panels. Panels are
// portaled to the shared portal root and follow their trigger on scroll.
export function registerNavigationMenu(Alpine) {
  Alpine.data('uiNavigationMenu', () => {
    let rootEl = null;
    let layer = null;
    let panels = [];

    return {
      rootEl: null,
      openItemEl: null,
      activeTrigger: null,
      closeTimer: null,
      hoverOpened: false,

      init() {
        rootEl = this.$el;
        this.rootEl = rootEl;
        panels = [];
        rootEl.querySelectorAll('[data-slot="navigation-menu-item"]').forEach((item) => {
          const content = [...item.children].find((el) => el.matches('[data-slot="navigation-menu-content"]')) ?? null;
          if (!content) return;
          const trigger = [...item.children].find((el) => el.matches('[data-slot="navigation-menu-trigger"]')) ?? null;
          item.__uiContent = content;
          content.__uiItem = item;
          content.__uiTrigger = trigger;
          panels.push(content);
        });
        layer = createFloatingLayer({
          panel: () => this.openItemEl?.__uiContent ?? null,
          anchor: () => this.activeTrigger,
          side: () => this.openItemEl?.__uiContent?.dataset.side || 'bottom',
          align: () => this.openItemEl?.__uiContent?.dataset.align || 'start',
          sideOffset: 0.375,
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });
      },

      destroy() {
        this.cancelClose();
        layer?.destroy();
        panels.forEach((panel) => removePanel(panel));
        panels = [];
      },

      isInside(target) {
        if (rootEl?.contains(target)) return true;
        return panels.some((panel) => panel.contains(target));
      },

      cancelClose() {
        clearTimeout(this.closeTimer);
        this.closeTimer = null;
      },

      scheduleClose() {
        this.cancelClose();
        this.closeTimer = setTimeout(() => {
          this.closeTimer = null;
          this.close();
        }, 180);
      },

      onFocusOut(event) {
        const next = event.relatedTarget;
        if (next && this.isInside(next)) return;
        this.close();
      },

      itemOf(el) {
        if (el?.dataset?.slot === 'navigation-menu-content') return el.__uiItem ?? null;
        return el?.closest?.('[data-slot="navigation-menu-item"]') ?? null;
      },

      triggerOf(item) {
        return item?.querySelector(':scope > [data-slot="navigation-menu-trigger"]') ?? null;
      },

      isOpen(el) {
        const item = this.itemOf(el);
        return !!item && this.openItemEl === item;
      },

      triggers() {
        return [...(rootEl ?? document).querySelectorAll(
          ':scope > [data-slot="navigation-menu-list"] > [data-slot="navigation-menu-item"] > [data-slot="navigation-menu-trigger"]'
        )].filter((el) => !el.disabled);
      },

      open(trigger, focus = false) {
        this.cancelClose();
        const item = this.itemOf(trigger);
        if (!item || !item.__uiContent) return;
        if (this.openItemEl && this.openItemEl !== item) layer?.stop();
        this.openItemEl = item;
        this.activeTrigger = trigger;
        this.$nextTick(() => {
          layer?.start();
          if (focus) {
            const content = item.__uiContent;
            const link = content?.querySelector('[data-slot="navigation-menu-link"]');
            (link ?? trigger)?.focus();
          }
        });
      },

      close(focusTrigger = false) {
        this.cancelClose();
        if (!this.openItemEl) return;
        const trigger = this.activeTrigger ?? this.triggerOf(this.openItemEl);
        layer?.stop();
        this.openItemEl = null;
        this.activeTrigger = null;
        this.hoverOpened = false;
        if (focusTrigger) trigger?.focus();
      },

      openByHover(trigger) {
        const wasOpen = this.isOpen(trigger);
        this.open(trigger);
        if (!wasOpen) this.hoverOpened = true;
      },

      toggle(trigger) {
        if (this.isOpen(trigger)) {
          // Pointer hover already opened the panel before the click; keep it open.
          if (this.hoverOpened) {
            this.hoverOpened = false;
            return;
          }
          this.close();
        } else {
          this.hoverOpened = false;
          this.open(trigger);
        }
      },

      onTriggerKeydown(trigger, event) {
        const triggers = this.triggers();
        const current = triggers.indexOf(trigger);
        if (event.key === 'ArrowDown') {
          event.preventDefault();
          this.open(trigger, true);
        } else if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          if (this.isOpen(trigger)) this.close();
          else this.open(trigger, true);
        } else if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
          event.preventDefault();
          const next = triggers[(current + (event.key === 'ArrowRight' ? 1 : -1) + triggers.length) % triggers.length];
          next?.focus();
          if (this.openItemEl) this.open(next);
        } else if (event.key === 'Home' || event.key === 'End') {
          event.preventDefault();
          const next = triggers[event.key === 'Home' ? 0 : triggers.length - 1];
          next?.focus();
          if (this.openItemEl) this.open(next);
        } else if (event.key === 'Escape') {
          this.close(true);
        } else if (event.key === 'Tab') {
          if (this.openItemEl) this.close();
        }
      },

      onEscape(event) {
        if (!this.openItemEl) return;
        event.preventDefault();
        event.stopPropagation();
        this.close(true);
      },
    };
  });
}
