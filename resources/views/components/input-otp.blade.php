<?php
    $options = [
        'length' => $maxLength,
        'value' => $value,
        'pattern' => $pattern,
        'disabled' => $disabled,
    ];
?>
<div data-slot="input-otp" data-invalid="{{ $invalid ? 'true' : 'false' }}"
    x-data="{{ $alpine('uiInputOtp', $options) }}"
    x-on:click="focusInput()"
    {{ $attributes->twMerge(['group/input-otp relative flex w-fit items-center has-disabled:opacity-50']) }}>
    <input data-slot="input-otp-input" x-ref="input" type="text" @if ($id) id="{{ $id }}" @endif
        inputmode="{{ $inputMode }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $maxLength }}"
        value="{{ $value }}" aria-label="{{ $label }}" aria-invalid="{{ $invalid ? 'true' : 'false' }}" @disabled($disabled)
        x-on:input="onInput($event)" x-on:keydown="onKeydown($event)" x-on:keyup="onKeyup()"
        x-on:focus="onFocus()" x-on:blur="onBlur()" x-on:paste="onPaste($event)"
        class="absolute inset-0 z-20 size-full cursor-text opacity-0 disabled:cursor-not-allowed" />
    {{ $slot }}
    @if ($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="value" />
    @endif
</div>
