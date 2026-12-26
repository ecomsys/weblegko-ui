const setupDone = new WeakSet();

function els(root) {
  const viewport = root.querySelector('[data-slot="scroll-area-viewport"]');
  const vTrack = root.querySelector('[data-orientation="vertical"]');
  const vThumb = vTrack ? vTrack.querySelector('[data-slot="scroll-area-thumb"]') : null;
  const hTrack = root.querySelector('[data-orientation="horizontal"]');
  const hThumb = hTrack ? hTrack.querySelector('[data-slot="scroll-area-thumb"]') : null;
  return { viewport, vTrack, vThumb, hTrack, hThumb };
}

function isHoverMode(root) {
  return root.getAttribute('data-scrollbar-visibility') === 'hover';
}

function update(root) {
  const { viewport, vTrack, vThumb, hTrack, hThumb } = els(root);
  if (!viewport || !vTrack || !vThumb || !hTrack || !hThumb) return;

  const vOverflow = viewport.scrollHeight > viewport.clientHeight + 1;
  const hOverflow = viewport.scrollWidth > viewport.clientWidth + 1;

  if (vOverflow) {
    vTrack.style.display = '';
    const trackSize = vTrack.clientHeight;
    const ratio = viewport.clientHeight / viewport.scrollHeight;
    const thumbSize = Math.max(16, trackSize * ratio);
    const maxScroll = viewport.scrollHeight - viewport.clientHeight;
    const scrollRatio = maxScroll > 0 ? viewport.scrollTop / maxScroll : 0;
    const maxThumb = trackSize - thumbSize;
    vThumb.style.height = thumbSize + 'px';
    vThumb.style.transform = 'translateY(' + (maxThumb * scrollRatio) + 'px)';
  } else {
    vTrack.style.display = 'none';
  }

  if (hOverflow) {
    hTrack.style.display = '';
    const trackSize = hTrack.clientWidth;
    const ratio = viewport.clientWidth / viewport.scrollWidth;
    const thumbSize = Math.max(16, trackSize * ratio);
    const maxScroll = viewport.scrollWidth - viewport.clientWidth;
    const scrollRatio = maxScroll > 0 ? viewport.scrollLeft / maxScroll : 0;
    const maxThumb = trackSize - thumbSize;
    hThumb.style.width = thumbSize + 'px';
    hThumb.style.transform = 'translateX(' + (maxThumb * scrollRatio) + 'px)';
  } else {
    hTrack.style.display = 'none';
  }
}

function markActive(root) {
  if (!isHoverMode(root)) return;
  root.setAttribute('data-scrollbar-state', 'active');
  if (root._scrollAreaTimer) clearTimeout(root._scrollAreaTimer);
  root._scrollAreaTimer = setTimeout(() => {
    root.removeAttribute('data-scrollbar-state');
  }, 1200);
}

function startDrag(root, event, vertical) {
  event.preventDefault();
  const { viewport, vTrack, vThumb, hTrack, hThumb } = els(root);
  const track = vertical ? vTrack : hTrack;
  const thumb = vertical ? vThumb : hThumb;
  if (!viewport || !track || !thumb) return;

  if (isHoverMode(root)) {
    root.setAttribute('data-scrollbar-dragging', 'true');
  }

  const prevUserSelect = document.body.style.userSelect;
  document.body.style.userSelect = 'none';

  const thumbRect = thumb.getBoundingClientRect();
  const trackRect = track.getBoundingClientRect();
  const thumbSize = vertical ? thumb.offsetHeight : thumb.offsetWidth;
  const trackSize = vertical ? track.clientHeight : track.clientWidth;

  let pointerOffset;
  if (event.target === track) {
    pointerOffset = thumbSize / 2;
  } else {
    pointerOffset = vertical
      ? event.clientY - thumbRect.top
      : event.clientX - thumbRect.left;
  }

  const onMove = (ev) => {
    const currentTrackRect = track.getBoundingClientRect();
    const pos = vertical
      ? ev.clientY - currentTrackRect.top - pointerOffset
      : ev.clientX - currentTrackRect.left - pointerOffset;
    const maxPos = trackSize - thumbSize;
    const clamped = Math.max(0, Math.min(maxPos, pos));
    const ratio = maxPos > 0 ? clamped / maxPos : 0;
    const maxScroll = vertical
      ? viewport.scrollHeight - viewport.clientHeight
      : viewport.scrollWidth - viewport.clientWidth;
    if (vertical) viewport.scrollTop = ratio * maxScroll;
    else viewport.scrollLeft = ratio * maxScroll;
  };

  const onUp = (ev) => {
    track.removeEventListener('pointermove', onMove);
    track.removeEventListener('pointerup', onUp);
    track.removeEventListener('pointercancel', onUp);
    try { track.releasePointerCapture(ev.pointerId); } catch (e) {}
    if (isHoverMode(root)) root.removeAttribute('data-scrollbar-dragging');
    document.body.style.userSelect = prevUserSelect;
  };

  try { track.setPointerCapture(event.pointerId); } catch (e) {}
  track.addEventListener('pointermove', onMove);
  track.addEventListener('pointerup', onUp);
  track.addEventListener('pointercancel', onUp);
  onMove(event);
}

function setup(root) {
  if (!root || setupDone.has(root)) return;
  setupDone.add(root);

  const { viewport } = els(root);
  if (!viewport) return;

  viewport.addEventListener('scroll', () => {
    update(root);
    markActive(root);
  }, { passive: true });

  const ro = new ResizeObserver(() => update(root));
  ro.observe(viewport);
  ro.observe(root);
  if (viewport.firstElementChild) ro.observe(viewport.firstElementChild);

  const mo = new MutationObserver(() => update(root));
  mo.observe(viewport, { childList: true, subtree: true, characterData: true });

  const vTrack = root.querySelector('[data-orientation="vertical"]');
  const hTrack = root.querySelector('[data-orientation="horizontal"]');
  if (vTrack) vTrack.addEventListener('pointerdown', (e) => startDrag(root, e, true));
  if (hTrack) hTrack.addEventListener('pointerdown', (e) => startDrag(root, e, false));

  update(root);
}

export { setup as setupScrollArea };

export function registerScrollArea(Alpine) {
  if (!Alpine) return;

  Alpine.data('scrollArea', () => ({
    init() {
      this.$nextTick(() => setup(this.$el));
    },
  }));
}
