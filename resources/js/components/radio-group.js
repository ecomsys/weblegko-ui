// Radio group: holds the shared value and sends a change event on user input.
export function registerRadioGroup(Alpine) {
  Alpine.data('uiRadioGroup', (options = {}) => ({
    name: options.name ?? '',
    value: options.value ?? '',
    init() {
      this.$watch('value', (value) => {
        this.$dispatch('ui-radio-group-change', { value });
      });
    },
  }));
}
