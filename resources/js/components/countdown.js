// Countdown: обратный отсчёт по секундам, завершение и паддинг чисел.
export function registerCountdown(Alpine) {
  Alpine.data('uiCountdown', (options = {}) => ({
    remaining: Math.max(0, Number(options.remaining ?? 0) || 0),
    showDays: options.showDays !== false,
    showHours: options.showHours !== false,
    showMinutes: options.showMinutes !== false,
    showSeconds: options.showSeconds !== false,
    expiredLabel: options.expiredLabel ?? 'Time is up',
    label: options.label ?? 'Countdown',
    units: { days: 0, hours: 0, minutes: 0, seconds: 0 },
    expired: false,
    endAt: 0,
    timer: null,
    announcement: '',

    init() {
      this.expired = this.remaining <= 0;
      this.units = this.computeUnits(this.remaining);
      if (this.expired) return;
      this.endAt = Date.now() + this.remaining * 1000;
      this.timer = setInterval(() => this.tick(), 250);
      this.onPageHide = () => this.destroy();
      window.addEventListener('pagehide', this.onPageHide);
    },

    destroy() {
      if (this.onPageHide) {
        window.removeEventListener('pagehide', this.onPageHide);
        this.onPageHide = null;
      }
      if (this.timer) {
        clearInterval(this.timer);
        this.timer = null;
      }
    },

    computeUnits(totalSeconds) {
      let left = Math.max(0, Math.floor(totalSeconds));
      let days = 0;
      let hours = 0;
      let minutes = 0;
      let seconds = 0;
      if (this.showDays) {
        days = Math.floor(left / 86400);
        left %= 86400;
      }
      if (this.showHours) {
        hours = Math.floor(left / 3600);
        left %= 3600;
      }
      if (this.showMinutes) {
        minutes = Math.floor(left / 60);
        left %= 60;
      }
      if (this.showSeconds) seconds = left;
      return { days, hours, minutes, seconds };
    },

    tick() {
      const leftMs = this.endAt - Date.now();
      if (leftMs <= 0) {
        this.units = { days: 0, hours: 0, minutes: 0, seconds: 0 };
        this.expired = true;
        this.announcement = this.expiredLabel;
        if (this.timer) {
          clearInterval(this.timer);
          this.timer = null;
        }
        this.$dispatch('ui-countdown-complete', { label: this.label });
        return;
      }
      this.units = this.computeUnits(Math.ceil(leftMs / 1000));
    },

    pad(value) {
      return String(Math.max(0, Number(value) || 0)).padStart(2, '0');
    },
  }));
}
