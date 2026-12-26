import { createFloatingLayer } from '../floating.js';

// Combobox: filterable input with listbox popup in the shared portal root.
export function registerCombobox(Alpine) {
  Alpine.data('uiCombobox', (options = {}) => {
    let rootEl = null;
    let menuEl = null;
    let inputEl = null;
    let layer = null;

    const emit = (name, detail) => {
      rootEl?.dispatchEvent(new CustomEvent(name, { detail, bubbles: true }));
    };

    return {
      open: !!options.open,
      value: options.value ?? '',
      label: '',
      query: '',
      disabled: !!options.disabled,
      placeholder: options.placeholder || 'Select...',
      activeEl: null,
      suppressFocus: false,

      init() {
        rootEl = this.$el;
        menuEl = rootEl.querySelector('[data-slot="combobox-content"]');
        inputEl = rootEl.querySelector('[data-slot="combobox-input"]');
        layer = createFloatingLayer({
          panel: () => menuEl,
          anchor: () => rootEl,
          side: 'bottom',
          align: 'start',
          sideOffset: 0.375,
          matchWidth: 'width',
          hideOffscreen: true,
          onDismiss: () => this.close(),
        });
        if (this.value !== '' && this.value !== null) {
          this.$nextTick(() => {
            const item = this.findItem(this.value);
            if (item) {
              this.label = item.dataset.label || item.textContent.trim();
              this.query = this.label;
              this.syncInput();
            }
          });
        }
        // Внешнее обновление: root.dispatchEvent(new CustomEvent('ui-combobox-set', { detail: { value } }))
        rootEl.addEventListener('ui-combobox-set', (event) => {
          if (event.detail && event.detail.value !== undefined) this.setValue(event.detail.value);
        });
      },

      destroy() {
        layer?.destroy();
      },

      isInside(target) {
        return rootEl?.contains(target) || menuEl?.contains(target);
      },

      setValue(value) {
        const item = this.findItem(value);
        if (!item || item.dataset.disabled === 'true') {
          this.value = '';
          this.label = '';
          this.query = '';
        } else {
          this.value = String(value);
          this.label = item.dataset.label || item.textContent.trim();
          this.query = this.label;
        }
        this.syncInput();
        this.$nextTick(() => this.syncInput());
      },

      findItem(value) {
        if (!menuEl) return null;
        return [...menuEl.querySelectorAll('[data-slot="combobox-item"]')].find(
          (el) => el.dataset.value === String(value)
        ) ?? null;
      },

      items() {
        if (!menuEl) return [];
        return [...menuEl.querySelectorAll('[data-slot="combobox-item"]')].filter(
          (el) => el.dataset.disabled !== 'true' && !el.disabled
        );
      },

      isFiltering() {
        const q = this.query.trim().toLowerCase();
        if (!q) return false;
        if (this.label && q === this.label.toLowerCase()) return false;
        return true;
      },

      matches(el) {
        if (!el) return false;
        if (!this.isFiltering()) return true;
        const q = this.query.trim().toLowerCase();
        const haystack = (el.dataset.label || el.dataset.value || el.textContent || '').toLowerCase();
        return haystack.includes(q);
      },

      visibleItems() {
        return this.items().filter((el) => this.matches(el));
      },

      groupVisible(group) {
        return [...group.querySelectorAll('[data-slot="combobox-item"]')].some((el) => this.matches(el));
      },

      hasVisible() {
        return this.visibleItems().length > 0;
      },

      setActive(el) {
        this.items().forEach((item) => item.setAttribute('data-active', 'false'));
        this.activeEl = el || null;
        if (el) {
          el.setAttribute('data-active', 'true');
          el.scrollIntoView({ block: 'nearest' });
        }
      },

      openList(focusFirst = false) {
        if (this.disabled) return;
        this.open = true;
        this.$nextTick(() => {
          layer?.start();
          const items = this.visibleItems();
          const selected = items.find((el) => el.dataset.value === String(this.value));
          if (focusFirst) this.setActive(items[0] ?? null);
          else if (selected) this.setActive(selected);
          else this.setActive(null);
          if (focusFirst || !selected) this.$nextTick(() => {
            if (inputEl) {
              const len = inputEl.value.length;
              inputEl.setSelectionRange?.(len, len);
            }
          });
        });
      },

      close(focusInput = false) {
        if (!this.open) return;
        layer?.stop();
        this.open = false;
        this.setActive(null);
        if (this.label) this.query = this.label;
        else if (this.value === '' || this.value === null) this.query = '';
        this.syncInput();
        if (focusInput) {
          this.suppressFocus = true;
          inputEl?.focus();
          this.$nextTick(() => { this.suppressFocus = false; });
        }
      },

      syncInput() {
        if (inputEl && inputEl.value !== this.query) {
          inputEl.value = this.query;
        }
      },

      toggleOpen() {
        if (this.open) this.close(true);
        else {
          this.openList(true);
          inputEl?.focus();
        }
      },

      onInput(event) {
        this.query = event.target.value;
        this.openList(false);
        this.$nextTick(() => this.setActive(this.visibleItems()[0] ?? null));
      },

      onFocus() {
        if (this.suppressFocus) return;
        if (!this.open) {
          this.openList(false);
        }
      },

      onClick() {
        if (!this.open) this.openList(false);
      },

      clear() {
        if (this.disabled) return;
        this.value = '';
        this.label = '';
        this.query = '';
        this.syncInput();
        emit('ui-combobox-change', { value: '', label: '' });
        this.openList(false);
        inputEl?.focus();
      },

      choose(el) {
        if (!el || el.dataset.disabled === 'true') return;
        this.value = el.dataset.value ?? el.textContent.trim();
        this.label = el.dataset.label || el.textContent.trim();
        this.query = this.label;
        this.syncInput();
        this.close(true);
        emit('ui-combobox-change', { value: this.value, label: this.label });
      },

      onMouseMove(el) {
        if (el.dataset.disabled === 'true') return;
        if (this.activeEl !== el) this.setActive(el);
      },

      onKeydown(event) {
        const items = this.visibleItems();
        const current = items.indexOf(this.activeEl);
        if (event.key === 'ArrowDown') {
          event.preventDefault();
          if (!this.open) this.openList(true);
          else if (items.length) this.setActive(items[(current + 1 + items.length) % items.length]);
        } else if (event.key === 'ArrowUp') {
          event.preventDefault();
          if (!this.open) {
            this.openList(true);
            this.$nextTick(() => {
              const list = this.visibleItems();
              if (list.length) this.setActive(list[list.length - 1]);
            });
          } else if (items.length) {
            this.setActive(items[(current - 1 + items.length) % items.length]);
          }
        } else if (event.key === 'Home' && this.open && items.length) {
          event.preventDefault();
          this.setActive(items[0]);
        } else if (event.key === 'End' && this.open && items.length) {
          event.preventDefault();
          this.setActive(items[items.length - 1]);
        } else if (event.key === 'Enter') {
          if (this.open && this.activeEl) {
            event.preventDefault();
            this.choose(this.activeEl);
          }
        } else if (event.key === 'Escape') {
          if (this.open) {
            event.preventDefault();
            event.stopPropagation();
            this.close(true);
          }
        } else if (event.key === 'Tab') {
          this.close();
        }
      },
    };
  });
}
