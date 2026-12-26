// Drawer state: dialog behaviour + drag-to-dismiss on the handle.
import { createDialogData } from './dialog.js';

export function registerDrawer(Alpine) {
  Alpine.data('uiDrawer', (options = {}) => Object.assign(createDialogData(options), {
    drag: null,

    init() {
      if (this.open) {
        this.previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => this.focusFirst());
      }
      this._onKeydown = (event) => {
        if (event.key === 'Escape' && this.open) {
          event.preventDefault();
          this.hide();
        }
      };
      window.addEventListener('keydown', this._onKeydown);
    },

    destroy() {
      window.removeEventListener('keydown', this._onKeydown);
      this.cancelDrag();
    },

    startDrag(event) {
      if (!this.open) return;
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      const content = this.contentEl();
      if (!content) return;

      const direction = content.dataset.vaulDrawerDirection || 'bottom';
      this.cancelDrag();
      this.drag = {
        pointerId: event.pointerId,
        startX: event.clientX,
        startY: event.clientY,
        direction,
        delta: 0,
      };

      const handle = event.currentTarget;
      try {
        handle.setPointerCapture?.(event.pointerId);
      } catch {
        // Pointer capture is optional.
      }

      content.style.transition = 'none';
      document.body.style.userSelect = 'none';
      this._dragMove = (e) => this.onDragMove(e);
      this._dragEnd = (e) => this.endDrag(e);
      window.addEventListener('pointermove', this._dragMove);
      window.addEventListener('pointerup', this._dragEnd);
      window.addEventListener('pointercancel', this._dragEnd);
    },

    onDragMove(event) {
      const drag = this.drag;
      if (!drag || event.pointerId !== drag.pointerId) return;
      const content = this.contentEl();
      if (!content) return;

      const dx = event.clientX - drag.startX;
      const dy = event.clientY - drag.startY;
      let delta = 0;
      if (drag.direction === 'bottom') delta = dy;
      else if (drag.direction === 'top') delta = -dy;
      else if (drag.direction === 'left') delta = -dx;
      else if (drag.direction === 'right') delta = dx;
      delta = Math.max(0, delta);
      drag.delta = delta;

      if (drag.direction === 'bottom') content.style.transform = `translateY(${delta}px)`;
      else if (drag.direction === 'top') content.style.transform = `translateY(${-delta}px)`;
      else if (drag.direction === 'left') content.style.transform = `translateX(${-delta}px)`;
      else if (drag.direction === 'right') content.style.transform = `translateX(${delta}px)`;
    },

    endDrag(event) {
      const drag = this.drag;
      if (!drag || (event && event.pointerId !== drag.pointerId)) return;
      this.cleanupDragListeners();
      document.body.style.userSelect = '';
      this.drag = null;

      const content = this.contentEl();
      if (!content) return;

      const horizontal = drag.direction === 'left' || drag.direction === 'right';
      const size = horizontal ? content.offsetWidth : content.offsetHeight;
      const rootFont = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
      const threshold = Math.max(5 * rootFont, Math.min(10 * rootFont, size * 0.25));

      if (drag.delta > threshold) {
        const offset = drag.direction === 'bottom' || drag.direction === 'right' ? size : -size;
        content.style.transition = 'transform 200ms ease-in';
        content.style.transform = horizontal ? `translateX(${offset}px)` : `translateY(${offset}px)`;
        window.setTimeout(() => {
          this.hide();
          window.setTimeout(() => {
            if (!content) return;
            content.style.transition = '';
            content.style.transform = '';
          }, 230);
        }, 200);
      } else {
        content.style.transition = 'transform 200ms ease-out';
        content.style.transform = '';
        window.setTimeout(() => {
          if (content) content.style.transition = '';
        }, 200);
      }
    },

    cancelDrag() {
      this.cleanupDragListeners();
      document.body.style.userSelect = '';
      this.drag = null;
    },

    cleanupDragListeners() {
      if (this._dragMove) window.removeEventListener('pointermove', this._dragMove);
      if (this._dragEnd) {
        window.removeEventListener('pointerup', this._dragEnd);
        window.removeEventListener('pointercancel', this._dragEnd);
      }
      this._dragMove = null;
      this._dragEnd = null;
    },
  }));
}
