// Modal state shared by Dialog, AlertDialog, Sheet and Drawer.
export function createDialogData(options = {}) {
  return {
    open: !!options.open,
    closeOnBackdrop: options.closeOnBackdrop !== false,
    previousOverflow: '',
    previouslyFocused: null,
    init() {
      if (this.open) {
        this.previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => this.focusFirst());
      }
    },
    show(event) {
      const trigger = event?.currentTarget;
      if (trigger && (trigger.disabled || trigger.getAttribute('aria-disabled') === 'true')) return;
      this.previouslyFocused = document.activeElement;
      this.previousOverflow = document.body.style.overflow;
      document.body.style.overflow = 'hidden';
      this.open = true;
      this.$nextTick(() => this.focusFirst());
    },
    hide() {
      if (!this.open) return;
      this.open = false;
      document.body.style.overflow = this.previousOverflow;
      if (this.previouslyFocused && typeof this.previouslyFocused.focus === 'function') {
        this.previouslyFocused.focus();
      }
    },
    toggle(event) {
      if (this.open) this.hide(); else this.show(event);
    },
    onBackdrop() {
      if (this.closeOnBackdrop) this.hide();
    },
    contentEl() {
      return this.$refs.dialogContent ?? null;
    },
    focusables() {
      const root = this.contentEl();
      if (!root) return [];
      return [...root.querySelectorAll(
        'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )].filter((el) => el.offsetParent !== null || el === document.activeElement);
    },
    focusFirst() {
      const root = this.contentEl();
      if (!root) return;
      const auto = root.querySelector('[autofocus]');
      if (auto) { auto.focus(); return; }
      const items = this.focusables();
      (items[0] ?? root).focus();
    },
    trapTab(event) {
      const items = this.focusables();
      if (!items.length) { event.preventDefault(); this.contentEl()?.focus(); return; }
      const first = items[0];
      const last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault(); last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault(); first.focus();
      }
    },
  };
}

export function registerDialog(Alpine) {
  Alpine.data('uiDialog', (options = {}) => createDialogData(options));
}
