// Shared floating layer for menus, popovers, tooltips and pickers.
// Panels are moved into one shared portal root under <body>, positioned with
// fixed coordinates relative to their trigger and tracked on scroll and resize.
const PORTAL_ID = 'weblegko-portal-root';

export function getPortalRoot() {
  let root = document.getElementById(PORTAL_ID);
  if (!root) {
    root = document.createElement('div');
    root.id = PORTAL_ID;
    root.setAttribute('data-slot', 'portal-root');
    document.body.appendChild(root);
  }
  return root;
}

// Always re-append so the most recently opened panel is on top of older ones.
export function portalPanel(panel) {
  if (!panel) return;
  getPortalRoot().appendChild(panel);
}

export function removePanel(panel) {
  if (panel && panel.parentNode) panel.parentNode.removeChild(panel);
}

export function rootFontSize() {
  return parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
}

export function isAnchorVisible(anchor) {
  if (!anchor) return false;
  const rect = anchor.getBoundingClientRect();
  if (rect.bottom <= 0 || rect.top >= window.innerHeight || rect.right <= 0 || rect.left >= window.innerWidth) return false;
  // Also treat the trigger as hidden when a scrollable or clipped ancestor
  // no longer shows it (nested scroll containers).
  let parent = anchor.parentElement;
  while (parent && parent !== document.body && parent !== document.documentElement) {
    const style = getComputedStyle(parent);
    const clipX = ['hidden', 'scroll', 'auto', 'clip'].includes(style.overflowX);
    const clipY = ['hidden', 'scroll', 'auto', 'clip'].includes(style.overflowY);
    if (clipX || clipY) {
      const box = parent.getBoundingClientRect();
      if (clipX && (rect.right <= box.left || rect.left >= box.right)) return false;
      if (clipY && (rect.bottom <= box.top || rect.top >= box.bottom)) return false;
    }
    parent = parent.parentElement;
  }
  return true;
}

// Position a panel with fixed coordinates next to an anchor. Flipping and
// clamping keep the panel inside the viewport. Offsets are in rem.
export function positionPanel(panel, anchor, options = {}) {
  if (!panel || !anchor) return null;
  const side = options.side || 'bottom';
  const align = options.align || 'center';
  const rem = rootFontSize();
  const gap = (options.sideOffset ?? 0.25) * rem;
  const alignOffset = (options.alignOffset ?? 0) * rem;
  const edge = 0.5 * rem;
  const rect = anchor.getBoundingClientRect();
  const panelWidth = panel.offsetWidth;
  const panelHeight = panel.offsetHeight;
  const viewportWidth = window.innerWidth;
  const viewportHeight = window.innerHeight;

  // Remember the preferred side/align before they get overwritten below, so
  // the panel can be restored to its original preference on close.
  if (panel.__uiPreferredSide === undefined) panel.__uiPreferredSide = panel.dataset.side || side;
  if (panel.__uiPreferredAlign === undefined) panel.__uiPreferredAlign = panel.dataset.align || align;

  let resolvedSide = side;
  if (side === 'bottom' || side === 'top') {
    const spaceBelow = viewportHeight - rect.bottom - gap - edge;
    const spaceAbove = rect.top - gap - edge;
    if (side === 'bottom' && panelHeight > spaceBelow && spaceAbove > spaceBelow) resolvedSide = 'top';
    else if (side === 'top' && panelHeight > spaceAbove && spaceBelow > spaceAbove) resolvedSide = 'bottom';
  } else {
    const spaceRight = viewportWidth - rect.right - gap - edge;
    const spaceLeft = rect.left - gap - edge;
    if (side === 'right' && panelWidth > spaceRight && spaceLeft > spaceRight) resolvedSide = 'left';
    else if (side === 'left' && panelWidth > spaceLeft && spaceRight > spaceLeft) resolvedSide = 'right';
  }

  let left;
  let top;
  if (resolvedSide === 'bottom' || resolvedSide === 'top') {
    top = resolvedSide === 'bottom' ? rect.bottom + gap : rect.top - gap - panelHeight;
    if (align === 'start') left = rect.left + alignOffset;
    else if (align === 'end') left = rect.right - panelWidth - alignOffset;
    else left = rect.left + rect.width / 2 - panelWidth / 2 + alignOffset;
  } else {
    left = resolvedSide === 'right' ? rect.right + gap : rect.left - gap - panelWidth;
    if (align === 'start') top = rect.top + alignOffset;
    else if (align === 'end') top = rect.bottom - panelHeight - alignOffset;
    else top = rect.top + rect.height / 2 - panelHeight / 2 + alignOffset;
  }

  left = Math.max(edge, Math.min(left, viewportWidth - panelWidth - edge));
  top = Math.max(edge, Math.min(top, viewportHeight - panelHeight - edge));

  panel.style.left = `${Math.round(left)}px`;
  panel.style.top = `${Math.round(top)}px`;
  panel.dataset.side = resolvedSide;
  panel.dataset.align = align;
  return { left, top, side: resolvedSide, align };
}

