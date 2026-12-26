// Input OTP: one hidden input with visible character slots.
export function registerInputOtp(Alpine) {
  Alpine.data('uiInputOtp', (options = {}) => ({
    value: String(options.value ?? ''),
    length: Number(options.length ?? 6) || 6,
    pattern: options.pattern || '',
    disabled: !!options.disabled,
    focused: false,
    activeIndex: 0,
    caretIndex: 0,

    init() {
      this.activeIndex = Math.min(this.value.length, this.length - 1);
      this.caretIndex = Math.min(this.value.length, this.length - 1);
    },

    sanitize(raw) {
      let next = String(raw ?? '').replace(/\s+/g, '');
      if (this.pattern) {
        try {
          const re = new RegExp('^(?:' + this.pattern + ')$');
          next = [...next].filter((char) => re.test(char)).join('');
        } catch {
          // Ignore invalid patterns.
        }
      }
      return next.slice(0, this.length);
    },

    sync() {
      const input = this.$refs.input;
      if (input) {
        input.value = this.value;
        const pos = Math.min(this.value.length, this.length);
        try { input.setSelectionRange(pos, pos); } catch {}
      }
      this.activeIndex = this.value.length >= this.length ? this.length - 1 : this.value.length;
      this.caretIndex = this.activeIndex;
      this.$dispatch('ui-input-otp-change', { value: this.value });
    },

    onInput(event) {
      this.value = this.sanitize(event.target.value);
      this.sync();
    },

    onKeyup() {
      const input = this.$refs.input;
      if (!input) return;
      const pos = Math.min(input.selectionStart ?? this.value.length, this.length - 1);
      this.activeIndex = Math.max(0, pos);
    },

    onFocus() {
      this.focused = true;
      const input = this.$refs.input;
      const pos = Math.min(input?.selectionStart ?? this.value.length, this.length - 1);
      this.activeIndex = Math.max(0, pos);
    },

    onBlur() {
      this.focused = false;
    },

    onPaste(event) {
      event.preventDefault();
      const text = event.clipboardData?.getData('text') ?? '';
      const clean = this.sanitize(text);
      // Код целиком заменяет значение, один символ вставляется в позицию курсора.
      if (clean.length > 1) {
        this.value = clean;
        this.sync();
        return;
      }
      const input = this.$refs.input;
      const start = input?.selectionStart ?? this.value.length;
      const end = input?.selectionEnd ?? this.value.length;
      this.value = this.sanitize(this.value.slice(0, start) + clean + this.value.slice(end));
      this.sync();
    },

    onKeydown(event) {
      if (event.key === ' ') event.preventDefault();
      if (event.key === 'ArrowLeft' || event.key === 'ArrowRight' || event.key === 'Home' || event.key === 'End') {
        this.$nextTick(() => this.onKeyup());
      }
    },

    focusInput() {
      if (this.disabled) return;
      this.$refs.input?.focus();
    },
  }));
}
