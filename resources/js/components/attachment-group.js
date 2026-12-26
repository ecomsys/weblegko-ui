const setupDone = new WeakSet();

function reducedMotion() {
  return typeof window !== 'undefined' && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function isInteractive(target) {
  if (!target || !target.closest) return false;
  return !!target.closest('button, a, input, textarea, select, [role="button"], [role="link"], [data-slot="attachment-action"], [data-slot="attachment-trigger"]');
}

function maxScroll(el) {
  return Math.max(0, el.scrollWidth - el.clientWidth);
}

function clamp(value, min, max) {
  return Math.max(min, Math.min(max, value));
}

function setup(el) {
  if (!el || setupDone.has(el)) return null;
  setupDone.add(el);
  el.dataset.agReady = '1';

  const state = {
    pointerId: null,
    startX: 0,
    startScroll: 0,
    lastX: 0,
    lastTime: 0,
    velocity: 0,
    moved: false,
    dragging: false,
    dragged: false,
    rafId: null,
  };

  function cancelInertia() {
    if (state.rafId) {
      cancelAnimationFrame(state.rafId);
      state.rafId = null;
    }
  }

  function onPointerDown(event) {
    if (event.button !== 0) return;
    if (event.pointerType && event.pointerType !== 'mouse') return;
    if (isInteractive(event.target)) return;

    cancelInertia();
    state.pointerId = event.pointerId;
    state.startX = event.clientX;
    state.startScroll = el.scrollLeft;
    state.lastX = event.clientX;
    state.lastTime = performance.now();
    state.velocity = 0;
    state.moved = false;
    state.dragging = false;

    try { el.setPointerCapture(event.pointerId); } catch (e) {}
    window.addEventListener('pointermove', onPointerMove, { passive: false });
    window.addEventListener('pointerup', onPointerUp);
    window.addEventListener('pointercancel', onPointerUp);
  }

  function onPointerMove(event) {
    if (event.pointerId !== state.pointerId) return;
    const dx = event.clientX - state.startX;

    if (!state.dragging && Math.abs(dx) > 4) {
      state.dragging = true;
      state.dragged = true;
      state.moved = true;
      el.style.userSelect = 'none';
      el.style.cursor = 'grabbing';
    }

    if (!state.dragging) return;

    const now = performance.now();
    const dt = now - state.lastTime;
    if (dt > 0) {
      const instant = -(event.clientX - state.lastX) / dt;
      state.velocity = state.velocity * 0.6 + instant * 0.4;
    }
    state.lastX = event.clientX;
    state.lastTime = now;

    el.scrollLeft = clamp(state.startScroll - dx, 0, maxScroll(el));
    event.preventDefault();
  }

  function onPointerUp(event) {
    if (event.pointerId !== state.pointerId) return;
    window.removeEventListener('pointermove', onPointerMove);
    window.removeEventListener('pointerup', onPointerUp);
    window.removeEventListener('pointercancel', onPointerUp);
    try { el.releasePointerCapture(event.pointerId); } catch (e) {}

    const wasDragging = state.dragging;
    state.dragging = false;
    state.pointerId = null;
    el.style.userSelect = '';
    el.style.cursor = '';

    if (wasDragging && !reducedMotion() && Math.abs(state.velocity) > 0.01) {
      startInertia();
    } else {
      state.velocity = 0;
    }

    if (state.dragged) {
      window.setTimeout(() => { state.dragged = false; }, 0);
    }
  }

  function startInertia() {
    cancelInertia();
    let last = performance.now();
    function step(now) {
      const dt = Math.min(32, Math.max(1, now - last));
      last = now;

      const delta = state.velocity * dt;
      const current = el.scrollLeft;
      const limit = maxScroll(el);
      let next = current + delta;

      if (next < 0) { next = 0; state.velocity = 0; }
      if (next > limit) { next = limit; state.velocity = 0; }
      el.scrollLeft = next;

      state.velocity *= Math.pow(0.92, dt / 16);

      const atBoundary = (next <= 0 && state.velocity <= 0) || (next >= limit && state.velocity >= 0);
      if (Math.abs(state.velocity) < 0.005 || atBoundary) {
        state.velocity = 0;
        state.rafId = null;
        return;
      }
      state.rafId = requestAnimationFrame(step);
    }
    state.rafId = requestAnimationFrame(step);
  }

  function onClickCapture(event) {
    if (state.dragged) {
      event.preventDefault();
      event.stopPropagation();
    }
  }

  el.addEventListener('pointerdown', onPointerDown);
  el.addEventListener('click', onClickCapture, true);

  return function cleanup() {
    cancelInertia();
    el.removeEventListener('pointerdown', onPointerDown);
    el.removeEventListener('click', onClickCapture, true);
    window.removeEventListener('pointermove', onPointerMove);
    window.removeEventListener('pointerup', onPointerUp);
    window.removeEventListener('pointercancel', onPointerUp);
    setupDone.delete(el);
  };
}

export function registerAttachmentGroup(Alpine) {
  if (!Alpine) return;
  Alpine.data('uiAttachmentGroup', () => ({
    _cleanup: null,
    init() {
      this.$nextTick(() => {
        this._cleanup = setup(this.$el);
      });
    },
    destroy() {
      if (this._cleanup) this._cleanup();
      this._cleanup = null;
    },
  }));
}