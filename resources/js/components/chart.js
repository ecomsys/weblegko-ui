// Chart: interactive SVG chart rendered by Alpine from server-provided options.
export function registerChart(Alpine) {
  Alpine.data('uiChart', (options = {}) => ({
    opts: options || {},
    ariaLabel: '',
    svg: null,
    container: null,
    tooltip: {
      visible: false,
      fixed: false,
      x: 12,
      y: 12,
      title: '',
      items: [],
      percent: null,
    },
    hoverIndex: null,
    selectedIndex: null,
    touchMode: false,
    pendingPointer: null,
    rafId: null,
    resizeObserver: null,
    intersectionObserver: null,
    documentClickHandler: null,
    _geometry: null,
    _viewBoxHeight: 360,

    init() {
      this.svg = this.$refs.svg;
      this.container = this.$refs.container;
      this.tooltip.fixed = this.opts.tooltip === 'fixed';
      this.ariaLabel = this.opts.title || 'Chart';
      this.render();

      this.svg.addEventListener('pointermove', (event) => this.handlePointerMove(event), { passive: true });
      this.svg.addEventListener('pointerleave', (event) => this.handlePointerLeave(event));
      this.svg.addEventListener('click', (event) => this.handleClick(event));
      this.svg.addEventListener('keydown', (event) => this.handleKeyDown(event));

      this.documentClickHandler = (event) => {
        if (!this.container || this.container.contains(event.target)) return;
        this.selectedIndex = null;
        this.hideTooltip();
      };
      document.addEventListener('click', this.documentClickHandler);

      this.windowBlurHandler = () => {
        this.selectedIndex = null;
        this.hideTooltip();
      };
      window.addEventListener('blur', this.windowBlurHandler);

      this.documentMouseOutHandler = (event) => {
        if (event.relatedTarget !== null) return;
        this.selectedIndex = null;
        this.hideTooltip();
      };
      document.addEventListener('mouseout', this.documentMouseOutHandler);

      if (typeof ResizeObserver !== 'undefined' && this.container) {
        this.resizeObserver = new ResizeObserver(() => this.render());
        this.resizeObserver.observe(this.container);
      }

      if (typeof IntersectionObserver !== 'undefined' && this.container) {
        this.intersectionObserver = new IntersectionObserver((entries) => {
          if (!entries.some((entry) => entry.isIntersecting)) this.hideTooltip();
        });
        this.intersectionObserver.observe(this.container);
      }

      this.$watch('opts.tooltip', () => {
        this.tooltip.fixed = this.opts.tooltip === 'fixed';
        if (this.opts.tooltip === 'none') this.hideTooltip();
      });
    },

    destroy() {
      if (this.resizeObserver) this.resizeObserver.disconnect();
      if (this.intersectionObserver) this.intersectionObserver.disconnect();
      if (this.rafId) cancelAnimationFrame(this.rafId);
      this.pendingPointer = null;
      if (this.documentClickHandler) document.removeEventListener('click', this.documentClickHandler);
      if (this.windowBlurHandler) window.removeEventListener('blur', this.windowBlurHandler);
      if (this.documentMouseOutHandler) document.removeEventListener('mouseout', this.documentMouseOutHandler);
    },

    get type() {
      return this.opts.type || 'bar';
    },

    get labels() {
      return Array.isArray(this.opts.labels) ? this.opts.labels : [];
    },

    get series() {
      return Array.isArray(this.opts.series) ? this.opts.series : [];
    },

    get rows() {
      return Array.isArray(this.opts.rows) ? this.opts.rows : [];
    },

    get isCircular() {
      return this.type === 'pie' || this.type === 'donut';
    },

    get isHorizontal() {
      return this.type === 'horizontal-bar' || this.type === 'hbar';
    },

    render() {
      if (!this.svg) return;
      const width = 600;
      const height = Number(this.opts.height) > 0 ? Number(this.opts.height) : 360;
      this.svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
      this.svg.innerHTML = '';

      if (this.isCircular) {
        this.renderCircular(width, height);
      } else {
        this.renderCartesian(width, height);
      }
    },

    palette(index) {
      const colors = ['var(--chart-1)', 'var(--chart-2)', 'var(--chart-3)', 'var(--chart-4)', 'var(--chart-5)'];
      return colors[index % colors.length];
    },

    seriesColor(seriesItem, index) {
      return seriesItem && seriesItem.color ? seriesItem.color : this.palette(index);
    },

    rowValue(row, key) {
      if (!row) return 0;
      if (key && row.values && typeof row.values === 'object' && row.values[key] != null) {
        return Number(row.values[key]);
      }
      if (key && row[key] != null) return Number(row[key]);
      if (typeof row.value === 'number') return row.value;
      if (typeof row.value === 'string' && row.value.trim() !== '' && isFinite(row.value)) return Number(row.value);
      if (row.values && typeof row.values !== 'object') return Number(row.values);
      return 0;
    },

    formatValue(value) {
      const format = this.opts.format || 'number';
      const number = Number(value);
      if (!isFinite(number)) return '';
      if (format === 'compact') {
        const abs = Math.abs(number);
        if (abs >= 1e9) return (number / 1e9).toFixed(1) + 'B';
        if (abs >= 1e6) return (number / 1e6).toFixed(1) + 'M';
        if (abs >= 1e3) return (number / 1e3).toFixed(1) + 'K';
      }
      if (format === 'percent') return number.toFixed(1) + '%';
      try {
        return new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 2 }).format(number);
      } catch (error) {
        return String(number);
      }
    },

    niceNum(range, round) {
      if (!isFinite(range) || range <= 0) range = 1;
      const exponent = Math.floor(Math.log10(range));
      const fraction = range / Math.pow(10, exponent);
      let niceFraction;
      if (round) {
        if (fraction < 1.5) niceFraction = 1;
        else if (fraction < 3) niceFraction = 2;
        else if (fraction < 7) niceFraction = 5;
        else niceFraction = 10;
      } else {
        if (fraction <= 1) niceFraction = 1;
        else if (fraction <= 2) niceFraction = 2;
        else if (fraction <= 5) niceFraction = 5;
        else niceFraction = 10;
      }
      return niceFraction * Math.pow(10, exponent);
    },

    niceScale(min, max, maxTicks) {
      if (!isFinite(min) || !isFinite(max)) {
        min = 0;
        max = 1;
      }
      if (min === max) {
        min -= 1;
        max += 1;
      }
      if (min > 0 && (this.type === 'bar' || this.type === 'horizontal-bar' || this.type === 'hbar')) {
        min = 0;
      }
      if (max < 0 && (this.type === 'bar' || this.type === 'horizontal-bar' || this.type === 'hbar')) {
        max = 0;
      }
      const range = this.niceNum(max - min, false);
      const tickSpacing = this.niceNum(range / Math.max(2, (maxTicks || 6) - 1), true);
      const niceMin = Math.floor(min / tickSpacing) * tickSpacing;
      const niceMax = Math.ceil(max / tickSpacing) * tickSpacing;
      const ticks = [];
      const epsilon = tickSpacing / 1000;
      for (let value = niceMin; value <= niceMax + epsilon; value += tickSpacing) {
        ticks.push(Number(value.toFixed(10)));
      }
      return { min: niceMin, max: niceMax, ticks, spacing: tickSpacing };
    },

    el(name, attrs, text) {
      const node = document.createElementNS('http://www.w3.org/2000/svg', name);
      if (attrs) {
        Object.keys(attrs).forEach((key) => {
          if (attrs[key] != null) node.setAttribute(key, attrs[key]);
        });
      }
      if (text != null) node.textContent = text;
      return node;
    },

    group() {
      return this.el('g', null);
    },

    renderCartesian(width, height) {
      const labels = this.labels;
      const seriesList = this.series;
      const rows = this.rows;
      const n = Math.max(1, labels.length || rows.length);
      const isHorizontal = this.isHorizontal;
      const type = this.type;

      const maxLabelLength = labels.reduce((max, label) => Math.max(max, String(label).length), 0);
      const leftMargin = isHorizontal ? Math.min(220, Math.max(90, maxLabelLength * 7 + 16)) : 52;
      const rightMargin = 20;
      const topMargin = 16;
      const bottomMargin = labels.length > 6 ? 58 : 34;
      const plotWidth = width - leftMargin - rightMargin;
      const plotHeight = height - topMargin - bottomMargin;

      const values = [];
      rows.forEach((row) => {
        seriesList.forEach((seriesItem) => {
          const value = this.rowValue(row, seriesItem.key);
          if (isFinite(value)) values.push(value);
        });
      });
      const minValue = values.length ? Math.min(...values) : 0;
      const maxValue = values.length ? Math.max(...values) : 1;
      const scale = this.niceScale(minValue, maxValue, 6);

      const svg = this.svg;
      const plot = this.group();
      svg.appendChild(plot);

      // Grid and axes.
      if (this.opts.grid !== false) {
        if (isHorizontal) {
          scale.ticks.forEach((tick) => {
            const x = leftMargin + ((tick - scale.min) / (scale.max - scale.min || 1)) * plotWidth;
            plot.appendChild(this.el('line', {
              x1: x, y1: topMargin, x2: x, y2: topMargin + plotHeight,
              stroke: 'var(--border)', 'stroke-width': '1',
            }));
          });
        } else {
          scale.ticks.forEach((tick) => {
            const y = topMargin + (1 - (tick - scale.min) / (scale.max - scale.min || 1)) * plotHeight;
            plot.appendChild(this.el('line', {
              x1: leftMargin, y1: y, x2: leftMargin + plotWidth, y2: y,
              stroke: 'var(--border)', 'stroke-width': '1',
            }));
          });
        }
      }

      if (this.opts.yAxis !== false || this.opts.xAxis !== false) {
        // axis lines
        if (isHorizontal) {
          plot.appendChild(this.el('line', {
            x1: leftMargin, y1: topMargin, x2: leftMargin, y2: topMargin + plotHeight,
            stroke: 'var(--muted-foreground)', 'stroke-width': '1',
          }));
          plot.appendChild(this.el('line', {
            x1: leftMargin, y1: topMargin + plotHeight, x2: leftMargin + plotWidth, y2: topMargin + plotHeight,
            stroke: 'var(--muted-foreground)', 'stroke-width': '1',
          }));
        } else {
          plot.appendChild(this.el('line', {
            x1: leftMargin, y1: topMargin, x2: leftMargin, y2: topMargin + plotHeight,
            stroke: 'var(--muted-foreground)', 'stroke-width': '1',
          }));
          plot.appendChild(this.el('line', {
            x1: leftMargin, y1: topMargin + plotHeight, x2: leftMargin + plotWidth, y2: topMargin + plotHeight,
            stroke: 'var(--muted-foreground)', 'stroke-width': '1',
          }));
        }
      }

      // Tick labels.
      if (this.opts.yAxis !== false) {
        if (isHorizontal) {
          scale.ticks.forEach((tick) => {
            const x = leftMargin + ((tick - scale.min) / (scale.max - scale.min || 1)) * plotWidth;
            const label = this.el('text', {
              x: x, y: topMargin + plotHeight + 18,
              'text-anchor': 'middle', 'font-size': '11', fill: 'var(--muted-foreground)',
            }, this.formatValue(tick));
            plot.appendChild(label);
          });
        } else {
          scale.ticks.forEach((tick) => {
            const y = topMargin + (1 - (tick - scale.min) / (scale.max - scale.min || 1)) * plotHeight;
            const label = this.el('text', {
              x: leftMargin - 8, y: y + 4,
              'text-anchor': 'end', 'font-size': '11', fill: 'var(--muted-foreground)',
            }, this.formatValue(tick));
            plot.appendChild(label);
          });
        }
      }

      if (this.opts.xAxis !== false) {
        if (isHorizontal) {
          labels.forEach((label, index) => {
            const y = topMargin + (index + 0.5) * (plotHeight / n);
            const text = this.el('text', {
              x: leftMargin - 8, y: y + 4,
              'text-anchor': 'end', 'font-size': '11', fill: 'var(--muted-foreground)',
            }, this.truncateLabel(label, 24));
            plot.appendChild(text);
          });
        } else {
          labels.forEach((label, index) => {
            const x = n > 1
              ? leftMargin + (index / (n - 1)) * plotWidth
              : leftMargin + plotWidth / 2;
            const groupCenter = labels.length > 1
              ? leftMargin + (index + 0.5) * (plotWidth / n)
              : leftMargin + plotWidth / 2;
            const useCenter = type === 'bar' || type === 'horizontal-bar' || type === 'hbar';
            const xPos = useCenter ? groupCenter : x;
            const text = this.el('text', {
              x: xPos, y: topMargin + plotHeight + 20,
              'text-anchor': labels.length > 6 ? 'end' : 'middle',
              'font-size': '11', fill: 'var(--muted-foreground)',
              transform: labels.length > 6 ? `rotate(-35 ${xPos} ${topMargin + plotHeight + 20})` : '',
            }, this.truncateLabel(label, 12));
            plot.appendChild(text);
          });
        }
      }

      const seriesCount = Math.max(1, seriesList.length);
      const zeroY = topMargin + (1 - (0 - scale.min) / (scale.max - scale.min || 1)) * plotHeight;
      const zeroX = leftMargin + (0 - scale.min) / (scale.max - scale.min || 1) * plotWidth;

      // Bars.
      if (type === 'bar') {
        const groupWidth = plotWidth / n;
        const usable = groupWidth * 0.72;
        const barWidth = usable / seriesCount;
        rows.forEach((row, rowIndex) => {
          seriesList.forEach((seriesItem, seriesIndex) => {
            const value = this.rowValue(row, seriesItem.key);
            const ratio = (value - scale.min) / (scale.max - scale.min || 1);
            const height = Math.abs(ratio) * 0; // placeholder, replaced below
            const barHeight = (Math.abs(value - 0) / (scale.max - scale.min || 1)) * plotHeight;
            const x = leftMargin + rowIndex * groupWidth + groupWidth * 0.14 + seriesIndex * barWidth;
            const y = value >= 0 ? zeroY - barHeight : zeroY;
            const rect = this.el('rect', {
              x: x, y: y, width: barWidth * 0.86, height: Math.max(1, barHeight),
              rx: 4, fill: this.seriesColor(seriesItem, seriesIndex),
              'data-index': rowIndex, 'data-series': seriesItem.key,
            });
            rect.style.cursor = 'pointer';
            plot.appendChild(rect);
          });
        });
      }

      if (isHorizontal) {
        const groupHeight = plotHeight / n;
        const usable = groupHeight * 0.72;
        const barHeight = usable / seriesCount;
        rows.forEach((row, rowIndex) => {
          seriesList.forEach((seriesItem, seriesIndex) => {
            const value = this.rowValue(row, seriesItem.key);
            const barWidth = (Math.abs(value) / (scale.max - scale.min || 1)) * plotWidth;
            const x = value >= 0 ? zeroX : zeroX - barWidth;
            const y = topMargin + rowIndex * groupHeight + groupHeight * 0.14 + seriesIndex * barHeight;
            const rect = this.el('rect', {
              x: x, y: y, width: Math.max(1, barWidth), height: barHeight * 0.86,
              rx: 4, fill: this.seriesColor(seriesItem, seriesIndex),
              'data-index': rowIndex, 'data-series': seriesItem.key,
            });
            rect.style.cursor = 'pointer';
            plot.appendChild(rect);
          });
        });
      }

      // Line / area.
      if (type === 'line' || type === 'area') {
        const xFor = (index) => labels.length > 1
          ? leftMargin + (index / (labels.length - 1)) * plotWidth
          : leftMargin + plotWidth / 2;
        const yFor = (value) => topMargin + (1 - (value - scale.min) / (scale.max - scale.min || 1)) * plotHeight;

        // Areas first.
        if (type === 'area') {
          [...seriesList].reverse().forEach((seriesItem, reverseIndex) => {
            const seriesIndex = seriesList.length - 1 - reverseIndex;
            const points = rows.map((row, index) => `${xFor(index)},${yFor(this.rowValue(row, seriesItem.key))}`);
            const baseline = rows.length > 1
              ? `${xFor(rows.length - 1)},${zeroY} ${xFor(0)},${zeroY}`
              : `${xFor(0)},${zeroY}`;
            const d = `M ${points.join(' L ')} L ${baseline} Z`;
            const path = this.el('path', {
              d: d, fill: this.seriesColor(seriesItem, seriesIndex),
              opacity: seriesItem.fillOpacity || this.opts.fillOpacity || 0.18,
              stroke: 'none',
            });
            plot.appendChild(path);
          });
        }

        seriesList.forEach((seriesItem, seriesIndex) => {
          const points = rows.map((row, index) => `${xFor(index)},${yFor(this.rowValue(row, seriesItem.key))}`);
          const polyline = this.el('polyline', {
            points: points.join(' '), fill: 'none',
            stroke: this.seriesColor(seriesItem, seriesIndex), 'stroke-width': '2.5',
            'stroke-linecap': 'round', 'stroke-linejoin': 'round',
          });
          plot.appendChild(polyline);

          rows.forEach((row, index) => {
            const circle = this.el('circle', {
              cx: xFor(index), cy: yFor(this.rowValue(row, seriesItem.key)), r: 4,
              fill: this.seriesColor(seriesItem, seriesIndex),
              'data-index': index, 'data-series': seriesItem.key,
            });
            circle.style.cursor = 'pointer';
            plot.appendChild(circle);
          });
        });
      }

      // Hover bands for cartesian categories (visual hit areas / cursor).
      const bandWidth = plotWidth / n;
      for (let index = 0; index < n; index++) {
        const band = this.el('rect', {
          x: leftMargin + index * bandWidth, y: topMargin,
          width: bandWidth, height: plotHeight,
          fill: 'transparent', 'data-index': index,
        });
        band.style.cursor = 'crosshair';
        plot.appendChild(band);
      }

      // Store geometry for tooltip mapping.
      this._geometry = { leftMargin, topMargin, plotWidth, plotHeight, n, scale, zeroY, zeroX, isHorizontal, type };
      this._viewBoxHeight = height;
    },

    renderCircular(width, height) {
      const segments = Array.isArray(this.opts.segments) ? this.opts.segments : [];
      const total = segments.reduce((sum, segment) => sum + Math.max(0, Number(segment.value) || 0), 0);
      const radius = Math.min(width, height) / 2 - 34;
      const centerX = width / 2;
      const centerY = height / 2;
      const thickness = this.opts.donutThickness != null ? Number(this.opts.donutThickness) : 0.38;
      const innerRadius = this.type === 'donut' ? radius * (1 - Math.max(0.15, Math.min(0.85, thickness))) : 0;

      const svg = this.svg;
      const plot = this.group();
      svg.appendChild(plot);

      if (total <= 0) {
        const circle = this.el('circle', {
          cx: centerX, cy: centerY, r: radius,
          fill: 'none', stroke: 'var(--border)', 'stroke-width': '2',
        });
        plot.appendChild(circle);
        const text = this.el('text', {
          x: centerX, y: centerY, 'text-anchor': 'middle', 'dominant-baseline': 'middle',
          'font-size': '12', fill: 'var(--muted-foreground)',
        }, 'No data');
        plot.appendChild(text);
        this._geometry = { centerX, centerY, radius, innerRadius, type: this.type, total: 0, segments };
        this._viewBoxHeight = height;
        return;
      }

      let startAngle = -Math.PI / 2;
      segments.forEach((segment, index) => {
        const value = Math.max(0, Number(segment.value) || 0);
        if (value <= 0) return;
        const angle = (value / total) * Math.PI * 2;
        const endAngle = startAngle + angle;
        const path = this.arcPath(centerX, centerY, radius, innerRadius, startAngle, endAngle);
        const node = this.el('path', {
          d: path, fill: segment.color || this.palette(index),
          stroke: 'var(--card)', 'stroke-width': '2', 'data-index': index,
        });
        node.style.cursor = 'pointer';
        plot.appendChild(node);
        startAngle = endAngle;
      });

      if (this.type === 'donut' && this.opts.showCenter !== false) {
        const centerText = this.opts.centerLabel != null
          ? String(this.opts.centerLabel)
          : this.formatValue(total);
        const label = this.el('text', {
          x: centerX, y: centerY - 6, 'text-anchor': 'middle', 'dominant-baseline': 'middle',
          'font-size': '18', 'font-weight': '600', fill: 'var(--foreground)',
        }, centerText);
        plot.appendChild(label);
        const sub = this.el('text', {
          x: centerX, y: centerY + 14, 'text-anchor': 'middle', 'dominant-baseline': 'middle',
          'font-size': '11', fill: 'var(--muted-foreground)',
        }, 'Total');
        plot.appendChild(sub);
      }

      this._geometry = { centerX, centerY, radius, innerRadius, type: this.type, total, segments };
      this._viewBoxHeight = height;

    },

    arcPath(cx, cy, outerRadius, innerRadius, startAngle, endAngle) {
      const largeArc = endAngle - startAngle > Math.PI ? 1 : 0;
      const x1 = cx + outerRadius * Math.cos(startAngle);
      const y1 = cy + outerRadius * Math.sin(startAngle);
      const x2 = cx + outerRadius * Math.cos(endAngle);
      const y2 = cy + outerRadius * Math.sin(endAngle);
      if (innerRadius <= 0) {
        return `M ${cx} ${cy} L ${x1} ${y1} A ${outerRadius} ${outerRadius} 0 ${largeArc} 1 ${x2} ${y2} Z`;
      }
      const ix1 = cx + innerRadius * Math.cos(endAngle);
      const iy1 = cy + innerRadius * Math.sin(endAngle);
      const ix2 = cx + innerRadius * Math.cos(startAngle);
      const iy2 = cy + innerRadius * Math.sin(startAngle);
      return [
        `M ${x1} ${y1}`,
        `A ${outerRadius} ${outerRadius} 0 ${largeArc} 1 ${x2} ${y2}`,
        `L ${ix1} ${iy1}`,
        `A ${innerRadius} ${innerRadius} 0 ${largeArc} 0 ${ix2} ${iy2}`,
        'Z',
      ].join(' ');
    },

    truncateLabel(label, max) {
      const text = String(label ?? '');
      if (text.length <= max) return text;
      return text.slice(0, Math.max(1, max - 1)) + '…';
    },

    updateCartesianTooltip(index, event) {
      if (this.opts.tooltip === 'none') return;
      const labels = this.labels;
      const rows = this.rows;
      const seriesList = this.series;
      const row = rows[index] || {};
      const label = labels[index] != null ? labels[index] : (row.label || `Item ${index + 1}`);
      const items = seriesList.map((seriesItem, seriesIndex) => ({
        key: seriesItem.key,
        label: seriesItem.label,
        color: this.seriesColor(seriesItem, seriesIndex),
        valueText: this.formatValue(this.rowValue(row, seriesItem.key)),
      }));
      this.tooltip.title = String(label);
      this.tooltip.items = items;
      this.tooltip.percent = null;
      this.hoverIndex = index;
      this.tooltip.visible = true;

      if (this.opts.tooltip !== 'fixed') {
        this.pendingPointer = { clientX: event.clientX, clientY: event.clientY };
        if (!this.rafId) {
          this.rafId = requestAnimationFrame(() => {
            const pending = this.pendingPointer;
            this.pendingPointer = null;
            this.rafId = null;
            if (!pending || !this.container) return;
            const x = pending.clientX;
            const y = pending.clientY;
            const maxX = Math.max(8, window.innerWidth - 170);
            const maxY = Math.max(8, window.innerHeight - 90);
            this.tooltip.x = Math.max(8, Math.min(x + 12, maxX));
            this.tooltip.y = Math.max(8, Math.min(y + 12, maxY));
          });
        }
      }
    },

    updateCircularTooltip(index, event) {
      if (this.opts.tooltip === 'none') return;
      const segments = Array.isArray(this.opts.segments) ? this.opts.segments : [];
      const segment = segments[index];
      if (!segment) return;
      const total = segments.reduce((sum, item) => sum + Math.max(0, Number(item.value) || 0), 0);
      const percent = total > 0 ? ((Math.max(0, Number(segment.value) || 0) / total) * 100).toFixed(1) + '%' : '';
      this.tooltip.title = String(segment.label || `Segment ${index + 1}`);
      this.tooltip.items = [{
        key: segment.label || index,
        label: segment.label || 'Value',
        color: segment.color || this.palette(index),
        valueText: this.formatValue(segment.value),
      }];
      this.tooltip.percent = total > 0 ? percent + ' of total' : null;
      this.hoverIndex = index;
      this.tooltip.visible = true;

      if (this.opts.tooltip !== 'fixed') {
        this.pendingPointer = { clientX: event.clientX, clientY: event.clientY };
        if (!this.rafId) {
          this.rafId = requestAnimationFrame(() => {
            const pending = this.pendingPointer;
            this.pendingPointer = null;
            this.rafId = null;
            if (!pending || !this.container) return;
            const x = pending.clientX;
            const y = pending.clientY;
            const maxX = Math.max(8, window.innerWidth - 170);
            const maxY = Math.max(8, window.innerHeight - 90);
            this.tooltip.x = Math.max(8, Math.min(x + 12, maxX));
            this.tooltip.y = Math.max(8, Math.min(y + 12, maxY));
          });
        }
      }
    },

    toSvg(event) {
      if (!this.svg) return { x: 0, y: 0 };
      const rect = this.svg.getBoundingClientRect();
      const vb = this.svg.viewBox && this.svg.viewBox.baseVal;
      const vbWidth = vb ? vb.width : 600;
      const vbHeight = vb ? vb.height : (this._viewBoxHeight || 360);
      const x = (vb ? vb.x : 0) + (event.clientX - rect.left) * vbWidth / (rect.width || 1);
      const y = (vb ? vb.y : 0) + (event.clientY - rect.top) * vbHeight / (rect.height || 1);
      return { x, y };
    },

    resolveActiveIndex(event) {
      const geo = this._geometry;
      if (!geo || this.opts.tooltip === 'none') return null;
      const { x, y } = this.toSvg(event);
      if (this.isCircular) {
        const dx = x - geo.centerX;
        const dy = y - geo.centerY;
        const dist = Math.hypot(dx, dy);
        if (!isFinite(dist) || dist < geo.innerRadius || dist > geo.radius) return null;
        const total = Number(geo.total) || 0;
        if (total <= 0) return null;
        let angle = Math.atan2(dy, dx) + Math.PI / 2;
        if (angle < 0) angle += Math.PI * 2;
        if (angle >= Math.PI * 2) angle -= Math.PI * 2;
        const segments = Array.isArray(geo.segments) ? geo.segments : [];
        let cum = 0;
        for (let i = 0; i < segments.length; i++) {
          const value = Math.max(0, Number(segments[i].value) || 0);
          if (value <= 0) continue;
          const ang = (value / total) * Math.PI * 2;
          if (angle < cum + ang) return i;
          cum += ang;
        }
        return null;
      }
      const { leftMargin, topMargin, plotWidth, plotHeight, n, isHorizontal } = geo;
      if (!n || n <= 0) return null;
      if (x < leftMargin || x > leftMargin + plotWidth || y < topMargin || y > topMargin + plotHeight) return null;
      if (isHorizontal) {
        const groupHeight = plotHeight / n;
        const index = Math.floor((y - topMargin) / groupHeight);
        if (index < 0 || index >= n) return null;
        return index;
      }
      const bandWidth = plotWidth / n;
      const index = Math.floor((x - leftMargin) / bandWidth);
      if (index < 0 || index >= n) return null;
      return index;
    },

    handlePointerMove(event) {
      if (this.opts.tooltip === 'none') return;
      if (event.pointerType === 'touch') return;
      if (this.touchMode) return;
      const index = this.resolveActiveIndex(event);
      if (index == null) {
        this.hoverIndex = null;
        this.hideTooltip();
        return;
      }
      if (this.isCircular) this.updateCircularTooltip(index, event);
      else this.updateCartesianTooltip(index, event);
    },

    handlePointerLeave() {
      if (this.touchMode && this.selectedIndex !== null) return;
      this.hoverIndex = null;
      this.hideTooltip();
    },

    handleClick(event) {
      const pointerType = event.pointerType || (window.PointerEvent ? '' : 'mouse');
      const isTouch = pointerType === 'touch' || ('ontouchstart' in window && !window.matchMedia('(hover: hover)').matches);
      if (!isTouch) return;
      this.touchMode = true;
      let index = null;
      if (event.target && event.target.getAttribute) {
        const attr = event.target.getAttribute('data-index');
        if (attr != null && attr !== '') index = Number(attr);
      }
      if (index == null || isNaN(index)) index = this.resolveActiveIndex(event);
      if (index == null || isNaN(index)) {
        this.selectedIndex = null;
        this.hideTooltip();
        return;
      }
      if (this.selectedIndex === index) {
        this.selectedIndex = null;
        this.hideTooltip();
      } else {
        this.selectedIndex = index;
        if (this.isCircular) this.updateCircularTooltip(index, event);
        else this.updateCartesianTooltip(index, event);
      }
    },

    handleCartesianClick(index, event) {
      const isTouch = (event.pointerType === 'touch') || ('ontouchstart' in window && !window.matchMedia('(hover: hover)').matches);
      if (!isTouch) return;
      this.touchMode = true;
      if (this.selectedIndex === index) {
        this.selectedIndex = null;
        this.hideTooltip();
      } else {
        this.selectedIndex = index;
        this.updateCartesianTooltip(index, event);
      }
    },

    handleCircularClick(index, event) {
      const isTouch = (event.pointerType === 'touch') || ('ontouchstart' in window && !window.matchMedia('(hover: hover)').matches);
      if (!isTouch) return;
      this.touchMode = true;
      if (this.selectedIndex === index) {
        this.selectedIndex = null;
        this.hideTooltip();
      } else {
        this.selectedIndex = index;
        this.updateCircularTooltip(index, event);
      }
    },

    handleKeyDown(event) {
      const count = this.isCircular ? (this.opts.segments || []).length : this.labels.length;
      if (!count) return;
      let index = this.hoverIndex != null ? this.hoverIndex : (this.selectedIndex != null ? this.selectedIndex : 0);
      if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
        index = (index + 1) % count;
        event.preventDefault();
      } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
        index = (index - 1 + count) % count;
        event.preventDefault();
      } else if (event.key === 'Escape') {
        this.selectedIndex = null;
        this.hideTooltip();
        return;
      } else {
        return;
      }
      this.hoverIndex = index;
      const syntheticEvent = { clientX: 0, clientY: 0 };
      if (this.isCircular) this.updateCircularTooltip(index, syntheticEvent);
      else this.updateCartesianTooltip(index, syntheticEvent);
    },

    hideTooltip() {
      this.tooltip.visible = false;
      this.tooltip.items = [];
      this.tooltip.title = '';
      this.tooltip.percent = null;
    },
  }));
}