// Password Strength: оценка пароля, критерии, показ пароля и обновление Progress.
export function registerPasswordStrength(Alpine) {
  Alpine.data('uiPasswordStrength', (options = {}) => ({
    value: String(options.value ?? ''),
    visible: false,
    minLength: Math.max(1, Number(options.minLength ?? 8) || 8),
    labels: options.labels ?? {},

    checks() {
      const value = this.value;
      return {
        length: [...value].length >= this.minLength,
        lowercase: /[a-z]/.test(value),
        uppercase: /[A-Z]/.test(value),
        digit: /\d/.test(value),
        symbol: /[^A-Za-z0-9]/.test(value),
      };
    },

    met(key) {
      return !!this.checks()[key];
    },

    strengthKey() {
      if (!this.value) return 'none';
      const count = Object.values(this.checks()).filter(Boolean).length;
      if (count <= 1) return 'weak';
      if (count === 2) return 'fair';
      if (count === 3) return 'good';
      return 'strong';
    },

    score() {
      return { none: 0, weak: 1, fair: 2, good: 3, strong: 4 }[this.strengthKey()] ?? 0;
    },

    strengthLabel() {
      const key = this.strengthKey();
      return key === 'none' ? '' : (this.labels[key] ?? '');
    },

    onInput(event) {
      this.value = event.target.value;
      this.update(true);
    },

    update(emit) {
      const key = this.strengthKey();
      const score = this.score();
      const meter = this.$refs.meter;
      if (meter) {
        meter.dataset.strength = key;
        meter.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: score } }));
      }
      if (emit) {
        this.$dispatch('ui-password-strength-change', {
          score,
          max: 4,
          strength: key,
          label: this.strengthLabel(),
          checks: this.checks(),
        });
      }
    },

    toggle() {
      if (this.$refs.input?.disabled) return;
      this.visible = !this.visible;
      this.$nextTick(() => {
        const input = this.$refs.input;
        if (!input) return;
        input.focus();
        const end = input.value.length;
        try { input.setSelectionRange(end, end); } catch (error) { /* ignore */ }
      });
    },
  }));
}
