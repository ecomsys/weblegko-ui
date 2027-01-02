// Form Wizard: шаги, проверка полей, сбор значений и отправка.
export function registerFormWizard(Alpine) {
  Alpine.data('uiFormWizard', (options = {}) => ({
    step: 0,
    maxVisited: 0,
    total: Math.max(1, Number(options.total ?? 1) || 1),
    disabled: !!options.disabled,
    action: options.action ?? null,
    labels: options.labels ?? {
      next: 'Next',
      back: 'Previous',
      submit: 'Submit',
      step: 'Step {current} of {total}',
    },

    init() {
      this.$nextTick(() => this.syncProgress());
      this.$el.addEventListener('ui-wizard-set', (event) => this.applyState(event.detail || {}));
    },

    panel(index) {
      return this.$el.querySelector(`[data-wizard-step="${index}"]`);
    },

    stepState(index) {
      if (index < this.step) return 'complete';
      if (index === this.step) return 'current';
      return 'upcoming';
    },

    stepLabelText() {
      return String(this.labels.step ?? 'Step {current} of {total}')
        .replace('{current}', String(this.step + 1))
        .replace('{total}', String(this.total));
    },

    syncProgress() {
      const bar = this.$refs.progress;
      if (bar) {
        bar.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.step + 1 } }));
      }
    },

    focusStep() {
      this.$nextTick(() => {
        const panel = this.panel(this.step);
        const target = panel?.querySelector('input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled)');
        target?.focus();
      });
    },

    dispatchStep() {
      this.syncProgress();
      this.$dispatch('ui-wizard-step-change', {
        step: this.step + 1,
        index: this.step,
        total: this.total,
      });
    },

    goTo(index) {
      if (this.disabled) return;
      const next = Number(index);
      if (!Number.isInteger(next) || next < 0 || next >= this.total || next > this.maxVisited) return;
      if (next === this.step) return;
      this.step = next;
      this.dispatchStep();
      this.focusStep();
    },

    invalidControl(index) {
      const panel = this.panel(index);
      if (!panel) return null;
      const controls = [...panel.querySelectorAll('input, select, textarea')]
        .filter((control) => control.type !== 'hidden' && !control.disabled);
      return controls.find((control) => !control.checkValidity()) ?? null;
    },

    next() {
      if (this.disabled) return;
      const invalid = this.invalidControl(this.step);
      if (invalid) {
        invalid.reportValidity();
        invalid.focus();
        return;
      }
      if (this.step >= this.total - 1) return;
      this.step += 1;
      this.maxVisited = Math.max(this.maxVisited, this.step);
      this.dispatchStep();
      this.focusStep();
    },

    prev() {
      if (this.disabled || this.step <= 0) return;
      this.step -= 1;
      this.dispatchStep();
      this.focusStep();
    },

    collectValues() {
      const values = {};
      const controls = this.$el.querySelectorAll('[data-wizard-step] [name]');
      controls.forEach((control) => {
        const name = control.getAttribute('name');
        if (!name) return;
        if (control.type === 'checkbox') {
          values[name] = control.checked;
        } else if (control.type === 'radio') {
          if (control.checked) values[name] = control.value;
        } else {
          values[name] = control.value;
        }
      });
      return values;
    },

    onSubmit() {
      if (this.disabled) return;
      for (let index = 0; index < this.total; index += 1) {
        if (this.invalidControl(index)) {
          if (this.step !== index) {
            this.step = index;
            this.maxVisited = Math.max(this.maxVisited, index);
            this.dispatchStep();
          }
          this.$nextTick(() => {
            const invalid = this.invalidControl(index);
            invalid?.reportValidity();
            invalid?.focus();
          });
          return;
        }
      }
      const proceed = this.$el.dispatchEvent(new CustomEvent('ui-wizard-submit', {
        detail: { values: this.collectValues() },
        bubbles: true,
        cancelable: true,
      }));
      if (this.action && proceed) this.$el.submit();
    },

    applyState(detail) {
      const next = Number(detail.step ?? detail.index);
      if (Number.isInteger(next) && next >= 0 && next < this.total) {
        this.step = next;
        this.maxVisited = Math.max(this.maxVisited, next);
        this.syncProgress();
      }
    },
  }));
}
