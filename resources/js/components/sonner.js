// Sonner-style toast notifications.
let activeToaster = null;
const pending = [];
const toasterRegistry = new Map();
let sequence = 0;

export function toast(message, options = {}) {
  const payload = {
    id: options.id ?? `toast-${++sequence}`,
    message: String(message ?? ''),
    description: options.description ?? '',
    type: options.type ?? options.variant ?? 'default',
    duration: options.duration,
    action: options.action ?? null,
  };
  let target = null;
  if (options.toaster) {
    target = toasterRegistry.get(options.toaster) || null;
  }
  if (!target) target = activeToaster;
  if (target) target.add(payload);
  else pending.push(payload);
  return payload.id;
}

for (const type of ['success', 'error', 'info', 'warning', 'loading']) {
  toast[type] = (message, options = {}) => toast(message, { ...options, type });
}

toast.dismiss = (id, options = {}) => {
  const target = options.toaster ? toasterRegistry.get(options.toaster) : null;
  if (target) { target.dismiss(id); return; }
  if (activeToaster) activeToaster.dismiss(id);
  toasterRegistry.forEach((toaster) => { if (toaster !== activeToaster) toaster.dismiss(id); });
};

if (typeof window !== 'undefined') {
  window.toast = toast;
}

export function registerSonner(Alpine) {
  Alpine.magic('toast', () => toast);

  Alpine.data('uiToaster', (options = {}) => ({
    toasts: [],
    position: options.position ?? 'bottom-right',
    duration: options.duration ?? 4000,
    id: options.id ?? '',

    init() {
      activeToaster = this;
      if (this.id) toasterRegistry.set(this.id, this);
      const queued = pending.splice(0);
      queued.forEach((item) => this.add(item));
    },

    destroy() {
      if (activeToaster === this) activeToaster = null;
      if (this.id) toasterRegistry.delete(this.id);
      this.toasts.forEach((item) => clearTimeout(item._timer));
    },

    add(payload) {
      const existing = this.toasts.find((item) => item.id === payload.id);
      const type = payload.type || 'default';
      const duration = payload.duration ?? this.duration;
      if (existing) {
        Object.assign(existing, payload);
        clearTimeout(existing._timer);
        if (duration > 0 && type !== 'loading') {
          existing._timer = setTimeout(() => this.dismiss(existing.id), duration);
        }
        return;
      }
      const item = { ...payload, type, _timer: null };
      this.toasts.unshift(item);
      if (duration > 0 && type !== 'loading') {
        item._timer = setTimeout(() => this.dismiss(item.id), duration);
      }
    },

    dismiss(id) {
      if (id === undefined) {
        this.toasts.forEach((item) => clearTimeout(item._timer));
        this.toasts = [];
        return;
      }
      const item = this.toasts.find((entry) => entry.id === id);
      if (item) clearTimeout(item._timer);
      this.toasts = this.toasts.filter((entry) => entry.id !== id);
    },
  }));
}