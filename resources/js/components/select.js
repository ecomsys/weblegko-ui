import { createFloatingLayer } from '../floating.js';

// Custom select (listbox) with keyboard support. The listbox panel is
// portaled to the shared portal root.
export function registerSelect(Alpine) {
  Alpine.data('uiSelect', (options = {}) => {
    let rootEl = null;
    let triggerEl = null;
    let menuEl = null;
    let layer = null;

    const emit = (name, detail) => {
      rootEl?.dispatchEvent(new CustomEvent(name, { detail, bubbles: true }));
    };

    return {
      open: false,
      selected: options.value ?? '',
      label: options.label ?? '',
      placeholder: options.placeholder ?? 'Select...',
      disabled: !!options.disabled,

      init() {
        rootEl = this.$el;
        triggerEl = rootEl.querySelector('[data-slot="select-trigger"]');
        menuEl = rootEl.querySelector('[data-slot="select-content"]');
        layer = createFloatingLayer({
          panel: () => menuEl,
          anchor: () => triggerEl,
          side: 'bottom',
          align: 'start',
          sideOffset: 0.25,
          matchWidth: 'min',
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });
        if (this.selected !== '' && !this.label) {
          this.$nextTick(() => {
            const item = this.findItem(this.selected);
            if (item) this.label = item.textContent.trim();
          });
        }
        // Внешнее обновление: root.dispatchEvent(new CustomEvent('ui-select-set', { detail: { value } }))
        rootEl.addEventListener('ui-select-set', (event) => {
          if (event.detail && event.detail.value !== undefined) this.setValue(event.detail.value);
        });
      },

      destroy() {
        layer?.destroy();
      },

      isInside(target) {
        return rootEl?.contains(target) || menuEl?.contains(target);
      },

      setValue(value, focusTrigger = false) {
        const item = this.findItem(value);
        if (!item || item.dataset.disabled === 'true') {
          this.selected = '';
          this.label = '';
          return;
        }
        this.selected = String(value);
        const clone = item.cloneNode(true);
        clone.querySelector('[data-slot="select-item-indicator"]')?.remove();
        this.label = clone.textContent.trim();
        if (focusTrigger) triggerEl?.focus();
      },

      findItem(value) {
        if (!menuEl) return null;
        return [...menuEl.querySelectorAll('[data-slot="select-item"]')]
          .find((el) => el.dataset.value === String(value)) ?? null;
      },

      items() {
        if (!menuEl) return [];
        return [...menuEl.querySelectorAll('[data-slot="select-item"]:not([data-disabled="true"])')];
      },

      openMenu() {
        if (this.disabled) return;
        this.open = true;
        this.$nextTick(() => {
          layer?.start();
          const items = this.items();
          const current = items.find((el) => el.dataset.value === String(this.selected));
          (current ?? items[0])?.focus();
        });
      },

      close(focusTrigger = false) {
        if (!this.open) return;
        layer?.stop();
        this.open = false;
        if (focusTrigger) triggerEl?.focus();
      },

      toggle() {
        if (this.open) this.close(); else this.openMenu();
      },

      choose(el) {
        if (!el || el.dataset.disabled === 'true') return;
        this.setValue(el.dataset.value);
        this.close(true);
        emit('ui-select-change', { value: this.selected });
      },

      typeahead(event) {
        if (event.key.length !== 1 || event.ctrlKey || event.metaKey || event.altKey) return false;
        const items = this.items();
        const start = items.indexOf(document.activeElement);
        const ordered = [...items.slice(start + 1), ...items.slice(0, start + 1)];
        const match = ordered.find((el) => el.textContent.trim().toLowerCase().startsWith(event.key.toLowerCase()));
        if (!match) return false;
        match.focus();
        event.preventDefault();
        return true;
      },

      onTriggerKeydown(event) {
        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
          event.preventDefault();
          this.openMenu();
        }
      },

      onMenuKeydown(event) {
        const items = this.items();
        const current = items.indexOf(document.activeElement);
        if (event.key === 'ArrowDown') { event.preventDefault(); items[(current + 1) % items.length]?.focus(); }
        else if (event.key === 'ArrowUp') { event.preventDefault(); items[(current - 1 + items.length) % items.length]?.focus(); }
        else if (event.key === 'Home') { event.preventDefault(); items[0]?.focus(); }
        else if (event.key === 'End') { event.preventDefault(); items[items.length - 1]?.focus(); }
        else if (event.key === 'Escape') { event.preventDefault(); event.stopPropagation(); this.close(true); }
        else if (event.key === 'Tab') { this.close(); }
        else if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          const item = document.activeElement;
          if (item?.dataset?.slot === 'select-item') this.choose(item);
        }
        else {
          this.typeahead(event);
        }
      },
    };
  });
}
