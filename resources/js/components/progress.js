// Progress: динамическое обновление значения, ARIA и индикатора.
export function registerProgress(Alpine) {
  Alpine.data('uiProgress', (options = {}) => ({
    value: Number(options.value ?? 0),
    max: Number(options.max ?? 100),

    init() {
      // Внешнее обновление: root.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value } }))
      this.$el.addEventListener('ui-progress-set', (event) => {
        if (event.detail && event.detail.value !== undefined) this.setValue(event.detail.value);
      });
      this.sync();
    },

    numeric(value) {
      const number = Number(value);
      return Number.isFinite(number) ? number : 0;
    },

    resolvedMax() {
      return Math.max(0, this.numeric(this.max));
    },

    clamp(value) {
      const max = this.resolvedMax();
      if (max <= 0) return 0;
      return Math.max(0, Math.min(max, this.numeric(value)));
    },

    percentage() {
      const max = this.resolvedMax();
      return max > 0 ? (this.clamp(this.value) / max) * 100 : 0;
    },

    setValue(value) {
      const next = this.clamp(value);
      const changed = next !== this.value;
      this.value = next;
      this.sync();
      if (changed) {
        this.$dispatch('ui-progress-change', {
          value: next,
          max: this.resolvedMax(),
          percentage: this.percentage(),
        });
      }
    },

    sync() {
      const max = this.resolvedMax();
      const value = this.clamp(this.value);
      const percentage = max > 0 ? (value / max) * 100 : 0;

      this.$el.setAttribute('aria-valuemin', '0');
      this.$el.setAttribute('aria-valuemax', String(max));
      this.$el.setAttribute('aria-valuenow', String(value));
      this.$el.dataset.value = String(value);
      this.$el.dataset.max = String(max);

      const indicator = this.$el.querySelector('[data-slot="progress-indicator"]');
      if (indicator) indicator.style.transform = `translateX(-${100 - percentage}%)`;
    },
  }));
}
