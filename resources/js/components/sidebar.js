// Sidebar state shared by SidebarProvider, Sidebar and SidebarTrigger.
function readOpenCookie() {
  if (typeof document === 'undefined') return null;
  const match = document.cookie.match(/(?:^|;\s*)sidebar_state=(true|false)/);
  return match ? match[1] === 'true' : null;
}

export function registerSidebar(Alpine) {
  Alpine.data('uiSidebar', (options = {}) => ({
    open: options.open ?? readOpenCookie() ?? true,
    openMobile: false,
    isMobile: false,
    shortcut: options.shortcut ?? 'b',
    persist: options.persist !== false,
    previouslyFocused: null,

    init() {
      const media = window.matchMedia('(max-width: 767px)');
      this._media = media;
      this.isMobile = media.matches;
      this._onMediaChange = (event) => {
        this.isMobile = event.matches;
        if (!event.matches) this.setOpenMobile(false);
      };
      media.addEventListener('change', this._onMediaChange);

      this._onShortcut = (event) => {
        if (
          this.shortcut &&
          event.key &&
          event.key.toLowerCase() === this.shortcut &&
          (event.metaKey || event.ctrlKey)
        ) {
          event.preventDefault();
          this.toggle();
          return;
        }
        if (event.key === 'Escape' && this.openMobile) {
          event.preventDefault();
          this.setOpenMobile(false);
        }
      };
      window.addEventListener('keydown', this._onShortcut);
    },

    destroy() {
      this._media?.removeEventListener('change', this._onMediaChange);
      window.removeEventListener('keydown', this._onShortcut);
      if (this.openMobile) document.body.style.overflow = '';
    },

    get state() {
      return this.open ? 'expanded' : 'collapsed';
    },

    setOpen(value) {
      this.open = !!value;
      if (this.persist) {
        document.cookie = `sidebar_state=${this.open}; path=/; max-age=${60 * 60 * 24 * 7}; SameSite=Lax`;
      }
    },

    toggle() {
      if (this.isMobile) this.setOpenMobile(!this.openMobile);
      else this.setOpen(!this.open);
    },

    setOpenMobile(value) {
      const next = !!value;
      if (next === this.openMobile) return;
      this.openMobile = next;
      if (this.isMobile) document.body.style.overflow = next ? 'hidden' : '';
      if (next) {
        this.previouslyFocused = document.activeElement;
        this.$nextTick(() => this.focusSidebar());
      } else if (this.previouslyFocused && typeof this.previouslyFocused.focus === 'function') {
        this.previouslyFocused.focus();
        this.previouslyFocused = null;
      }
    },

    sidebarContainer() {
      return this.$root.querySelector('[data-slot="sidebar-container"]');
    },

    focusables() {
      const root = this.sidebarContainer();
      if (!root) return [];
      return [...root.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )].filter((el) => el.offsetParent !== null);
    },

    focusSidebar() {
      const items = this.focusables();
      (items[0] ?? this.sidebarContainer())?.focus?.();
    },

    trapTab(event) {
      if (!this.isMobile || !this.openMobile) return;
      const items = this.focusables();
      if (!items.length) {
        event.preventDefault();
        return;
      }
      const first = items[0];
      const last = items[items.length - 1];
      if (event.shiftKey && (document.activeElement === first || !items.includes(document.activeElement))) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && (document.activeElement === last || !items.includes(document.activeElement))) {
        event.preventDefault();
        first.focus();
      }
    },
  }));
}
