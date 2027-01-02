export function registerLightbox(Alpine) {
  Alpine.data('uiLightbox', (options = {}) => ({
    current: options.initial ?? 0,
    count: options.count ?? 0,
    zoomEnabled: options.zoom !== false,
    loop: options.loop !== false,
    open: !!options.open,
    zoomed: false,
    lastFocus: null,
    previousBodyOverflow: '',

    init() {
      this.current = Math.max(0, Math.min(this.count - 1, this.current));
      if (this.open) {
        this.previousBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => this.$refs.closeButton?.focus());
      }
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-lightbox-change', {
        detail: { open: this.open, index: this.current },
        bubbles: true,
        composed: true,
      }));
    },

    go(index) {
      if (!this.count) return;
      let next = index;
      if (this.loop) next = ((index % this.count) + this.count) % this.count;
      else next = Math.max(0, Math.min(this.count - 1, index));
      if (next === this.current) return;
      this.current = next;
      this.zoomed = false;
      this.$nextTick(() => this.emit());
    },

    next() {
      if (this.current >= this.count - 1 && !this.loop) return;
      this.go(this.current + 1);
    },

    prev() {
      if (this.current <= 0 && !this.loop) return;
      this.go(this.current - 1);
    },

    show() {
      if (this.open) return;
      this.lastFocus = document.activeElement;
      this.previousBodyOverflow = document.body.style.overflow;
      this.open = true;
      this.zoomed = false;
      document.body.style.overflow = 'hidden';
      this.$nextTick(() => this.$refs.closeButton?.focus());
      this.emit();
    },

    hide() {
      if (!this.open) return;
      this.open = false;
      this.zoomed = false;
      document.body.style.overflow = this.previousBodyOverflow || '';
      const target = this.lastFocus && typeof this.lastFocus.focus === 'function'
        ? this.lastFocus
        : this.$refs.trigger;
      target?.focus({ preventScroll: true });
      this.emit();
    },

    toggleZoom() {
      if (!this.zoomEnabled) return;
      this.zoomed = !this.zoomed;
    },

    onWindowKeydown(event) {
      if (!this.open) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        this.hide();
        return;
      }
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        this.prev();
        return;
      }
      if (event.key === 'ArrowRight') {
        event.preventDefault();
        this.next();
        return;
      }
      if (event.key === '+' || event.key === '=') {
        event.preventDefault();
        if (this.zoomEnabled) this.zoomed = true;
        return;
      }
      if (event.key === '-') {
        event.preventDefault();
        if (this.zoomEnabled) this.zoomed = false;
        return;
      }
      if (event.key === 'Tab') {
        const overlay = this.$refs.overlay;
        if (!overlay) return;
        const focusables = Array.from(overlay.querySelectorAll('button:not([disabled])'))
          .filter((el) => el.getClientRects().length > 0);
        if (!focusables.length) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    },
  }));
}
