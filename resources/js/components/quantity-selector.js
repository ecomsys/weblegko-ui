export function registerQuantitySelector(Alpine) {
  Alpine.data('uiQuantitySelector', (options = {}) => ({
    value: options.value ?? 1,
    min: Number.isFinite(Number(options.min)) ? Number(options.min) : 1,
    max: options.max === null || options.max === undefined || options.max === '' ? null : Number(options.max),
    step: Math.max(1, Number(options.step) || 1),
    disabled: !!options.disabled,
    readonly: !!options.readonly,
    invalid: !!options.invalid,
    announcement: '',

    init() {
      if (this.max !== null && this.max < this.min) this.max = this.min;
      this.value = this.clamp(Math.round(Number(this.value)) || this.min);
    },

    clamp(next) {
      let safe = Number.isFinite(next) ? Math.round(next) : this.min;
      if (this.max !== null) safe = Math.min(this.max, safe);
      return Math.max(this.min, safe);
    },

    get canDecrease() {
      return !this.disabled && !this.readonly && this.value - this.step >= this.min;
    },

    get canIncrease() {
      return !this.disabled && !this.readonly && (this.max === null || this.value + this.step <= this.max);
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-quantity-change', {
        detail: { value: this.value },
        bubbles: true,
        composed: true,
      }));
    },

    commit(next) {
      if (this.disabled || this.readonly) return;
      const safe = this.clamp(next);
      if (safe === this.value) return;
      this.value = safe;
      this.announcement = 'Quantity ' + safe;
      this.emit();
    },

    decrease() {
      if (!this.canDecrease) return;
      this.commit(this.value - this.step);
    },

    increase() {
      if (!this.canIncrease) return;
      this.commit(this.value + this.step);
    },

    onInput(event) {
      if (this.disabled || this.readonly) return;
      const digits = String(event.target.value).replace(/[^\d-]/g, '');
      if (digits === '' || digits === '-') return;
      const parsed = parseInt(digits, 10);
      if (Number.isNaN(parsed)) return;
      this.value = parsed;
      this.emit();
    },

    onBlur(event) {
      if (this.disabled || this.readonly) {
        if (event.target) event.target.value = String(this.value);
        return;
      }
      const safe = this.clamp(Number(this.value));
      this.value = safe;
      if (event.target) event.target.value = String(safe);
    },

    onKeydown(event) {
      if (this.disabled || this.readonly) return;
      if (event.key === 'ArrowUp') {
        event.preventDefault();
        this.increase();
      } else if (event.key === 'ArrowDown') {
        event.preventDefault();
        this.decrease();
      }
    },
  }));
}
