export function registerBeforeAfterSlider(Alpine) {
  Alpine.data('uiBeforeAfter', (options = {}) => ({
    position: Number.isFinite(Number(options.position)) ? Number(options.position) : 50,
    orientation: options.orientation === 'vertical' ? 'vertical' : 'horizontal',
    disabled: !!options.disabled,
    dragging: false,
    pointerId: null,
    announcement: '',
    previousPosition: null,

    init() {
      this.position = this.clamp(Math.round(this.position));
    },

    get horizontal() {
      return this.orientation === 'horizontal';
    },

    get beforeStyle() {
      const inset = 100 - this.position;
      return this.horizontal
        ? 'clip-path: inset(0 ' + inset + '% 0 0)'
        : 'clip-path: inset(0 0 ' + inset + '% 0)';
    },

    get dividerStyle() {
      return this.horizontal
        ? 'left: ' + this.position + '%; top: 0; bottom: 0; width: 0.125rem; transform: translateX(-50%)'
        : 'top: ' + this.position + '%; left: 0; right: 0; height: 0.125rem; transform: translateY(-50%)';
    },

    get handleStyle() {
      return this.horizontal
        ? 'left: ' + this.position + '%; top: 50%'
        : 'top: ' + this.position + '%; left: 50%';
    },

    clamp(next) {
      const value = Math.round(Number(next));
      if (!Number.isFinite(value)) return this.position;
      return Math.max(0, Math.min(100, value));
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-before-after-change', {
        detail: { position: this.position },
        bubbles: true,
        composed: true,
      }));
    },

    setPosition(next, emit = true) {
      const safe = this.clamp(next);
      if (safe === this.position) return;
      this.position = safe;
      if (emit) this.emit();
    },

    updateFromEvent(event) {
      const frame = this.$refs.frame;
      if (!frame) return;
      const rect = frame.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      const ratio = this.horizontal
        ? (event.clientX - rect.left) / rect.width
        : (event.clientY - rect.top) / rect.height;
      this.setPosition(ratio * 100);
    },

    onPointerDown(event) {
      if (this.disabled) return;
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      this.dragging = true;
      this.pointerId = event.pointerId ?? null;
      this.previousPosition = this.position;
      try {
        this.$el.setPointerCapture?.(event.pointerId);
      } catch {
        // Pointer capture is optional.
      }
      this.updateFromEvent(event);
      event.preventDefault();
    },

    onPointerMove(event) {
      if (!this.dragging || this.disabled) return;
      this.updateFromEvent(event);
      event.preventDefault();
    },

    onPointerUp(event) {
      if (!this.dragging) return;
      this.dragging = false;
      try {
        if (this.pointerId !== null) this.$el.releasePointerCapture?.(this.pointerId);
      } catch {
        // Pointer capture is optional.
      }
      this.pointerId = null;
      if (event?.pointerId !== undefined) {
        this.updateFromEvent(event);
      }
      if (this.previousPosition !== this.position) {
        this.announcement = 'Position ' + this.position + '%';
      }
      this.previousPosition = null;
    },

    onKeydown(event) {
      if (this.disabled) return;
      const step = event.shiftKey ? 10 : 5;
      let next = null;

      switch (event.key) {
        case 'ArrowLeft':
          next = this.horizontal ? this.position - step : null;
          break;
        case 'ArrowRight':
          next = this.horizontal ? this.position + step : null;
          break;
        case 'ArrowUp':
          next = this.horizontal ? null : this.position - step;
          break;
        case 'ArrowDown':
          next = this.horizontal ? null : this.position + step;
          break;
        case 'Home':
          next = 0;
          break;
        case 'End':
          next = 100;
          break;
        default:
          return;
      }

      if (next === null) return;
      event.preventDefault();
      this.setPosition(next);
      this.announcement = 'Position ' + this.position + '%';
    },
  }));
}
