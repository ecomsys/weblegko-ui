// Dropzone: перетаскивание файлов, проверка ограничений и синхронизация input.files.
export function registerDropzone(Alpine) {
  Alpine.data('uiDropzone', (options = {}) => ({
    items: [],
    nextId: 1,
    error: '',
    announcement: '',
    dragging: false,
    dragDepth: 0,
    images: !!options.images,
    multiple: options.multiple !== false,

    init() {},

    destroy() {
      this.items.forEach((item) => {
        if (item.previewUrl) {
          try { URL.revokeObjectURL(item.previewUrl); } catch (error) { /* ignore */ }
        }
      });
    },
    accept: options.accept || '',
    maxFiles: options.maxFiles ?? null,
    maxSize: options.maxSize ?? null,
    disabled: !!options.disabled,
    removeLabel: options.removeLabel ?? 'Remove file',
    emptyLabel: options.emptyLabel ?? 'No files selected.',
    messages: options.messages ?? {},

    tokens() {
      return this.accept.split(',').map((token) => token.trim().toLowerCase()).filter(Boolean);
    },

    matchesAccept(file) {
      const tokens = this.tokens();
      if (!tokens.length) return true;
      const name = String(file.name || '').toLowerCase();
      const type = String(file.type || '').toLowerCase();
      return tokens.some((token) => {
        if (token.startsWith('.')) return name.endsWith(token);
        if (token.endsWith('/*')) return type.startsWith(token.slice(0, -1));
        if (token.includes('/')) return type === token;
        return name.endsWith('.' + token);
      });
    },

    formatSize(bytes) {
      if (!bytes || bytes <= 0) return '0 B';
      const units = ['B', 'KB', 'MB', 'GB'];
      const power = Math.min(units.length - 1, Math.floor(Math.log(bytes) / Math.log(1024)));
      const value = bytes / (1024 ** power);
      const text = power === 0 ? String(bytes) : value.toFixed(1).replace(/\.0$/, '');
      return text + ' ' + units[power];
    },

    onDragEnter() {
      if (this.disabled) return;
      this.dragDepth += 1;
      this.dragging = true;
    },

    onDragOver() {
      if (this.disabled) return;
      this.dragging = true;
    },

    onDragLeave() {
      if (this.disabled) return;
      this.dragDepth = Math.max(0, this.dragDepth - 1);
      if (this.dragDepth === 0) this.dragging = false;
    },

    onDrop(event) {
      this.dragDepth = 0;
      this.dragging = false;
      if (this.disabled) return;
      this.addFiles(event.dataTransfer ? event.dataTransfer.files : []);
    },

    onSelect(event) {
      if (this.disabled) return;
      this.addFiles(event.target.files);
    },

    addFiles(fileList) {
      const incoming = Array.from(fileList || []);
      if (!incoming.length) return;

      const items = this.multiple ? this.items.slice() : [];
      const errors = [];

      for (const file of incoming) {
        if (!this.matchesAccept(file)) {
          errors.push((this.messages.wrongType ?? 'This file type is not allowed.') + ' ' + file.name);
          continue;
        }
        if (this.maxSize && file.size > this.maxSize) {
          errors.push((this.messages.tooLarge ?? 'The file is too large.') + ' ' + file.name);
          continue;
        }
        if (this.maxFiles && items.length >= this.maxFiles) {
          errors.push(this.messages.tooMany ?? 'Too many files selected.');
          break;
        }
        const item = {
          id: this.nextId++,
          file,
          name: file.name,
          size: file.size,
          sizeLabel: this.formatSize(file.size),
          previewUrl: null,
        };
        if (this.images && file.type && file.type.startsWith('image/')) {
          try { item.previewUrl = URL.createObjectURL(file); } catch (error) { item.previewUrl = null; }
        }
        items.push(item);
        if (!this.multiple) break;
      }

      this.items = items;
      this.error = errors.join(' ');
      this.syncInput();
      this.announcement = items.length
        ? items.length + ' file' + (items.length === 1 ? '' : 's') + ' selected'
        : 'No files selected';
      if (errors.length) {
        this.$dispatch('ui-dropzone-reject', { errors });
      }
      this.emit();
    },

    remove(index) {
      if (this.disabled) return;
      const item = this.items[index];
      if (item && item.previewUrl) {
        try { URL.revokeObjectURL(item.previewUrl); } catch (error) { /* ignore */ }
      }
      const next = this.items.filter((_, i) => i !== index);
      if (next.length === this.items.length) return;
      this.items = next;
      this.error = '';
      this.syncInput();
      this.announcement = next.length
        ? next.length + ' file' + (next.length === 1 ? '' : 's') + ' selected'
        : 'No files selected';
      this.emit();
    },

    syncInput() {
      const input = this.$refs.input;
      if (!input) return;
      const files = this.items.map((item) => item.file);
      try {
        const transfer = new DataTransfer();
        files.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;
      } catch (error) {
        if (files.length === 0) input.value = '';
      }
    },

    emit() {
      this.$dispatch('ui-dropzone-change', {
        count: this.items.length,
        files: this.items.map((item) => ({ name: item.name, size: item.size })),
      });
    },
  }));
}
