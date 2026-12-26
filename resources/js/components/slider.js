// Slider: single or range thumb, horizontal or vertical, pointer and keyboard support.
export function registerSlider(Alpine) {
  Alpine.data('uiSlider', (options = {}) => ({
    min: Number(options.min ?? 0),
    max: Number(options.max ?? 100),
    step: Number(options.step ?? 1),
    orientation: options.orientation === 'vertical' ? 'vertical' : 'horizontal',
    disabled: !!options.disabled,
    values: [],
    dragging: false,
    pointerIndex: 0,

    init() {
      const initial = Array.isArray(options.values) ? options.values : [options.values];
      const safe = initial.map((v) => this.clampToRange(this.snap(Number(v))));
      if (safe.length > 1) safe.sort((a, b) => a - b);
      this.values = safe.length ? safe : [this.min];

      // Внешнее обновление: $refs.slider.dispatchEvent(new CustomEvent('ui-slider-set', { detail: { value } }))
      this.$el.addEventListener('ui-slider-set', (event) => {
        if (event.detail && event.detail.value !== undefined) this.setValue(event.detail.value);
      });
    },

    get stepPrecision() {
      const text = String(this.step);
      const dot = text.indexOf('.');
      return dot === -1 ? 0 : text.length - dot - 1;
    },

    snap(value) {
      const stepped = Math.round((value - this.min) / this.step) * this.step + this.min;
      return Number(stepped.toFixed(Math.max(0, this.stepPrecision)));
    },

    clampToRange(value) {
      return Math.min(this.max, Math.max(this.min, value));
    },

    boundsFor(index) {
      const lower = index > 0 ? this.values[index - 1] + this.step : this.min;
      const upper = index < this.values.length - 1 ? this.values[index + 1] - this.step : this.max;
      return [this.clampToRange(lower), this.clampToRange(upper)];
    },

    set(index, raw) {
      if (this.disabled) return false;
      const [lower, upper] = this.boundsFor(index);
      const value = Math.min(upper, Math.max(lower, this.snap(Number(raw))));
      if (value === this.values[index]) return false;
      const next = this.values.slice();
      next[index] = value;
      this.values = next;
      this.dispatchChange();
      return true;
    },

    setValue(value) {
      if (this.disabled) return;
      const list = (Array.isArray(value) ? value : [value]).slice(0, this.values.length);
      if (list.length < this.values.length) return;
      const snapped = list.map((v) => this.snap(Number(v))).sort((a, b) => a - b);
      const next = snapped.map((v, index) => {
        const lower = index > 0 ? snapped[index - 1] + this.step : this.min;
        const upper = index < snapped.length - 1 ? snapped[index + 1] - this.step : this.max;
        return Math.min(this.clampToRange(upper), Math.max(this.clampToRange(lower), v));
      });
      this.values = next;
      this.dispatchChange();
    },

    dispatchChange() {
      const detail = {
        value: this.values.length > 1 ? this.values.slice() : this.values[0],
        values: this.values.slice(),
      };
      this.$dispatch('ui-slider-change', detail);
    },

    percent(value) {
      if (this.max === this.min) return 0;
      return ((value - this.min) / (this.max - this.min)) * 100;
    },

    get rangeStyle() {
      const low = this.percent(this.values[0]);
      const high = this.percent(this.values[this.values.length - 1]);
      return this.orientation === 'vertical'
        ? `bottom: ${low}%; height: ${high - low}%;`
        : `left: ${low}%; width: ${high - low}%;`;
    },

    thumbStyle(index) {
      const position = this.percent(this.values[index]);
      return this.orientation === 'vertical'
        ? `bottom: ${position}%; left: 50%; transform: translate(-50%, 50%);`
        : `left: ${position}%; top: 50%; transform: translate(-50%, -50%);`;
    },

    valueFromPointer(event) {
      const track = this.$refs.track;
      if (!track) return this.min;
      const rect = track.getBoundingClientRect();
      const ratio = this.orientation === 'vertical'
        ? 1 - (event.clientY - rect.top) / Math.max(1, rect.height)
        : (event.clientX - rect.left) / Math.max(1, rect.width);
      return this.snap(this.min + Math.min(1, Math.max(0, ratio)) * (this.max - this.min));
    },

    nearestIndex(value) {
      let best = 0;
      let bestDistance = Infinity;
      this.values.forEach((item, index) => {
        const distance = Math.abs(item - value);
        if (distance < bestDistance) {
          bestDistance = distance;
          best = index;
        }
      });
      return best;
    },

    focusThumb(index) {
      this.$nextTick(() => {
        const thumbs = this.$el.querySelectorAll('[data-slot="slider-thumb"]');
        thumbs[index]?.focus({ preventScroll: true });
      });
    },

    onPointerDown(event) {
      if (this.disabled) return;
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      const thumb = event.target.closest?.('[data-slot="slider-thumb"]');
      let index;
      if (thumb) {
        index = Number(thumb.dataset.index);
      } else {
        const value = this.valueFromPointer(event);
        index = this.values.length === 1 ? 0 : this.nearestIndex(value);
        this.set(index, value);
      }
      this.pointerIndex = index;
      this.dragging = true;
      try {
        this.$el.setPointerCapture(event.pointerId);
      } catch (error) {
        // Pointer capture is not critical for dragging.
      }
      this.focusThumb(index);
      event.preventDefault();
    },

    onPointerMove(event) {
      if (!this.dragging || this.disabled) return;
      this.set(this.pointerIndex, this.valueFromPointer(event));
    },

    onPointerUp(event) {
      if (!this.dragging) return;
      this.dragging = false;
      try {
        this.$el.releasePointerCapture(event.pointerId);
      } catch (error) {
        // Ignore release errors.
      }
    },

    onThumbKeydown(event, index) {
      if (this.disabled) return;
      const step = this.step;
      const bigStep = Math.max(step, (this.max - this.min) / 10);
      const current = this.values[index];
      let next = null;
      switch (event.key) {
        case 'ArrowRight':
        case 'ArrowUp':
          next = current + step;
          break;
        case 'ArrowLeft':
        case 'ArrowDown':
          next = current - step;
          break;
        case 'Home':
          next = this.min;
          break;
        case 'End':
          next = this.max;
          break;
        case 'PageUp':
          next = current + bigStep;
          break;
        case 'PageDown':
          next = current - bigStep;
          break;
        default:
          return;
      }
      event.preventDefault();
      this.set(index, next);
    },
  }));
}
