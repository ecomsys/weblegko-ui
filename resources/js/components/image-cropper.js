// Image cropper: movable and resizable crop area with aspect ratio and keyboard support.
function clamp(value, min, max) {
  return Math.max(min, Math.min(max, value));
}

function round2(value) {
  return Math.round(value * 100) / 100;
}

export function registerImageCropper(Alpine) {
  Alpine.data('uiImageCropper', (options = {}) => ({
    crop: {
      x: Number(options.x ?? 10),
      y: Number(options.y ?? 10),
      width: Number(options.width ?? 80),
      height: Number(options.height ?? 80),
    },
    aspect: options.aspect != null && Number(options.aspect) > 0 ? Number(options.aspect) : null,
    minSize: Number(options.minSize ?? 10),
    disabled: !!options.disabled,
    announcement: '',
    mode: null,
    handle: null,
    start: null,
    startCrop: null,
    frameRect: null,
    moveHandler: null,
    endHandler: null,

    init() {
      this.$nextTick(() => this.normalize());
    },

    destroy() {
      this.detach();
    },

    get boxStyle() {
      return {
        left: this.crop.x + '%',
        top: this.crop.y + '%',
        width: this.crop.width + '%',
        height: this.crop.height + '%',
        boxShadow: '0 0 0 9999px rgba(0, 0, 0, 0.55)',
      };
    },

    ratio() {
      const rect = this.$refs.frame?.getBoundingClientRect?.();
      const fw = rect && rect.width > 0 ? rect.width : 1;
      const fh = rect && rect.height > 0 ? rect.height : 1;
      return (fw / fh) / this.aspect;
    },

    normalize() {
      let { x, y, width, height } = this.crop;
      const min = Math.min(this.minSize, 100);
      width = clamp(width, min, 100);
      height = clamp(height, min, 100);

      if (this.aspect) {
        const ratio = this.ratio();
        height = width * ratio;
        if (height > 100) {
          height = 100;
          width = height / ratio;
        }
        if (height < min) {
          height = min;
          width = Math.min(100, height / ratio);
        }
      }

      width = clamp(width, min, 100);
      height = clamp(height, min, 100);
      x = clamp(x, 0, 100 - width);
      y = clamp(y, 0, 100 - height);
      this.crop = { x: round2(x), y: round2(y), width: round2(width), height: round2(height) };
    },

    onImageLoad() {
      this.$nextTick(() => this.normalize());
    },

    startMove(event) {
      if (this.disabled || event.button > 0) return;
      event.preventDefault();
      this.begin(event, 'move', null);
    },

    startResize(event, handle) {
      if (this.disabled || event.button > 0) return;
      event.preventDefault();
      event.stopPropagation();
      this.begin(event, 'resize', handle);
    },

    begin(event, mode, handle) {
      const frame = this.$refs.frame;
      if (!frame) return;
      this.frameRect = frame.getBoundingClientRect();
      this.mode = mode;
      this.handle = handle;
      this.start = { x: event.clientX, y: event.clientY };
      this.startCrop = { ...this.crop };
      this.moveHandler = (e) => this.move(e);
      this.endHandler = (e) => this.end(e);
      window.addEventListener('pointermove', this.moveHandler);
      window.addEventListener('pointerup', this.endHandler);
      window.addEventListener('pointercancel', this.endHandler);
      this.$refs.box?.focus?.({ preventScroll: true });
    },

    detach() {
      if (this.moveHandler) window.removeEventListener('pointermove', this.moveHandler);
      if (this.endHandler) {
        window.removeEventListener('pointerup', this.endHandler);
        window.removeEventListener('pointercancel', this.endHandler);
      }
      this.moveHandler = null;
      this.endHandler = null;
    },

    move(event) {
      if (!this.mode || !this.frameRect || !this.start || !this.startCrop) return;
      const fw = this.frameRect.width || 1;
      const fh = this.frameRect.height || 1;
      const dx = ((event.clientX - this.start.x) / fw) * 100;
      const dy = ((event.clientY - this.start.y) / fh) * 100;
      const s = this.startCrop;

      if (this.mode === 'move') {
        const x = clamp(s.x + dx, 0, 100 - s.width);
        const y = clamp(s.y + dy, 0, 100 - s.height);
        this.crop = { x: round2(x), y: round2(y), width: s.width, height: s.height };
        return;
      }

      const h = this.handle || 'se';
      const min = Math.min(this.minSize, 100);

      if (this.aspect) {
        const ratio = (fw / fh) / this.aspect;
        const maxW = h.includes('e') ? 100 - s.x : s.x + s.width;
        const maxH = h.includes('s') ? 100 - s.y : s.y + s.height;
        const rawW = h.includes('e') ? s.width + dx : s.width - dx;
        const upper = Math.max(1, Math.min(maxW, maxH / ratio));
        const lower = Math.min(Math.max(min, min / ratio), upper);
        const width = clamp(rawW, lower, upper);
        const height = width * ratio;
        const x = h.includes('e') ? s.x : s.x + s.width - width;
        const y = h.includes('s') ? s.y : s.y + s.height - height;
        this.crop = { x: round2(x), y: round2(y), width: round2(width), height: round2(height) };
        return;
      }

      let left = s.x;
      let top = s.y;
      let right = s.x + s.width;
      let bottom = s.y + s.height;

      if (h.includes('e')) right = clamp(right + dx, left + min, 100);
      if (h.includes('w')) left = clamp(left + dx, 0, right - min);
      if (h.includes('s')) bottom = clamp(bottom + dy, top + min, 100);
      if (h.includes('n')) top = clamp(top + dy, 0, bottom - min);

      // Keep the opposite corner fixed when a side collapses.
      if (h.includes('e')) right = Math.max(right, left + Math.min(min, 100 - left));
      if (h.includes('w')) left = Math.min(left, right - Math.min(min, right));
      if (h.includes('s')) bottom = Math.max(bottom, top + Math.min(min, 100 - top));
      if (h.includes('n')) top = Math.min(top, bottom - Math.min(min, bottom));

      this.crop = {
        x: round2(left),
        y: round2(top),
        width: round2(right - left),
        height: round2(bottom - top),
      };
    },

    end() {
      if (!this.mode) return;
      this.detach();
      this.mode = null;
      this.handle = null;
      this.start = null;
      this.startCrop = null;
      this.commit();
    },

    onKeydown(event) {
      if (this.disabled) return;
      const keys = ['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'];
      if (!keys.includes(event.key)) return;
      event.preventDefault();
      const step = event.shiftKey ? 5 : 1;
      const c = { ...this.crop };
      const min = Math.min(this.minSize, 100);

      if (event.shiftKey) {
        if (event.key === 'ArrowRight') c.width = clamp(c.width + step, min, 100 - c.x);
        if (event.key === 'ArrowLeft') c.width = clamp(c.width - step, min, c.width);
        if (event.key === 'ArrowDown') c.height = clamp(c.height + step, min, 100 - c.y);
        if (event.key === 'ArrowUp') c.height = clamp(c.height - step, min, c.height);

        if (this.aspect) {
          const ratio = this.ratio();
          if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            c.width = clamp(c.height / ratio, 1, 100 - c.x);
            c.height = c.width * ratio;
            if (c.height > 100 - c.y) {
              c.height = 100 - c.y;
              c.width = c.height / ratio;
            }
          } else {
            c.height = clamp(c.width * ratio, 1, 100 - c.y);
            c.width = c.height / ratio;
            if (c.width > 100 - c.x) {
              c.width = 100 - c.x;
              c.height = c.width * ratio;
            }
          }
        }
      } else {
        if (event.key === 'ArrowLeft') c.x = clamp(c.x - step, 0, 100 - c.width);
        if (event.key === 'ArrowRight') c.x = clamp(c.x + step, 0, 100 - c.width);
        if (event.key === 'ArrowUp') c.y = clamp(c.y - step, 0, 100 - c.height);
        if (event.key === 'ArrowDown') c.y = clamp(c.y + step, 0, 100 - c.height);
      }

      c.height = clamp(c.height, min, 100);
      c.width = clamp(c.width, min, 100);
      c.x = clamp(c.x, 0, 100 - c.width);
      c.y = clamp(c.y, 0, 100 - c.height);
      this.crop = {
        x: round2(c.x),
        y: round2(c.y),
        width: round2(c.width),
        height: round2(c.height),
      };
      this.commit();
    },

    commit() {
      this.announcement = 'Crop area: ' + Math.round(this.crop.x) + '%, ' + Math.round(this.crop.y) + '%, ' + Math.round(this.crop.width) + '% by ' + Math.round(this.crop.height) + '%';
      this.$el.dispatchEvent(new CustomEvent('ui-image-cropper-change', {
        detail: {
          x: this.crop.x,
          y: this.crop.y,
          width: this.crop.width,
          height: this.crop.height,
        },
        bubbles: true,
        composed: true,
      }));
    },
  }));
}
