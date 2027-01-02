export function registerColorSwatches(Alpine) {
  Alpine.data('uiColorSwatches', (options = {}) => ({
    value: options.value ?? null,
    optionsList: Array.isArray(options.options) ? options.options : [],
    disabled: !!options.disabled,
    readonly: !!options.readonly,
    announcement: '',

    init() {
      if (this.value !== null && !this.optionsList.some((opt) => opt.value === this.value)) {
        this.value = null;
      }
    },

    get enabledIndexes() {
      return this.optionsList
        .map((opt, index) => (this.isDisabled(opt.value) ? -1 : index))
        .filter((index) => index >= 0);
    },

    get tabIndex() {
      const selectedIndex = this.optionsList.findIndex((opt) => opt.value === this.value && !this.isDisabled(opt.value));
      if (selectedIndex >= 0) return selectedIndex;
      return this.enabledIndexes.length ? this.enabledIndexes[0] : 0;
    },

    isDisabled(value) {
      if (this.disabled) return true;
      const option = this.optionsList.find((opt) => opt.value === value);
      return !option || !!option.disabled;
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-color-change', {
        detail: { value: this.value },
        bubbles: true,
        composed: true,
      }));
    },

    select(next) {
      if (this.disabled || this.readonly || this.isDisabled(next)) return;
      if (next === this.value) return;
      this.value = next;
      const option = this.optionsList.find((opt) => opt.value === next);
      this.announcement = (option?.label || next) + ' selected';
      this.emit();
    },

    focusSwatch(value) {
      const swatch = this.$el.querySelector('[data-slot="color-swatch"][data-value="' + CSS.escape(value) + '"]');
      swatch?.focus({ preventScroll: true });
    },

    onKeydown(event) {
      if (this.disabled || this.readonly) return;
      const enabled = this.enabledIndexes;
      if (!enabled.length) return;
      const currentIndex = this.optionsList.findIndex((opt) => opt.value === this.value);
      let position = enabled.indexOf(currentIndex);
      if (position === -1) position = 0;
      let nextPosition = position;

      switch (event.key) {
        case 'ArrowRight':
        case 'ArrowDown':
          nextPosition = (position + 1) % enabled.length;
          break;
        case 'ArrowLeft':
        case 'ArrowUp':
          nextPosition = (position - 1 + enabled.length) % enabled.length;
          break;
        case 'Home':
          nextPosition = 0;
          break;
        case 'End':
          nextPosition = enabled.length - 1;
          break;
        default:
          return;
      }

      event.preventDefault();
      const nextOption = this.optionsList[enabled[nextPosition]];
      this.select(nextOption.value);
      this.$nextTick(() => this.focusSwatch(nextOption.value));
    },
  }));
}
