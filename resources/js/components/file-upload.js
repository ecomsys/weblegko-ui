// File Upload: выбор файлов, отправка формы и управление состоянием загрузки.
export function registerFileUpload(Alpine) {
  Alpine.data('uiFileUpload', (options = {}) => ({
    state: ['idle', 'uploading', 'success', 'error'].includes(options.state) ? options.state : 'idle',
    progress: Math.max(0, Math.min(100, Number(options.progress ?? 0) || 0)),
    message: String(options.statusMessage ?? ''),
    action: options.action ?? null,
    disabled: !!options.disabled,
    labels: options.labels ?? { idle: 'Upload', uploading: 'Uploading…' },
    selected: [],
    announcement: '',

    init() {
      this.$nextTick(() => this.syncProgress());
      this.$el.addEventListener('ui-file-upload-set', (event) => this.applyState(event.detail || {}));
    },

    syncProgress() {
      const bar = this.$refs.progress;
      if (bar) bar.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.progress } }));
    },

    applyState(detail) {
      if (detail.state && ['idle', 'uploading', 'success', 'error'].includes(detail.state)) {
        this.state = detail.state;
      }
      if (detail.progress !== undefined) {
        this.progress = Math.max(0, Math.min(100, Number(detail.progress) || 0));
      }
      if (detail.message !== undefined) this.message = String(detail.message ?? '');
      this.syncProgress();
    },

    summary() {
      if (!this.selected.length) return '';
      const names = this.selected.map((file) => file.name).join(', ');
      const count = this.selected.length;
      return count + ' file' + (count === 1 ? '' : 's') + ' selected: ' + names;
    },

    onSelect(event) {
      const files = Array.from(event.target.files || []);
      this.selected = files.map((file) => ({ name: file.name, size: file.size, type: file.type }));
      this.message = '';
      if (this.state !== 'uploading' && this.selected.length) this.state = 'idle';
      this.announcement = this.selected.length
        ? this.selected.length + ' file' + (this.selected.length === 1 ? '' : 's') + ' selected'
        : 'No files selected';
      this.$dispatch('ui-file-upload-change', { count: this.selected.length, files: this.selected });
    },

    onSubmit(event) {
      const proceed = this.$el.dispatchEvent(new CustomEvent('ui-file-upload-submit', {
        detail: { count: this.selected.length, files: this.selected },
        bubbles: true,
        cancelable: true,
      }));
      if (!this.action || !proceed || this.disabled || !this.selected.length || this.state === 'uploading') {
        event.preventDefault();
      }
    },
  }));
}
