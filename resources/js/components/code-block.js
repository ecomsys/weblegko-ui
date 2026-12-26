// Code Block: copy button with transient "Copied" state.
export function registerCodeBlock(Alpine) {
  Alpine.data('uiCopyButton', (options = {}) => ({
    value: String(options.value ?? ''),
    copied: false,
    timer: null,

    destroy() {
      clearTimeout(this.timer);
    },

    async copy() {
      try {
        if (navigator.clipboard?.writeText) {
          await navigator.clipboard.writeText(this.value);
        } else {
          const area = document.createElement('textarea');
          area.value = this.value;
          area.setAttribute('readonly', '');
          area.style.position = 'fixed';
          area.style.opacity = '0';
          document.body.appendChild(area);
          area.select();
          document.execCommand('copy');
          area.remove();
        }
        this.copied = true;
        this.$dispatch('ui-copied', { value: this.value });
        clearTimeout(this.timer);
        this.timer = setTimeout(() => { this.copied = false; }, 2000);
      } catch (error) {
        this.copied = false;
      }
    },
  }));
}
