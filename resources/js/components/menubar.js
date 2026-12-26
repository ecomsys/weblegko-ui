import { createFloatingLayer, removePanel } from '../floating.js';

// Menubar: top-level menus, submenus and keyboard navigation.
export function registerMenubar(Alpine) {
  Alpine.data('uiMenubarRadioGroup', (options = {}) => ({
    value: options.value ?? '',
  }));

  // Submenu hover intent: a short open delay, a close delay and a hover
  // bridge (see menubar-sub-content) keep the panel reachable when the
  // pointer crosses the gap or moves diagonally. The panel is portaled to the
  // shared portal root and anchored to the sub trigger.
  Alpine.data('uiMenubarSub', () => {
    let layer = null;
    let contentEl = null;
    let triggerEl = null;
    let subEl = null;

    return {
      open: false,
      hoverOpened: false,
      openTimer: null,
      closeTimer: null,

      init() {
        this.clearTimers();
        subEl = this.$el;
        triggerEl = [...subEl.children].find((el) => el.matches('[data-slot="menubar-sub-trigger"]')) ?? null;
        contentEl = [...subEl.children].find((el) => el.matches('[data-slot="menubar-sub-content"]')) ?? null;
        subEl.__uiSubContent = contentEl;
        if (contentEl) {
          contentEl.__uiSub = subEl;
          contentEl.__uiTrigger = triggerEl;
        }
        layer = createFloatingLayer({
          panel: () => contentEl,
          anchor: () => triggerEl,
          side: 'right',
          align: 'start',
          sideOffset: 0.25,
          hideOffscreen: true,
          onDismiss: () => this.closeSubmenu(),
        });
      },

      destroy() {
        this.clearTimers();
        layer?.destroy();
      },

      clearTimers() {
        clearTimeout(this.openTimer);
        clearTimeout(this.closeTimer);
        this.openTimer = null;
        this.closeTimer = null;
      },

      cancelClose() {
        clearTimeout(this.closeTimer);
        this.closeTimer = null;
      },

      onPointerEnter(event) {
        if (event.pointerType && event.pointerType !== 'mouse') return;
        this.cancelClose();
        if (this.open) return;
        clearTimeout(this.openTimer);
        this.openTimer = setTimeout(() => {
          this.openTimer = null;
          this.openSubmenu(true);
        }, 90);
      },

      onPointerLeave(event) {
        if (event.pointerType && event.pointerType !== 'mouse') return;
        clearTimeout(this.openTimer);
        this.openTimer = null;
        if (!this.open) return;
        this.cancelClose();
        this.closeTimer = setTimeout(() => {
          this.closeTimer = null;
          this.closeSubmenu();
        }, 240);
      },

      openSubmenu(byHover = false) {
        this.clearTimers();
        if (!this.open) {
          const content = subEl?.closest('[data-slot="menubar-content"]');
          if (content) {
            content.querySelectorAll('[data-slot="menubar-sub"]').forEach((sub) => {
              if (sub !== subEl) sub.dispatchEvent(new CustomEvent('ui-menubar-sub-close', { bubbles: true }));
            });
          }
          this.open = true;
          this.$nextTick(() => layer?.start());
        }
        this.hoverOpened = byHover;
      },

      closeSubmenu() {
        this.clearTimers();
        layer?.stop();
        this.open = false;
        this.hoverOpened = false;
      },

      onSubTriggerClick() {
        if (this.open) {
          // Mouse hover opened the submenu before the click; keep it open.
          if (this.hoverOpened) {
            this.hoverOpened = false;
            return;
          }
          this.closeSubmenu();
          return;
        }
        this.openSubmenu(false);
      },
    };
  });

  Alpine.data('uiMenubar', () => {
    let rootEl = null;
    let layer = null;
    let panels = [];

    return {
      openMenuEl: null,
      openContentEl: null,
      activeTrigger: null,

      init() {
        rootEl = this.$el;
        panels = [];
        rootEl.querySelectorAll('[data-slot="menubar-menu"]').forEach((menu) => {
          const content = [...menu.children].find((el) => el.matches('[data-slot="menubar-content"]')) ?? null;
          if (content) {
            menu.__uiContent = content;
            content.__uiMenu = menu;
            panels.push(content);
            content.querySelectorAll('[data-slot="menubar-sub-content"]').forEach((subContent) => panels.push(subContent));
          }
        });
        layer = createFloatingLayer({
          panel: () => this.openContentEl,
          anchor: () => this.activeTrigger,
          side: 'bottom',
          align: () => this.openContentEl?.dataset.align || 'start',
          sideOffset: 0.25,
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });
      },

      destroy() {
        layer?.destroy();
        panels.forEach((panel) => removePanel(panel));
        panels = [];
      },

      isInside(target) {
        if (rootEl?.contains(target)) return true;
        return panels.some((panel) => panel.contains(target));
      },

      menuOf(el) {
        return el?.closest?.('[data-slot="menubar-menu"]') ?? null;
      },

      triggerOf(menu) {
        return menu?.querySelector(':scope > [data-slot="menubar-trigger"]') ?? null;
      },

      contentOf(menu) {
        return menu?.__uiContent ?? null;
      },

      closeSubmenus(menu) {
        if (!menu) return;
        const content = this.contentOf(menu);
        if (!content) return;
        content.querySelectorAll('[data-slot="menubar-sub"]').forEach((sub) => {
          sub.dispatchEvent(new CustomEvent('ui-menubar-sub-close', { bubbles: true }));
        });
      },

      isOpen(el) {
        const menu = this.menuOf(el);
        return !!menu && this.openMenuEl === menu;
      },

      isContentOpen(el) {
        return !!el && this.openContentEl === el;
      },

      triggers() {
        return [...(rootEl ?? document).querySelectorAll(':scope > [data-slot="menubar-menu"] > [data-slot="menubar-trigger"]')]
          .filter((el) => !el.disabled);
      },

      itemsOf(content) {
        if (!content) return [];
        return [...content.querySelectorAll(
          '[role="menuitem"]:not([data-disabled="true"]), [role="menuitemcheckbox"]:not([data-disabled="true"]), [role="menuitemradio"]:not([data-disabled="true"])'
        )].filter((el) => el.offsetParent !== null);
      },

      open(trigger, focus = null) {
        const menu = this.menuOf(trigger);
        if (!menu) return;
        const content = this.contentOf(menu);
        if (!content) return;
        if (this.openMenuEl && this.openMenuEl !== menu) {
          this.closeSubmenus(this.openMenuEl);
        }
        if (this.openContentEl && this.openContentEl !== content) layer?.stop();
        this.openMenuEl = menu;
        this.openContentEl = content;
        this.activeTrigger = trigger;
        this.$nextTick(() => {
          layer?.start();
          if (focus) {
            const items = this.itemsOf(content);
            const target = focus === 'last' ? items[items.length - 1] : items[0];
            target?.focus();
          }
        });
      },

      close(focusTrigger = false) {
        const menu = this.openMenuEl;
        if (!menu) return;
        const trigger = this.activeTrigger ?? this.triggerOf(menu);
        this.closeSubmenus(menu);
        layer?.stop();
        this.openMenuEl = null;
        this.openContentEl = null;
        this.activeTrigger = null;
        if (focusTrigger) trigger?.focus();
      },

      toggle(trigger) {
        if (this.isOpen(trigger)) this.close();
        else this.open(trigger, null);
      },

      onMenuHover(menu) {
        if (!this.openMenuEl || this.openMenuEl === menu) return;
        const trigger = this.triggerOf(menu);
        if (trigger && !trigger.disabled) this.open(trigger, null);
      },

      select(el, extra = {}) {
        if (!el || el.dataset.disabled === 'true' || el.hasAttribute('disabled')) return;
        const detail = { value: el.dataset.value ?? el.textContent.trim(), ...extra };
        rootEl?.dispatchEvent(new CustomEvent('ui-menubar-select', { detail, bubbles: true }));
        this.close(true);
      },

      onTriggerKeydown(trigger, event) {
        const triggers = this.triggers();
        const current = triggers.indexOf(trigger);
        if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          this.open(trigger, 'first');
        } else if (event.key === 'ArrowUp') {
          event.preventDefault();
          this.open(trigger, 'last');
        } else if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
          event.preventDefault();
          const next = triggers[(current + (event.key === 'ArrowRight' ? 1 : -1) + triggers.length) % triggers.length];
          next?.focus();
          if (this.openMenuEl) this.open(next, null);
        } else if (event.key === 'Home' || event.key === 'End') {
          event.preventDefault();
          const next = triggers[event.key === 'Home' ? 0 : triggers.length - 1];
          next?.focus();
          if (this.openMenuEl) this.open(next, null);
        } else if (event.key === 'Escape') {
          this.close();
        } else if (event.key === 'Tab') {
          if (this.openMenuEl) this.close();
        }
      },

      onContentKeydown(content, event) {
        const items = this.itemsOf(content);
        const current = items.indexOf(document.activeElement);
        if (event.key === 'ArrowDown') {
          event.preventDefault();
          if (items.length) items[(current + 1 + items.length) % items.length].focus();
        } else if (event.key === 'ArrowUp') {
          event.preventDefault();
          if (items.length) items[(current - 1 + items.length) % items.length].focus();
        } else if (event.key === 'Home' && items.length) {
          event.preventDefault();
          items[0].focus();
        } else if (event.key === 'End' && items.length) {
          event.preventDefault();
          items[items.length - 1].focus();
        } else if (event.key === 'Escape') {
          event.preventDefault();
          event.stopPropagation();
          this.close(true);
        } else if (event.key === 'Tab') {
          this.close();
        } else if (event.key === 'Enter' || event.key === ' ') {
          const active = document.activeElement;
          if (active && content.contains(active) && active.dataset.slot !== 'menubar-sub-trigger' && !active.dataset.submenu) {
            event.preventDefault();
            active.click();
          }
        }
      },

      onSubTriggerKeydown(event) {
        const sub = event.currentTarget.closest('[data-slot="menubar-sub"]');
        const trigger = event.currentTarget;
        const subContent = sub?.__uiSubContent ?? null;
        const isOpen = trigger.dataset.state === 'open';
        if (event.key === 'ArrowRight' || event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          event.stopPropagation();
          if (!isOpen) trigger.click();
          this.$nextTick(() => this.itemsOf(subContent)[0]?.focus());
        } else if ((event.key === 'ArrowLeft' || event.key === 'Escape') && isOpen) {
          event.preventDefault();
          event.stopPropagation();
          trigger.dispatchEvent(new CustomEvent('ui-menubar-sub-close', { bubbles: true }));
          trigger.focus();
        } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
          // Let the parent content handle moving between items.
        }
      },

      onSubContentKeydown(event) {
        if (event.key === 'Escape' || event.key === 'ArrowLeft') {
          event.preventDefault();
          event.stopPropagation();
          const trigger = event.currentTarget.__uiTrigger;
          if (trigger) {
            trigger.dispatchEvent(new CustomEvent('ui-menubar-sub-close', { bubbles: true }));
            trigger.focus();
          }
        }
      },
    };
  });
}
