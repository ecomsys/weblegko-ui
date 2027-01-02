export function registerGallery(Alpine) {
  Alpine.data('uiGallery', (options = {}) => ({
    current: options.initial ?? 0,
    count: options.count ?? 0,
    orientation: options.orientation === 'vertical' ? 'vertical' : 'horizontal',
    loop: options.loop !== false,
    lightboxEnabled: !!options.lightbox,
    lightboxOpen: false,
    zoomed: false,
    announcement: '',
    startX: 0,
    startY: 0,
    pointerActive: false,
    lastFocus: null,
    previousBodyOverflow: '',

    init() {
      this.current = Math.max(0, Math.min(this.count - 1, this.current));
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-gallery-change', {
        detail: { index: this.current },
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
      this.announcement = 'Image ' + (next + 1) + ' of ' + this.count;
      this.emit();
    },

    next() {
      if (!this.count) return;
      if (this.current >= this.count - 1 && !this.loop) return;
      this.go(this.current + 1);
    },

    prev() {
      if (!this.count) return;
      if (this.current <= 0 && !this.loop) return;
      this.go(this.current - 1);
    },

    onKeydown(event) {
      if (this.lightboxOpen) return;
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        this.prev();
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        this.next();
      } else if (event.key === 'Home') {
        event.preventDefault();
        this.go(0);
      } else if (event.key === 'End') {
        event.preventDefault();
        this.go(this.count - 1);
      }
    },

    pointerDown(event) {
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      this.pointerActive = true;
      this.startX = event.clientX;
      this.startY = event.clientY;
    },

    pointerUp(event) {
      if (!this.pointerActive) return;
      this.pointerActive = false;
      const dx = event.clientX - this.startX;
      const dy = event.clientY - this.startY;
      const absX = Math.abs(dx);
      const absY = Math.abs(dy);
      if (Math.max(absX, absY) < 45) return;
      if (this.orientation === 'horizontal' && absX < absY) return;
      if (this.orientation === 'vertical' && absY < absX) return;
      const primary = this.orientation === 'horizontal' ? dx : dy;
      if (primary < 0) this.next();
      else this.prev();
    },

    pointerCancel() {
      this.pointerActive = false;
    },

    openLightbox() {
      if (!this.lightboxEnabled || !this.count) return;
      this.lastFocus = document.activeElement;
      this.previousBodyOverflow = document.body.style.overflow;
      this.lightboxOpen = true;
      this.zoomed = false;
      document.body.style.overflow = 'hidden';
      this.$nextTick(() => this.$refs.lightboxClose?.focus());
    },

    closeLightbox() {
      if (!this.lightboxOpen) return;
      this.lightboxOpen = false;
      this.zoomed = false;
      document.body.style.overflow = this.previousBodyOverflow || '';
      if (this.lastFocus && typeof this.lastFocus.focus === 'function') {
        this.lastFocus.focus({ preventScroll: true });
      }
    },

    toggleZoom() {
      this.zoomed = !this.zoomed;
    },

    onWindowKeydown(event) {
      if (!this.lightboxOpen) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        this.closeLightbox();
        return;
      }
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        if (this.current > 0 || this.loop) this.prev();
        return;
      }
      if (event.key === 'ArrowRight') {
        event.preventDefault();
        if (this.current < this.count - 1 || this.loop) this.next();
        return;
      }
      if (event.key === '+' || event.key === '=') {
        event.preventDefault();
        this.zoomed = true;
        return;
      }
      if (event.key === '-') {
        event.preventDefault();
        this.zoomed = false;
        return;
      }
      if (event.key === 'Tab') {
        const overlay = this.$refs.lightboxOverlay;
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
