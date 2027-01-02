// Video player: emits playback events with a small shared detail payload.
export function registerVideoPlayer(Alpine) {
  Alpine.data('uiVideoPlayer', (options = {}) => ({
    src: options.src ?? '',

    state() {
      const video = this.$refs.video;
      return {
        src: this.src,
        currentTime: video?.currentTime ?? 0,
        duration: Number.isFinite(video?.duration) ? video.duration : 0,
        muted: !!video?.muted,
        paused: video ? !!video.paused : true,
      };
    },

    emit(name = 'play') {
      const detail = this.state();
      if (name === 'play') detail.paused = false;
      if (name === 'pause' || name === 'ended') detail.paused = true;
      this.$el.dispatchEvent(new CustomEvent('ui-video-' + name, {
        detail,
        bubbles: true,
        composed: true,
      }));
    },

    togglePlay() {
      const video = this.$refs.video;
      if (!video) return;
      if (video.paused) {
        const promise = video.play();
        if (promise && typeof promise.catch === 'function') promise.catch(() => {});
      } else {
        video.pause();
      }
    },
  }));
}
