// Copy to Clipboard: копирование текста или содержимого элемента с обратной связью.
export function registerCopyToClipboard(Alpine) {
  Alpine.data('uiCopyToClipboard', (options = {}) => ({
    text: String(options.text ?? ''),
    target: options.target ?? null,
    timeout: Math.max(300, Number(options.timeout ?? 1800) || 1800),
    labels: options.labels ?? { copy: 'Copy', copied: 'Copied', error: 'Copy failed' },
    disabled: !!options.disabled,
    state: 'idle',
    announcement: '',
    timer: null,

    destroy() {
      if (this.timer) clearTimeout(this.timer);
    },

    currentLabel() {
      return this.labels[this.state] ?? this.labels.copy ?? 'Copy';
    },

    resolveText() {
      if (this.text !== '') return this.text;
      if (this.target) {
        try {
          const element = document.querySelector(this.target);
          return element ? (element.textContent || '').trim() : '';
        } catch (error) {
          return '';
        }
      }
      return '';
    },

    async copy() {
      if (this.disabled || this.state === 'copied') return;
      if (this.timer) clearTimeout(this.timer);
      const value = this.resolveText();
      if (!value) {
        this.fail(value);
        return;
      }
      let ok = false;
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(value);
          ok = true;
        } else {
          ok = this.legacyCopy(value);
        }
      } catch (error) {
        ok = false;
      }
      if (!ok) {
        this.fail(value);
        return;
      }
      this.state = 'copied';
      this.announcement = this.labels.copied ?? 'Copied';
      this.$dispatch('ui-copy', { text: value, success: true });
      this.timer = setTimeout(() => {
        this.state = 'idle';
        this.announcement = '';
        this.timer = null;
      }, this.timeout);
    },

    fail(value) {
      this.state = 'error';
      this.announcement = this.labels.error ?? 'Copy failed';
      this.$dispatch('ui-copy', { text: value, success: false });
      this.timer = setTimeout(() => {
        this.state = 'idle';
        this.announcement = '';
        this.timer = null;
      }, this.timeout);
    },

    legacyCopy(value) {
      const area = document.createElement('textarea');
      area.value = value;
      area.setAttribute('readonly', '');
      area.style.position = 'fixed';
      area.style.opacity = '0';
      document.body.appendChild(area);
      area.select();
      let ok = false;
      try { ok = document.execCommand('copy'); } catch (error) { ok = false; }
      document.body.removeChild(area);
      return ok;
    },
  }));
}
