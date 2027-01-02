<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('gallery renders slides, thumbnails and navigation', function () {
    $html = BladeTestApp::render('<x-ui::gallery :images="[ [\'src\' => \'/a.jpg\', \'alt\' => \'First\', \'caption\' => \'One\'], [\'src\' => \'/b.jpg\', \'alt\' => \'Second\', \'caption\' => \'Two\'] ]" orientation="vertical" :lightbox="true" />');

    expect($html)->toContain('data-slot="gallery"')
        ->toContain('data-orientation="vertical"')
        ->toContain('data-slot="gallery-stage"')
        ->toContain('data-slot="gallery-slide"')
        ->toContain('data-slot="gallery-thumbnail"')
        ->toContain('aria-selected="true"')
        ->toContain('data-slot="gallery-prev"')
        ->toContain('data-slot="gallery-next"')
        ->toContain('data-slot="gallery-lightbox"')
        ->toContain('Show image 2 of 2');
});

test('lightbox renders trigger, slides and dialog controls', function () {
    $html = BladeTestApp::render('<x-ui::lightbox :images="[ \'/a.jpg\', [\'src\' => \'/b.jpg\', \'alt\' => \'Second\', \'caption\' => \'Two\'] ]" :zoom="true" />');

    expect($html)->toContain('data-slot="lightbox"')
        ->toContain('data-slot="lightbox-trigger"')
        ->toContain('data-slot="lightbox-overlay"')
        ->toContain('role="dialog"')
        ->toContain('aria-modal="true"')
        ->toContain('data-slot="lightbox-close"')
        ->toContain('data-slot="lightbox-prev"')
        ->toContain('data-slot="lightbox-next"')
        ->toContain('Open image viewer');
});

test('star rating renders full, half and empty stars with label', function () {
    $html = BladeTestApp::render('<x-ui::star-rating :value="3.5" :max="5" :show-value="true" :count="128" />');

    expect($html)->toContain('data-slot="star-rating"')
        ->toContain('role="img"')
        ->toContain('aria-label="Rated 3.5 out of 5"')
        ->toContain('data-slot="star-rating-value"')
        ->toContain('3.5')
        ->toContain('data-slot="star-rating-count"')
        ->toContain('(128)');

    expect(substr_count($html, '<svg'))->toBe(5);
});

test('rating input renders radiogroup, stars and hidden input', function () {
    $html = BladeTestApp::render('<x-ui::rating-input name="rating" :value="4" :max="5" label="Your rating" />');

    expect($html)->toContain('data-slot="rating-input"')
        ->toContain('role="radiogroup"')
        ->toContain('aria-label="Your rating"')
        ->toContain('data-slot="rating-input-star"')
        ->toContain('data-value="5"')
        ->toContain('data-slot="rating-input-input"')
        ->toContain('name="rating"')
        ->toContain('value="4"')
        ->toContain('&quot;value&quot;:4');
});

test('rating input renders disabled, readonly and invalid states', function () {
    $html = BladeTestApp::render('<x-ui::rating-input name="rating" value="2" disabled readonly invalid />');

    expect($html)->toContain('aria-disabled="true"')
        ->toContain('aria-readonly="true"')
        ->toContain('aria-invalid="true"')
        ->toContain('disabled');
});

test('quantity selector renders buttons and numeric input', function () {
    $html = BladeTestApp::render('<x-ui::quantity-selector name="qty" :value="3" :min="1" :max="10" :step="2" id="quantity" />');

    expect($html)->toContain('data-slot="quantity-selector"')
        ->toContain('data-slot="quantity-selector-decrease"')
        ->toContain('data-slot="quantity-selector-increase"')
        ->toContain('data-slot="quantity-selector-input"')
        ->toContain('name="qty"')
        ->toContain('value="3"')
        ->toContain('id="quantity"')
        ->toContain('&quot;min&quot;:1')
        ->toContain('&quot;max&quot;:10')
        ->toContain('&quot;step&quot;:2');
});

test('quantity selector renders disabled and readonly states', function () {
    $html = BladeTestApp::render('<x-ui::quantity-selector name="qty" value="1" disabled readonly invalid />');

    expect($html)->toContain('disabled')
        ->toContain('readonly')
        ->toContain('aria-invalid="true"');
});

