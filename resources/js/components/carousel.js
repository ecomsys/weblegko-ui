// Carousel: scroll-snap track with previous/next, keyboard and scroll-state support.
export function registerCarousel(Alpine) {
  Alpine.data('uiCarousel', (options = {}) => ({
    orientation: options.orientation === 'vertical' ? 'vertical' : 'horizontal',
    canPrev: false,
    canNext: false,
    track: null,
    onScroll: null,
    resizeObserver: null,

    init() {
      this.$nextTick(() => {
        this.track = this.$refs.track;
        if (!this.track) return;
        this.onScroll = () => this.update();
        this.track.addEventListener('scroll', this.onScroll, { passive: true });
        this.resizeObserver = new ResizeObserver(() => this.update());
        this.resizeObserver.observe(this.track);
        this.update();
      });
    },

    destroy() {
      if (this.track && this.onScroll) this.track.removeEventListener('scroll', this.onScroll);
      this.resizeObserver?.disconnect();
    },

    isVertical() {
      return this.orientation === 'vertical';
    },

    axisScroll() {
      const track = this.$refs.track;
      if (!track) return 0;
      return this.isVertical() ? track.scrollTop : track.scrollLeft;
    },

    axisClient() {
      const track = this.$refs.track;
      if (!track) return 0;
      return this.isVertical() ? track.clientHeight : track.clientWidth;
    },

    axisScrollSize() {
      const track = this.$refs.track;
      if (!track) return 0;
      return this.isVertical() ? track.scrollHeight : track.scrollWidth;
    },

    update() {
      const track = this.$refs.track;
      if (!track) return;
      const pos = this.axisScroll();
      const client = this.axisClient();
      const size = this.axisScrollSize();
      this.canPrev = pos > 1;
      this.canNext = pos + client < size - 1;
    },

    itemStarts() {
      const track = this.$refs.track;
      if (!track) return [];
      const trackRect = track.getBoundingClientRect();
      const items = [...track.querySelectorAll('[data-slot="carousel-item"]')];
      return items.map((item) => {
        const rect = item.getBoundingClientRect();
        const pos = this.isVertical()
          ? rect.top - trackRect.top + track.scrollTop
          : rect.left - trackRect.left + track.scrollLeft;
        return pos;
      });
    },

    scrollToPosition(pos) {
      const track = this.$refs.track;
      if (!track) return;
      if (this.isVertical()) {
        track.scrollTo({ top: pos, behavior: 'smooth' });
      } else {
        track.scrollTo({ left: pos, behavior: 'smooth' });
      }
    },

    scrollByStep(direction) {
      const track = this.$refs.track;
      if (!track) return;
      const starts = this.itemStarts();
      if (!starts.length) {
        const fallback = this.isVertical() ? track.clientHeight * 0.8 : track.clientWidth * 0.8;
        this.scrollToPosition(this.axisScroll() + direction * fallback);
        return;
      }
      const current = this.axisScroll();
      const epsilon = 4;
      let target = null;
      if (direction > 0) {
        target = starts.find((s) => s > current + epsilon);
        if (target === undefined) target = starts[starts.length - 1];
      } else {
        for (let i = starts.length - 1; i >= 0; i--) {
          if (starts[i] < current - epsilon) { target = starts[i]; break; }
        }
        if (target === null) target = starts[0];
      }
      // Clamp to valid range.
      const max = this.axisScrollSize() - this.axisClient();
      if (target > max) target = max;
      if (target < 0) target = 0;
      this.scrollToPosition(target);
    },

    prev() {
      this.scrollByStep(-1);
    },

    next() {
      this.scrollByStep(1);
    },

    scrollToEdge(edge) {
      const track = this.$refs.track;
      if (!track) return;
      if (this.isVertical()) {
        track.scrollTo({ top: edge === 'start' ? 0 : track.scrollHeight, behavior: 'smooth' });
      } else {
        track.scrollTo({ left: edge === 'start' ? 0 : track.scrollWidth, behavior: 'smooth' });
      }
    },

    onKeydown(event) {
      const prevKey = this.isVertical() ? 'ArrowUp' : 'ArrowLeft';
      const nextKey = this.isVertical() ? 'ArrowDown' : 'ArrowRight';
      if (event.key === prevKey) { event.preventDefault(); this.prev(); }
      else if (event.key === nextKey) { event.preventDefault(); this.next(); }
      else if (event.key === 'Home') { event.preventDefault(); this.scrollToEdge('start'); }
      else if (event.key === 'End') { event.preventDefault(); this.scrollToEdge('end'); }
    },
  }));
}
