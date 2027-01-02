// Stats Counter: анимация числа при появлении в зоне видимости.
export function registerStatsCounter(Alpine) {
  Alpine.data('uiStatsCounter', (options = {}) => ({
    target: Number(options.value ?? 0) || 0,
    duration: Math.max(0, Number(options.duration ?? 1200) || 0),
    decimals: Math.max(0, Number(options.decimals ?? 0) || 0),
    prefix: options.prefix ?? '',
    suffix: options.suffix ?? '',
    animated: options.animated !== false,
    value: 0,
    started: false,
    observer: null,
    raf: null,

    init() {
      const reduced = typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!this.animated || reduced) {
        this.value = this.target;
        return;
      }
      if (typeof IntersectionObserver === 'undefined') {
        this.animate();
        return;
      }
      this.observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting && !this.started) {
            this.started = true;
            this.animate();
            if (this.observer) {
              this.observer.disconnect();
              this.observer = null;
            }
          }
        });
      }, { threshold: 0.3 });
      this.observer.observe(this.$el);
    },

    destroy() {
      if (this.observer) this.observer.disconnect();
      if (this.raf) cancelAnimationFrame(this.raf);
    },

    animate() {
      const start = performance.now();
      const from = 0;
      const to = this.target;
      const step = (now) => {
        const progress = this.duration > 0 ? Math.min(1, (now - start) / this.duration) : 1;
        const eased = 1 - Math.pow(1 - progress, 3);
        this.value = from + (to - from) * eased;
        if (progress < 1) {
          this.raf = requestAnimationFrame(step);
        } else {
          this.value = to;
          this.$dispatch('ui-stats-complete', { value: to });
        }
      };
      this.raf = requestAnimationFrame(step);
    },

    display() {
      return this.prefix + this.value.toFixed(this.decimals) + this.suffix;
    },
  }));
}
