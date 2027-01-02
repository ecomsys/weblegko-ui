// Phone Input: выбор кода страны и формирование E.164 в событии.
export function registerPhoneInput(Alpine) {
  Alpine.data('uiPhoneInput', (options = {}) => ({
    country: options.country || 'US',
    countries: Array.isArray(options.countries) ? options.countries : [],
    disabled: !!options.disabled,

    info() {
      return this.countries.find((item) => item.code === this.country)
        ?? this.countries[0]
        ?? { code: '', dial: '', name: '' };
    },

    emit() {
      const input = this.$refs.number;
      const raw = input ? input.value : '';
      const info = this.info();
      let digits = raw.replace(/\D/g, '');
      const dialDigits = String(info.dial || '').replace(/\D/g, '');
      if (raw.trim().startsWith('+') && dialDigits && digits.startsWith(dialDigits)) {
        digits = digits.slice(dialDigits.length);
      }
      digits = digits.replace(/^0+/, '');
      const e164 = info.dial && digits ? info.dial + digits : '';
      this.$dispatch('ui-phone-change', {
        value: raw,
        country: info.code,
        countryName: info.name,
        dialCode: info.dial,
        number: digits,
        e164,
      });
    },

    onNumberInput(event) {
      if (this.disabled) return;
      const input = event.target;
      const clean = input.value.replace(/[^0-9+\-().\s]/g, '').slice(0, 24);
      if (clean !== input.value) input.value = clean;
      this.emit();
    },

    onCountryChange() {
      if (this.disabled) return;
      this.emit();
    },
  }));
}
