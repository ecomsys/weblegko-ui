// Questionnaire: multi-step form with validation, skip, progress and answer collection.
export function registerQuestionnaire(Alpine) {
  Alpine.data('uiQuestionnaire', () => ({
    step: 0,
    total: 0,
    items: [],
    submitted: false,
    answers: {},
    rootEl: null,

    init() {
      const rootEl = this.$el;
      this.rootEl = rootEl;
      this.items = [...rootEl.querySelectorAll('[data-slot="questionnaire-item"]')];
      this.total = this.items.length;

      this.items.forEach((item, index) => {
        const name = item.dataset.name || `question-${index + 1}`;
        item.dataset.name = name;
        item.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((input) => {
          if (!input.name) input.name = name;
        });
      });

      rootEl.addEventListener('change', () => this.clearError());

      rootEl.addEventListener('keydown', (event) => {
        const target = event.target;
        const typing = !!target.matches?.('input[type="text"], input[type="email"], input[type="number"], input:not([type]), textarea, select');

        // Цифровые/буквенные подсказки выбора работают, когда фокус не в поле ввода.
        if (!typing && !event.ctrlKey && !event.metaKey && !event.altKey && event.key.length === 1) {
          const item = this.current();
          const choice = [...(item?.querySelectorAll('[data-slot="questionnaire-choice"]:not([data-disabled="true"])') ?? [])]
            .find((el) => el.dataset.shortcut === event.key);
          if (choice) {
            event.preventDefault();
            choice.querySelector('input')?.click();
            return;
          }
        }

        if (event.key !== 'Enter' || event.shiftKey) return;
        if (!typing) return;
        event.preventDefault();
        const action = this.rootEl.querySelector('[data-slot="questionnaire-next"]:not([hidden]), [data-slot="questionnaire-submit"]:not([hidden])');
        action?.click();
      });

      this.sync();
      if (this.items.length) this.$nextTick(() => this.focusFirst());
    },

    current() {
      return this.items[this.step] ?? null;
    },

    sync() {
      if (!this.items.length) return;
      this.items.forEach((item, index) => {
        item.hidden = index !== this.step;
      });

      const item = this.current();
      const last = this.step === this.total - 1;

      this.rootEl.querySelectorAll('[data-slot="questionnaire-previous"]').forEach((button) => {
        button.disabled = this.step === 0;
      });
      this.rootEl.querySelectorAll('[data-slot="questionnaire-next"]').forEach((button) => {
        button.hidden = last;
      });
      this.rootEl.querySelectorAll('[data-slot="questionnaire-submit"]').forEach((button) => {
        button.hidden = !last;
      });
      this.rootEl.querySelectorAll('[data-slot="questionnaire-skip"]').forEach((button) => {
        button.hidden = !item || item.dataset.skippable !== 'true';
      });

      const progress = this.rootEl.querySelector('[data-slot="questionnaire-progress"]');
      if (progress) progress.textContent = `Question ${this.step + 1} of ${this.total}`;
    },

    clearError() {
      this.current()?.querySelectorAll('[data-slot="questionnaire-error"]').forEach((error) => {
        error.hidden = true;
      });
    },

    validate() {
      const item = this.current();
      if (!item || item.dataset.required !== 'true') return true;

      const selected = item.querySelector('input[type="radio"]:checked, input[type="checkbox"]:checked');
      const freeform = [...item.querySelectorAll('[data-slot="questionnaire-input"]')].find((input) => input.value.trim() !== '');
      const choice = item.querySelector('[data-slot="questionnaire-choice"] input:checked');

      if (selected || freeform) return true;

      const error = item.querySelector('[data-slot="questionnaire-error"]');
      if (error) {
        error.textContent = error.dataset.message || 'Please select an option to continue.';
        error.hidden = false;
      }
      if (!choice) {
        (item.querySelector('[data-slot="questionnaire-choice"] input:not([disabled])')
          ?? item.querySelector('[data-slot="questionnaire-input"], textarea, input:not([disabled])'))?.focus();
      }
      return false;
    },

    collect() {
      this.answers = {};
      for (const item of this.items) {
        const name = item.dataset.name;
        if (!name) continue;
        const checked = [...item.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked')].map((input) => input.value);
        const freeform = [...item.querySelectorAll('[data-slot="questionnaire-input"]')].map((input) => input.value.trim()).filter(Boolean);
        const hasCheckbox = !!item.querySelector('input[type="checkbox"]');
        this.answers[name] = hasCheckbox || checked.length > 1
          ? checked
          : (checked[0] ?? freeform[0] ?? '');
      }
      return this.answers;
    },

    focusFirst() {
      const item = this.current();
      if (!item) return;
      const focusable = item.querySelector('input:not([disabled]), button:not([disabled]), textarea:not([disabled])');
      focusable?.focus({ preventScroll: true });
    },

    next() {
      if (!this.validate()) return;
      this.clearError();
      if (this.step < this.total - 1) {
        this.step += 1;
        this.sync();
        this.focusFirst();
      }
    },

    previous() {
      this.clearError();
      if (this.step > 0) {
        this.step -= 1;
        this.sync();
        this.focusFirst();
      }
    },

    skip() {
      this.clearError();
      if (this.step < this.total - 1) {
        this.step += 1;
        this.sync();
        this.focusFirst();
      } else {
        this.finish(true);
      }
    },

    reset() {
      this.submitted = false;
      this.step = 0;
      this.answers = {};
      this.rootEl.removeAttribute('data-submitted');
      this.items.forEach((item) => {
        item.hidden = false;
        item.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((input) => { input.checked = false; });
        item.querySelectorAll('[data-slot="questionnaire-input"], textarea').forEach((input) => { input.value = ''; });
        item.querySelectorAll('[data-slot="questionnaire-error"]').forEach((error) => { error.hidden = true; });
      });
      this.rootEl.querySelectorAll('[data-slot="questionnaire-actions"]').forEach((actions) => { actions.hidden = false; });
      this.sync();
      this.focusFirst();
    },

    finish(force = false) {
      if (this.submitted) return;
      if (!force && !this.validate()) return;
      this.collect();
      this.submitted = true;
      this.rootEl.setAttribute('data-submitted', 'true');
      this.items.forEach((item) => { item.hidden = true; });
      this.rootEl.querySelectorAll('[data-slot="questionnaire-actions"]').forEach((actions) => { actions.hidden = true; });
      const progress = this.rootEl.querySelector('[data-slot="questionnaire-progress"]');
      if (progress) progress.textContent = 'Completed';
      this.$dispatch('ui-questionnaire-submit', { answers: this.answers });
    },
  }));
}

function itemsExist(items) {
  return Array.isArray(items) && items.length > 0;
}