// Creates a tracker that portals the panel on `start()` and keeps it anchored
// while open: follows the trigger on scroll (including nested scroll
// containers) and resize, closes when the trigger leaves the viewport, and
// supports closing on any scroll for pointer-anchored panels.
export function createFloatingLayer(config) {
  let cleanup = null;
  let frame = null;
  let resizeObserver = null;
  let intersectionObserver = null;
  let portaled = false;
  let session = 0;
  let activeSession = 0;
  let currentSide = 'bottom';
  let currentAlign = 'center';

  const getPanel = () => (typeof config.panel === 'function' ? config.panel() : config.panel);
  const getAnchor = () => (typeof config.anchor === 'function' ? config.anchor() : config.anchor);

  const clearPosition = (panel) => {
    if (!panel) return;
    panel.style.left = '';
    panel.style.top = '';
    panel.style.width = '';
    panel.style.minWidth = '';
    if (panel.__uiPreferredSide !== undefined) panel.dataset.side = panel.__uiPreferredSide;
    if (panel.__uiPreferredAlign !== undefined) panel.dataset.align = panel.__uiPreferredAlign;
  };

  const position = () => {
    const panel = getPanel();
    const anchor = getAnchor();
    if (!panel || !anchor) return;
    const side = currentSide;
    const align = currentAlign;
    if (config.matchWidth === 'width') panel.style.width = `${anchor.offsetWidth}px`;
    else if (config.matchWidth === 'min') panel.style.minWidth = `${anchor.offsetWidth}px`;
    const resolvedSideOffset = typeof config.sideOffset === 'function'
      ? config.sideOffset()
      : (config.sideOffset ?? 0.25);
    positionPanel(panel, anchor, {
      side,
      align,
      sideOffset: resolvedSideOffset,
      alignOffset: config.alignOffset ?? 0,
    });
  };

  const update = () => {
    const panel = getPanel();
    const anchor = getAnchor();
    if (!panel || !anchor) return;
    if (config.hideOffscreen !== false && !isAnchorVisible(anchor)) {
      config.onDismiss?.();
      return;
    }
    position();
  };

  const schedule = () => {
    if (frame !== null) return;
    frame = requestAnimationFrame(() => {
      frame = null;
      update();
    });
  };

  const stop = () => {
    if (frame !== null) {
      cancelAnimationFrame(frame);
      frame = null;
    }
    if (cleanup) {
      cleanup();
      cleanup = null;
    }
    if (resizeObserver) {
      resizeObserver.disconnect();
      resizeObserver = null;
    }
    if (intersectionObserver) {
      intersectionObserver.disconnect();
      intersectionObserver = null;
    }
    const panel = getPanel();
    clearPosition(panel);
    // Invalidate any in-flight callbacks from this session.
    activeSession = 0;
  };

  const start = () => {
    stop();
    const panel = getPanel();
    const anchor = getAnchor();
    if (!panel || !anchor) return;

    const mySession = ++session;
    activeSession = mySession;

    if (typeof config.side === 'function') currentSide = config.side() || 'bottom';
    else if (config.side) currentSide = config.side;
    else currentSide = panel.__uiPreferredSide || panel.dataset.side || 'bottom';

    if (typeof config.align === 'function') currentAlign = config.align() || 'center';
    else if (config.align) currentAlign = config.align;
    else currentAlign = panel.__uiPreferredAlign || panel.dataset.align || 'center';

    portalPanel(panel);
    portaled = true;

    const onScroll = (event) => {
      if (mySession !== activeSession) return;
      const current = getPanel();
      if (current && event.target instanceof Node && current.contains(event.target)) return;
      if (config.closeOnScroll) {
        config.onDismiss?.();
        return;
      }
      schedule();
    };
    const onResize = () => {
      if (mySession !== activeSession) return;
      schedule();
    };

    document.addEventListener('scroll', onScroll, true);
    window.addEventListener('resize', onResize);

    if (typeof ResizeObserver !== 'undefined') {
      resizeObserver = new ResizeObserver(() => schedule());
      resizeObserver.observe(panel);
      resizeObserver.observe(anchor);
    }

    if (typeof IntersectionObserver !== 'undefined') {
      intersectionObserver = new IntersectionObserver((entries) => {
        for (const entry of entries) {
          if (entry.target !== anchor) continue;
          if (mySession !== activeSession) return;
          if (!entry.isIntersecting) config.onDismiss?.();
          else schedule();
        }
      }, { threshold: 0 });
      intersectionObserver.observe(anchor);
    }

    cleanup = () => {
      document.removeEventListener('scroll', onScroll, true);
      window.removeEventListener('resize', onResize);
    };

    // Position synchronously (callers run start() after Alpine shows the panel).
    update();
  };

  const destroy = () => {
    stop();
    removePanel(getPanel());
  };

  return { start, stop, update, position, destroy };
}
