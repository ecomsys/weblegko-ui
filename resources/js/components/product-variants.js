export function registerProductVariants(Alpine) {
  Alpine.data('uiProductVariants', (options = {}) => ({
    groups: Array.isArray(options.groups) ? options.groups : [],
    unavailable: Array.isArray(options.unavailable) ? options.unavailable : [],
    values: { ...(options.initial || {}) },
    disabled: !!options.disabled,
    readonly: !!options.readonly,
    clearable: options.clearable !== false,
    announcement: '',

    init() {
      const initial = options.initial || {};
      this.groups.forEach((group) => {
        const selected = initial[group.name] ?? null;
        const exists = selected !== null && group.options.some((opt) => opt.value === selected && !opt.disabled);
        this.values[group.name] = exists ? selected : null;
      });
    },

    findGroup(name) {
      return this.groups.find((group) => group.name === name) || null;
    },

    findOption(groupName, value) {
      const group = this.findGroup(groupName);
      return group ? group.options.find((opt) => opt.value === value) || null : null;
    },

    isSelected(groupName, value) {
      return this.values[groupName] === value;
    },

    isDisabled(groupName, value) {
      if (this.disabled) return true;
      const option = this.findOption(groupName, value);
      if (!option || option.disabled) return true;
      if (this.values[groupName] === value) return false;

      return this.unavailable.some((combo) => {
        if (!combo || combo[groupName] !== value) return false;
        return Object.keys(combo).every((key) => {
          if (key === groupName) return true;
          const selected = this.values[key];
          return selected !== null && selected !== undefined && selected !== '' && selected === combo[key];
        });
      });
    },

    enabledIndexes(groupName) {
      const group = this.findGroup(groupName);
      if (!group) return [];
      return group.options
        .map((opt, index) => (this.isDisabled(groupName, opt.value) ? -1 : index))
        .filter((index) => index >= 0);
    },

    tabIndex(groupName, index) {
      const group = this.findGroup(groupName);
      if (!group) return index;
      const selected = this.values[groupName];
      if (selected !== null && selected !== undefined && !this.isDisabled(groupName, selected)) {
        return group.options.findIndex((opt) => opt.value === selected);
      }
      const enabled = this.enabledIndexes(groupName);
      return enabled.length ? enabled[0] : index;
    },

    selectedLabel(groupName) {
      const group = this.findGroup(groupName);
      const selected = this.values[groupName];
      if (!group || selected === null || selected === undefined) return '';
      const option = group.options.find((opt) => opt.value === selected);
      return option ? option.label : '';
    },

    emit() {
      this.$el.dispatchEvent(new CustomEvent('ui-variants-change', {
        detail: { values: { ...this.values } },
        bubbles: true,
        composed: true,
      }));
    },

    select(groupName, value) {
      if (this.disabled || this.readonly || this.isDisabled(groupName, value)) return;
      if (this.values[groupName] === value) {
        if (!this.clearable) return;
        this.values[groupName] = null;
      } else {
        this.values[groupName] = value;
      }
      const option = this.findOption(groupName, value);
      this.announcement = this.values[groupName] === null
        ? 'Selection cleared'
        : (option?.label || value) + ' selected';
      this.emit();
    },

    clearGroup(groupName) {
      if (this.disabled || this.readonly || !this.clearable) return;
      if (this.values[groupName] === null || this.values[groupName] === undefined) return;
      this.values[groupName] = null;
      this.announcement = 'Selection cleared';
      this.emit();
    },

    clearAll() {
      if (this.disabled || this.readonly || !this.clearable) return;
      this.groups.forEach((group) => { this.values[group.name] = null; });
      this.announcement = 'Selections cleared';
      this.emit();
    },

    focusOption(groupName, value) {
      const target = this.$el.querySelector(
        '[data-slot="variant-option"][data-group="' + CSS.escape(groupName) + '"][data-value="' + CSS.escape(value) + '"]'
      );
      target?.focus({ preventScroll: true });
    },

    onGroupKeydown(event, groupName) {
      if (this.disabled || this.readonly) return;
      const group = this.findGroup(groupName);
      if (!group) return;
      const enabled = this.enabledIndexes(groupName);
      if (!enabled.length) return;
      const selected = this.values[groupName];
      let position = enabled.findIndex((index) => group.options[index].value === selected);
      if (position === -1) position = 0;
      let nextPosition = position;

      switch (event.key) {
        case 'ArrowRight':
        case 'ArrowDown':
          nextPosition = (position + 1) % enabled.length;
          break;
        case 'ArrowLeft':
        case 'ArrowUp':
          nextPosition = (position - 1 + enabled.length) % enabled.length;
          break;
        case 'Home':
          nextPosition = 0;
          break;
        case 'End':
          nextPosition = enabled.length - 1;
          break;
        default:
          return;
      }

      event.preventDefault();
      const nextOption = group.options[enabled[nextPosition]];
      if (this.values[groupName] !== nextOption.value) {
        this.values[groupName] = nextOption.value;
        this.announcement = nextOption.label + ' selected';
        this.emit();
      }
      this.$nextTick(() => this.focusOption(groupName, nextOption.value));
    },
  }));
}
