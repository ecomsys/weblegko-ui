// Message Scroller: viewport scroll state, jump controls and auto-follow.
export function registerMessageScroller(Alpine) {
  Alpine.data('uiMessageScroller', (options = {}) => ({
    autoScroll: options.autoScroll !== false,
    defaultScrollPosition: options.defaultScrollPosition ?? 'end',
    canScrollStart: false,
    canScrollEnd: false,
    following: true,
    mutationObserver: null,
    viewport: null,
    _onWheel: null,

    init() {
      this.$nextTick(() => {
        const viewport = this.$refs.viewport;
        if (!viewport) return;
        this.viewport = viewport;

        if (this.defaultScrollPosition !== 'start') {
          viewport.scrollTop = viewport.scrollHeight;
        }
        this.update();

        this._onWheel = (event) => {
          const target = viewport;
          if (!target) return;
          // Only pixel-mode deltas are safe to convert between the viewport
          // and the page; leave other modes to the browser.
          if (event.deltaMode !== 0) return;
          const maxScroll = target.scrollHeight - target.clientHeight;
          const nextScrollTop = Math.max(0, Math.min(maxScroll, target.scrollTop + event.deltaY));
          const innerDelta = nextScrollTop - target.scrollTop;
          const remainder = event.deltaY - innerDelta;
          // Only intervene when this wheel crosses the inner boundary.
          if (Math.abs(innerDelta) < 1e-6 || Math.abs(remainder) < 1e-6) return;

          // Scroll the viewport to its boundary synchronously, and defer the
          // parent scroll so it does not cancel the inner scroll.
          event.preventDefault();
          target.scrollTop = nextScrollTop;
          window.scrollBy(0, remainder);
        };
        viewport.addEventListener('wheel', this._onWheel, { passive: false });

        this.mutationObserver = new MutationObserver(() => {
          if (this.autoScroll && this.following) viewport.scrollTop = viewport.scrollHeight;
          this.update();
        });
        this.mutationObserver.observe(viewport, { childList: true, subtree: true, characterData: true });
      });
    },

    destroy() {
      this.mutationObserver?.disconnect();
      const viewport = this.viewport || this.$refs?.viewport;
      if (viewport && this._onWheel) {
        viewport.removeEventListener('wheel', this._onWheel);
      }
      this._onWheel = null;
    },

    update() {
      const viewport = this.viewport || this.$refs.viewport;
      if (!viewport) return;
      this.canScrollStart = viewport.scrollTop > 1;
      this.canScrollEnd = viewport.scrollTop + viewport.clientHeight < viewport.scrollHeight - 1;
      this.following = !this.canScrollEnd;
      this.$dispatch('ui-message-scroller-scroll', {
        start: this.canScrollStart,
        end: this.canScrollEnd,
      });
    },

    onScroll() {
      this.update();
    },

    scrollToEnd() {
      const viewport = this.viewport || this.$refs.viewport;
      if (!viewport) return;
      viewport.scrollTo({ top: viewport.scrollHeight, behavior: 'smooth' });
    },

    scrollToStart() {
      const viewport = this.viewport || this.$refs.viewport;
      if (!viewport) return;
      viewport.scrollTo({ top: 0, behavior: 'smooth' });
    },

    scrollToMessage(messageId) {
      const viewport = this.viewport || this.$refs.viewport;
      if (!viewport) return false;
      const item = viewport.querySelector(`[data-message-id="${CSS.escape(String(messageId))}"]`);
      if (!item) return false;
      const top = item.offsetTop - viewport.offsetTop;
      viewport.scrollTo({ top: Math.max(0, top - 8), behavior: 'smooth' });
      this.$dispatch('ui-message-scroller-jump', { messageId });
      return true;
    },
  }));
}
