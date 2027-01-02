<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('file upload renders form, input, progress and existing files', function () {
    $html = BladeTestApp::render('<x-ui::file-upload name="docs[]" :multiple="true" accept=".pdf" label="Documents" description="PDF only" state="uploading" :progress="42" status-message="Uploading report" :files="[[\'name\' => \'report.pdf\', \'size\' => 2048]]" action="/upload" />');

    expect($html)->toContain('data-slot="file-upload"')
        ->toContain('data-state="uploading"')
        ->toContain('enctype="multipart/form-data"')
        ->toContain('action="/upload"')
        ->toContain('name="docs[]"')
        ->toContain('multiple')
        ->toContain('accept=".pdf"')
        ->toContain('Uploading report')
        ->toContain('data-slot="progress"')
        ->toContain('data-value="42"')
        ->toContain('data-slot="file-preview"')
        ->toContain('report.pdf')
        ->toContain('uiFileUpload');

    $disabled = BladeTestApp::render('<x-ui::file-upload disabled invalid :show-submit="false" />');
    expect($disabled)->toContain('disabled')
        ->toContain('aria-invalid="true"')
        ->not->toContain('type="submit"');
});

test('dropzone renders validation hints, input and list template', function () {
    $html = BladeTestApp::render('<x-ui::dropzone name="files[]" accept=".pdf,image/*" :max-files="3" :max-size="2097152" label="Drop files" invalid />');

    expect($html)->toContain('data-slot="dropzone"')
        ->toContain('data-dragging="false"')
        ->toContain('uiDropzone')
        ->toContain('name="files[]"')
        ->toContain('accept=".pdf,image/*"')
        ->toContain('up to 3 files')
        ->toContain('max 2 MB')
        ->toContain('data-slot="dropzone-list"')
        ->toContain('data-slot="dropzone-empty"')
        ->toContain('No files selected.')
        ->toContain('aria-invalid="true"');

    $single = BladeTestApp::render('<x-ui::dropzone :multiple="false" disabled :show-list="false" />');
    expect($single)->toContain('disabled')
        ->not->toContain('data-slot="dropzone-list"');
});

test('phone input renders country select, tel input and custom country list', function () {
    $html = BladeTestApp::render('<x-ui::phone-input name="contact_phone" value="555 123 4567" country="GB" label="Phone" description="Include area code" />');

    expect($html)->toContain('data-slot="phone-input"')
        ->toContain('name="contact_phone_country"')
        ->toContain('name="contact_phone"')
        ->toContain('value="555 123 4567"')
        ->toContain('United Kingdom')
        ->toContain('+44')
        ->toContain('Include area code')
        ->toContain('uiPhoneInput');

    $custom = BladeTestApp::render('<x-ui::phone-input :countries="[[\'code\' => \'DE\', \'dial\' => \'+49\', \'name\' => \'Germany\']]" country="DE" :show-flags="false" country-name="dial_country" />');
    expect($custom)->toContain('name="dial_country"')
        ->toContain('>+49</option>')
        ->not->toContain('🇩🇪 +49</option>');
});




test('password strength renders meter, criteria and toggle', function () {
    $html = BladeTestApp::render('<x-ui::password-strength name="password" value="Abc123!" description="Use a strong password" />');

    expect($html)->toContain('data-slot="password-strength"')
        ->toContain('name="password"')
        ->toContain('type="password"')
        ->toContain('uiPasswordStrength')
        ->toContain('data-strength="strong"')
        ->toContain('data-value="4"')
        ->toContain('Strong')
        ->toContain('data-criterion="length"')
        ->toContain('At least 8 characters')
        ->toContain('data-criterion="symbol"')
        ->toContain('Show password')
        ->toContain('Use a strong password')
        ->not->toContain('<x-ui::');

    $empty = BladeTestApp::render('<x-ui::password-strength :show-criteria="false" :show-toggle="false" :min-length="12" disabled invalid />');
    expect($empty)->toContain('data-strength="none"')
        ->toContain('At least 12 characters')
        ->toContain('disabled')
        ->toContain('aria-invalid="true"')
        ->not->toContain('type="button"')
        ->not->toContain('aria-label="Password requirements"');
});

test('form wizard renders steps, fields and footer controls', function () {
    $steps = "[
        ['title' => 'Account', 'description' => 'Your login details', 'fields' => [
            ['name' => 'name', 'label' => 'Full name', 'required' => true],
            ['name' => 'email', 'type' => 'email', 'label' => 'Email', 'placeholder' => 'you@example.com', 'required' => true],
        ]],
        ['title' => 'Preferences', 'fields' => [
            ['name' => 'plan', 'type' => 'select', 'label' => 'Plan', 'options' => ['basic' => 'Basic', 'pro' => 'Pro'], 'value' => 'pro'],
            ['name' => 'notes', 'type' => 'textarea', 'label' => 'Notes', 'rows' => 3],
            ['name' => 'terms', 'type' => 'checkbox', 'label' => 'Accept terms', 'required' => true],
        ]],
    ]";
    $html = BladeTestApp::render('<x-ui::form-wizard id="checkout" title="Setup" description="Complete two steps" :steps="'.$steps.'" submit-label="Finish" next-label="Continue" back-label="Go back" />');

    expect($html)->toContain('data-slot="form-wizard"')
        ->toContain('id="checkout"')
        ->toContain('uiFormWizard')
        ->toContain('data-wizard-step="0"')
        ->toContain('data-wizard-step="1"')
        ->toContain('data-slot="form-wizard-step"')
        ->toContain('name="name"')
        ->toContain('name="email"')
        ->toContain('name="plan"')
        ->toContain('name="notes"')
        ->toContain('name="terms"')
        ->toContain('<option value="pro" selected>Pro</option>')
        ->toContain('Finish')
        ->toContain('Continue')
        ->toContain('Go back')
        ->toContain('Step 1 of 2')
        ->toContain('Account')
        ->toContain('Preferences')
        ->toContain('data-slot="progress"')
        ->not->toContain('<x-ui::');

    $fallback = BladeTestApp::render('<x-ui::form-wizard :steps="[]" :show-progress="false" disabled />');
    expect($fallback)->toContain('Step 1')
        ->toContain('Step 1 of 1')
        ->toContain('disabled')
        ->not->toContain('data-slot="progress"');
});

test('signature pad renders canvas, hidden input and actions', function () {
    $html = BladeTestApp::render('<x-ui::signature-pad name="signature" label="Your signature" description="Draw below" placeholder="Sign here" :height="220" />');

    expect($html)->toContain('data-slot="signature-pad"')
        ->toContain('data-empty="true"')
        ->toContain('data-slot="signature-pad-canvas"')
        ->toContain('role="img"')
        ->toContain('aria-labelledby="signature-pad-')
        ->toContain('name="signature"')
        ->toContain('type="hidden"')
        ->toContain('Your signature')
        ->toContain('Sign here')
        ->toContain('height: 220px')
        ->toContain('Draw below')
        ->toContain('uiSignaturePad')
        ->toContain('Undo')
        ->toContain('Clear')
        ->not->toContain('<x-ui::');

    $compact = BladeTestApp::render('<x-ui::signature-pad :show-actions="false" disabled invalid />');
    expect($compact)->toContain('disabled')
        ->toContain('border-destructive')
        ->not->toContain('Undo')
        ->not->toContain('Clear');
});
