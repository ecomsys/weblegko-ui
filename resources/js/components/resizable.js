// Resizable panel group: drag and keyboard resizing.
export function registerResizable(Alpine) {
  Alpine.data('uiResizableGroup', (options = {}) => ({
    rootEl: null,
    orientation: options.orientation === 'vertical' ? 'vertical' : 'horizontal',
    drag: null,

    init() {
      this.rootEl = this.$el;
      this.panels().forEach((panel) => {
        const size = parseFloat(panel.dataset.size);
        panel.style.flexGrow = Number.isFinite(size) ? String(size) : '1';
        panel.style.flexBasis = '0';
        panel.style.minWidth = '0';
        panel.style.minHeight = '0';
      });
    },

    destroy() {
      this.cleanup();
    },

    panels() {
      return [...(this.rootEl ?? this.$el).querySelectorAll(':scope > [data-slot="resizable-panel"]')];
    },

    handles() {
      return [...(this.rootEl ?? this.$el).querySelectorAll(':scope > [data-slot="resizable-handle"]')];
    },

    totalGrow() {
      return this.panels().reduce((sum, panel) => sum + (parseFloat(panel.style.flexGrow) || 0), 0) || 100;
    },

    limit(el, name, fallback) {
      const value = parseFloat(el?.dataset?.[name]);
      return Number.isFinite(value) ? value : fallback;
    },

    applyGrows(prev, next, prevGrow, nextGrow, totalGrow) {
      const sum = prevGrow + nextGrow;
      const minPrev = (this.limit(prev, 'min', 10) / 100) * totalGrow;
      const maxPrev = (this.limit(prev, 'max', 90) / 100) * totalGrow;
      const minNext = (this.limit(next, 'min', 10) / 100) * totalGrow;
      const maxNext = (this.limit(next, 'max', 90) / 100) * totalGrow;

      let p = Math.max(minPrev, Math.min(maxPrev, prevGrow));
      let n = sum - p;
      if (n < minNext) {
        n = minNext;
        p = sum - n;
      }
      if (n > maxNext) {
        n = maxNext;
        p = sum - n;
      }
      if (p < minPrev) {
        p = minPrev;
        n = sum - p;
      }
      if (p > maxPrev) {
        p = maxPrev;
        n = sum - p;
      }
      prev.style.flexGrow = String(p);
      next.style.flexGrow = String(n);
      return p;
    },

    startDrag(event) {
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      const handle = event.currentTarget;
      const panels = this.panels();
      const index = this.handles().indexOf(handle);
      const prev = panels[index];
      const next = panels[index + 1];
      if (!prev || !next) return;

      const rect = (this.rootEl ?? this.$el).getBoundingClientRect();
      const size = this.orientation === 'horizontal' ? rect.width : rect.height;
      if (!size) return;

      const prevGrow = parseFloat(prev.style.flexGrow) || 50;
      const nextGrow = parseFloat(next.style.flexGrow) || 50;
      this.drag = {
        pointerId: event.pointerId,
        startX: event.clientX,
        startY: event.clientY,
        size,
        totalGrow: this.totalGrow(),
        prev,
        next,
        prevGrow,
        nextGrow,
        handle,
      };
      try { handle.setPointerCapture?.(event.pointerId); } catch {}
      document.body.style.userSelect = 'none';
      handle.setAttribute('data-dragging', 'true');
      this._move = (e) => this.onDrag(e);
      this._up = () => this.endDrag();
      window.addEventListener('pointermove', this._move);
      window.addEventListener('pointerup', this._up);
      window.addEventListener('pointercancel', this._up);
    },

    onDrag(event) {
      const drag = this.drag;
      if (!drag || event.pointerId !== drag.pointerId) return;
      const deltaPx = this.orientation === 'horizontal'
        ? event.clientX - drag.startX
        : event.clientY - drag.startY;
      const deltaGrow = (deltaPx / drag.size) * drag.totalGrow;
      const prevGrow = this.applyGrows(
        drag.prev,
        drag.next,
        drag.prevGrow + deltaGrow,
        drag.nextGrow - deltaGrow,
        drag.totalGrow
      );
      const percent = Math.round((prevGrow / drag.totalGrow) * 100);
      drag.handle.setAttribute('aria-valuenow', String(percent));
    },

    endDrag() {
      if (!this.drag) return;
      this.drag.handle?.removeAttribute('data-dragging');
      this.cleanup();
      document.body.style.userSelect = '';
      this.$dispatch('ui-resizable-change', {
        panels: this.panels().map((panel) => parseFloat(panel.style.flexGrow) || 0),
      });
    },

    cleanup() {
      if (this._move) window.removeEventListener('pointermove', this._move);
      if (this._up) {
        window.removeEventListener('pointerup', this._up);
        window.removeEventListener('pointercancel', this._up);
      }
      this._move = null;
      this._up = null;
      this.drag = null;
    },

    onHandleKeydown(event) {
      const handle = event.currentTarget;
      const panels = this.panels();
      const index = this.handles().indexOf(handle);
      const prev = panels[index];
      const next = panels[index + 1];
      if (!prev || !next) return;

      let direction = 0;
      if (this.orientation === 'horizontal') {
        if (event.key === 'ArrowRight') direction = 1;
        else if (event.key === 'ArrowLeft') direction = -1;
      } else {
        if (event.key === 'ArrowDown') direction = 1;
        else if (event.key === 'ArrowUp') direction = -1;
      }
      if (event.key === 'Home') direction = -Infinity;
      if (event.key === 'End') direction = Infinity;
      if (direction === 0) return;
      event.preventDefault();

      const totalGrow = this.totalGrow();
      const prevGrow = parseFloat(prev.style.flexGrow) || 50;
      const nextGrow = parseFloat(next.style.flexGrow) || 50;
      const step = event.shiftKey ? 10 : 5;
      let delta = direction === -Infinity ? -totalGrow : direction === Infinity ? totalGrow : (direction * step / 100) * totalGrow;
      const result = this.applyGrows(prev, next, prevGrow + delta, nextGrow - delta, totalGrow);
      handle.setAttribute('aria-valuenow', String(Math.round((result / totalGrow) * 100)));
    },
  }));
}
