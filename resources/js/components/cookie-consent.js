// Cookie Consent: баннер согласия и окно настроек категорий cookies.
export function registerCookieConsent(Alpine) {
  Alpine.data('uiCookieConsent', (options = {}) => ({
    storageKey: options.storageKey || 'weblegko-cookie-consent',
    expires: Math.max(1, Number(options.expires ?? 365) || 365),
    showPreferences: options.showPreferences !== false,
    categories: Array.isArray(options.categories) ? options.categories : [],
    labels: options.labels || {},
    visible: false,
    open: false,
    state: {},

    init() {
      this.state = {};
      this.categories.forEach((category) => {
        this.state[category.key] = category.required ? true : !!category.default;
      });
      this.restore();
    },

    destroy() {},

    restore() {
      try {
        const stored = localStorage.getItem(this.storageKey);
        if (!stored) {
          this.visible = true;
          return;
        }
        const parsed = JSON.parse(stored);
        if (!parsed || typeof parsed !== 'object') {
          this.visible = true;
          return;
        }
        const updatedAt = Number(parsed.updatedAt || 0);
        const maxAge = this.expires * 24 * 60 * 60 * 1000;
        if (updatedAt && Date.now() - updatedAt > maxAge) {
          this.visible = true;
          return;
        }
        this.categories.forEach((category) => {
          if (Object.prototype.hasOwnProperty.call(parsed, category.key)) {
            this.state[category.key] = category.required ? true : !!parsed[category.key];
          }
        });
        this.visible = false;
      } catch (error) {
        this.visible = true;
      }
    },

    persist(value) {
      const consent = Object.assign({ updatedAt: Date.now() }, value);
      try { localStorage.setItem(this.storageKey, JSON.stringify(consent)); } catch (error) { /* ignore */ }
      this.visible = false;
      this.open = false;
      this.$dispatch('ui-cookie-consent', { consent });
    },

    accept() {
      const consent = { status: 'accepted', necessary: true };
      this.categories.forEach((category) => { consent[category.key] = true; this.state[category.key] = true; });
      this.persist(consent);
    },

    reject() {
      const consent = { status: 'rejected', necessary: true };
      this.categories.forEach((category) => {
        consent[category.key] = !!category.required;
        this.state[category.key] = !!category.required;
      });
      this.persist(consent);
    },

    show() {
      this.visible = true;
    },

    openPreferences() {
      this.open = true;
      this.$nextTick(() => {
        const dialog = this.$el.querySelector('[data-slot="cookie-preferences"]');
        const first = dialog ? dialog.querySelector('input[type="checkbox"]:not([disabled]), button') : null;
        first?.focus();
      });
    },

    close() {
      this.open = false;
    },

    acceptAll() {
      this.categories.forEach((category) => { this.state[category.key] = true; });
    },

    rejectAll() {
      this.categories.forEach((category) => { this.state[category.key] = !!category.required; });
    },

    save() {
      const consent = { status: 'custom', necessary: true };
      this.categories.forEach((category) => {
        consent[category.key] = !!this.state[category.key];
      });
      this.persist(consent);
    },

    reset() {
      try { localStorage.removeItem(this.storageKey); } catch (error) { /* ignore */ }
      this.state = {};
      this.categories.forEach((category) => {
        this.state[category.key] = category.required ? true : !!category.default;
      });
      this.visible = true;
      this.open = false;
      this.$dispatch('ui-cookie-consent-reset', {});
    },
  }));
}