test('price display renders price, original, discount, suffix and tax', function () {
    $html = BladeTestApp::render('<x-ui::price-display :price="79.99" :original="99.99" currency="USD" locale="en_US" suffix="/ month" tax="Taxes calculated at checkout" variant="inline" />');

    expect($html)->toContain('data-slot="price-display"')
        ->toContain('data-slot="price-display-current"')
        ->toContain('79.99')
        ->toContain('data-slot="price-display-original"')
        ->toContain('99.99')
        ->toContain('data-slot="price-display-discount"')
        ->toContain('-20%')
        ->toContain('data-slot="price-display-suffix"')
        ->toContain('/ month')
        ->toContain('data-slot="price-display-tax"')
        ->toContain('Taxes calculated at checkout');
});

test('price display supports custom discount label and hides discount', function () {
    $html = BladeTestApp::render('<x-ui::price-display :price="50" :original="100" discount-label="Save 50" />');
    expect($html)->toContain('Save 50');

    $hidden = BladeTestApp::render('<x-ui::price-display :price="50" :original="100" :show-discount="false" />');
    expect($hidden)->not->toContain('data-slot="price-display-discount"');
});

test('product badge maps statuses and renders custom labels', function () {
    $html = BladeTestApp::render('<x-ui::product-badge status="sale" />');
    expect($html)->toContain('data-slot="product-badge"')
        ->toContain('data-status="sale"')
        ->toContain('data-variant="destructive"')
        ->toContain('Sale');

    $custom = BladeTestApp::render('<x-ui::product-badge status="custom" label="Eco" variant="success" icon="leaf" />');
    expect($custom)->toContain('Eco')
        ->toContain('data-variant="success"');
});

test('color swatches renders options, selected state and hidden input', function () {
    $html = BladeTestApp::render('<x-ui::color-swatches name="color" value="black" :options="[ [\'value\' => \'black\', \'label\' => \'Black\', \'color\' => \'#000000\'], [\'value\' => \'white\', \'label\' => \'White\', \'color\' => \'#ffffff\', \'disabled\' => true] ]" :show-labels="true" />');

    expect($html)->toContain('data-slot="color-swatches"')
        ->toContain('role="radiogroup"')
        ->toContain('data-slot="color-swatch"')
        ->toContain('aria-checked="true"')
        ->toContain('aria-label="Black"')
        ->toContain('data-slot="color-swatches-input"')
        ->toContain('name="color"')
        ->toContain('value="black"')
        ->toContain('#000000');
});

test('product variants renders groups, options and hidden inputs', function () {
    $html = BladeTestApp::render('<x-ui::product-variants name="variant" :groups="[ [\'name\' => \'color\', \'label\' => \'Color\', \'type\' => \'color\', \'value\' => \'black\', \'options\' => [ [\'value\' => \'black\', \'label\' => \'Black\', \'color\' => \'#000\'], [\'value\' => \'red\', \'label\' => \'Red\', \'color\' => \'#f00\'] ] ], [\'name\' => \'size\', \'label\' => \'Size\', \'options\' => [ \'s\', \'m\', \'l\' ] ] ]" :unavailable="[ [\'color\' => \'red\', \'size\' => \'m\'] ]" />');

    expect($html)->toContain('data-slot="product-variants"')
        ->toContain('data-slot="product-variant-group"')
        ->toContain('data-group="color"')
        ->toContain('data-group="size"')
        ->toContain('data-slot="variant-option"')
        ->toContain('aria-checked="true"')
        ->toContain('data-slot="variant-clear"')
        ->toContain('name="variant[color]"')
        ->toContain('name="variant[size]"')
        ->toContain('&quot;unavailable&quot;');
});

test('before after slider renders both images, handle and labels', function () {
    $html = BladeTestApp::render('<x-ui::before-after-slider before="/before.jpg" after="/after.jpg" before-alt="Original" after-alt="Edited" before-label="Before" after-label="After" :position="30" orientation="vertical" />');

    expect($html)->toContain('data-slot="before-after"')
        ->toContain('data-orientation="vertical"')
        ->toContain('src="/before.jpg"')
        ->toContain('src="/after.jpg"')
        ->toContain('alt="Original"')
        ->toContain('alt="Edited"')
        ->toContain('data-slot="before-after-handle"')
        ->toContain('role="slider"')
        ->toContain('aria-valuenow="30"')
        ->toContain('data-slot="before-after-label-before"')
        ->toContain('data-slot="before-after-label-after"')
        ->toContain('&quot;position&quot;:30');
});
