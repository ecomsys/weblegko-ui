// Signature Pad: рисование указателем, отмена, очистка и скрытое поле с PNG.
export function registerSignaturePad(Alpine) {
  Alpine.data('uiSignaturePad', (options = {}) => ({
    empty: true,
    strokes: [],
    drawing: false,
    activeStroke: null,
    disabled: !!options.disabled,
    penColor: options.penColor || null,
    backgroundColor: options.backgroundColor || null,
    announcement: '',
    cssWidth: 0,
    cssHeight: 0,
    resizeObserver: null,

    init() {
      this.$nextTick(() => {
        this.setupCanvas();
        const canvas = this.$refs.canvas;
        if (canvas && typeof ResizeObserver !== 'undefined') {
          this.resizeObserver = new ResizeObserver(() => this.setupCanvas());
          this.resizeObserver.observe(canvas);
        }
      });
    },

    destroy() {
      if (this.resizeObserver) {
        this.resizeObserver.disconnect();
        this.resizeObserver = null;
      }
    },

    setupCanvas() {
      const canvas = this.$refs.canvas;
      if (!canvas) return;
      const rect = canvas.getBoundingClientRect();
      if (rect.width <= 0 || rect.height <= 0) return;
      const dpr = window.devicePixelRatio || 1;
      this.cssWidth = rect.width;
      this.cssHeight = rect.height;
      canvas.width = Math.max(1, Math.round(rect.width * dpr));
      canvas.height = Math.max(1, Math.round(rect.height * dpr));
      const ctx = canvas.getContext('2d');
      if (!ctx) return;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      this.redraw();
    },

    color() {
      const canvas = this.$refs.canvas;
      if (this.penColor) return this.penColor;
      if (!canvas) return '#111827';
      const computed = getComputedStyle(canvas).color;
      return computed && computed !== 'rgba(0, 0, 0, 0)' ? computed : '#111827';
    },

    redraw() {
      const canvas = this.$refs.canvas;
      if (!canvas) return;
      const ctx = canvas.getContext('2d');
      if (!ctx) return;
      const width = this.cssWidth || canvas.clientWidth;
      const height = this.cssHeight || canvas.clientHeight;
      ctx.clearRect(0, 0, width, height);
      if (this.backgroundColor) {
        ctx.fillStyle = this.backgroundColor;
        ctx.fillRect(0, 0, width, height);
      }
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      for (const stroke of this.strokes) {
        if (!stroke.points.length) continue;
        ctx.strokeStyle = stroke.color;
        ctx.fillStyle = stroke.color;
        ctx.lineWidth = stroke.width;
        if (stroke.points.length === 1) {
          const point = stroke.points[0];
          ctx.beginPath();
          ctx.arc(point.x * width, point.y * height, stroke.width / 2, 0, Math.PI * 2);
          ctx.fill();
          continue;
        }
        ctx.beginPath();
        ctx.moveTo(stroke.points[0].x * width, stroke.points[0].y * height);
        for (let i = 1; i < stroke.points.length; i += 1) {
          const current = stroke.points[i];
          const next = stroke.points[i + 1] ?? current;
          const midX = ((current.x + next.x) / 2) * width;
          const midY = ((current.y + next.y) / 2) * height;
          ctx.quadraticCurveTo(current.x * width, current.y * height, midX, midY);
        }
        ctx.stroke();
      }
    },

    position(event) {
      const canvas = this.$refs.canvas;
      if (!canvas) return { x: 0, y: 0 };
      const rect = canvas.getBoundingClientRect();
      const x = rect.width > 0 ? (event.clientX - rect.left) / rect.width : 0;
      const y = rect.height > 0 ? (event.clientY - rect.top) / rect.height : 0;
      return { x: Math.max(0, Math.min(1, x)), y: Math.max(0, Math.min(1, y)) };
    },

    onPointerDown(event) {
      if (this.disabled) return;
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      event.preventDefault();
      const canvas = this.$refs.canvas;
      try { canvas?.setPointerCapture?.(event.pointerId); } catch (error) { /* ignore */ }
      this.drawing = true;
      this.activeStroke = {
        points: [this.position(event)],
        color: this.color(),
        width: 2.2,
      };
      this.strokes.push(this.activeStroke);
      this.redraw();
    },

    onPointerMove(event) {
      if (!this.drawing || !this.activeStroke || this.disabled) return;
      event.preventDefault();
      this.activeStroke.points.push(this.position(event));
      this.redraw();
    },

    onPointerUp(event) {
      if (!this.drawing) return;
      try { this.$refs.canvas?.releasePointerCapture?.(event.pointerId); } catch (error) { /* ignore */ }
      this.drawing = false;
      this.activeStroke = null;
      this.commit('Signature added');
    },

    undo() {
      if (this.disabled || !this.strokes.length) return;
      this.strokes.pop();
      this.redraw();
      this.commit('Last stroke removed');
    },

    clear() {
      if (this.disabled || !this.strokes.length) return;
      this.strokes = [];
      this.redraw();
      this.commit('Signature cleared');
    },

    commit(message) {
      this.empty = this.strokes.length === 0;
      let dataUrl = '';
      if (!this.empty) {
        try { dataUrl = this.$refs.canvas?.toDataURL('image/png') ?? ''; } catch (error) { dataUrl = ''; }
      }
      const input = this.$refs.input;
      if (input) input.value = dataUrl;
      this.announcement = message;
      this.$dispatch('ui-signature-change', { empty: this.empty, hasData: !this.empty, dataUrl });
    },
  }));
}
