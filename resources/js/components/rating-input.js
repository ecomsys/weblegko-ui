export function registerRatingInput(Alpine) {
  Alpine.data('uiRatingInput', (options = {}) => ({
    value: options.value ?? 0,
    max: options.max ?? 5,
    hover: 0,
    disabled: !!options.disabled,
    readonly: !!options.readonly,
    invalid: !!options.invalid,
    allowClear: options.allowClear !== false,
    announcement: '',

    init() {
      this.value = Math.max(0, Math.min(this.max, Math.round(this.value)));
    },

    get display() {
      return this.hover > 0 ? this.hover : this.value;
    },

    get tabIndex() {
      return this.value >= 1 ? Math.min(this.max, this.value) : 1;
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-rating-change', {
        detail: { value: this.value },
        bubbles: true,
        composed: true,
      }));
    },

    select(next) {
      if (this.disabled || this.readonly) return;
      const target = Math.max(1, Math.min(this.max, Number(next)));
      const resolved = this.allowClear && this.value === target ? 0 : target;
      if (resolved === this.value) return;
      this.value = resolved;
      this.announcement = resolved > 0 ? 'Rated ' + resolved + ' of ' + this.max : 'Rating cleared';
      this.emit();
    },

    clear() {
      if (this.disabled || this.readonly || this.value === 0) return;
      this.value = 0;
      this.announcement = 'Rating cleared';
      this.emit();
    },

    focusStar(index) {
      const star = this.$el.querySelector('[data-slot="rating-input-star"][data-value="' + index + '"]');
      star?.focus({ preventScroll: true });
    },

    onKeydown(event) {
      if (this.disabled || this.readonly) return;
      const current = this.value >= 1 ? this.value : 1;
      let next = null;

      switch (event.key) {
        case 'ArrowRight':
        case 'ArrowUp':
          next = Math.min(this.max, current + 1);
          break;
        case 'ArrowLeft':
        case 'ArrowDown':
          next = Math.max(1, current - 1);
          break;
        case 'Home':
          next = 1;
          break;
        case 'End':
          next = this.max;
          break;
        case 'Delete':
        case 'Backspace':
          if (this.allowClear) {
            event.preventDefault();
            this.clear();
            this.$nextTick(() => this.focusStar(this.tabIndex));
          }
          return;
        default:
          return;
      }

      event.preventDefault();
      this.value = next;
      this.announcement = 'Rated ' + next + ' of ' + this.max;
      this.emit();
      this.$nextTick(() => this.focusStar(next));
    },
  }));
}
