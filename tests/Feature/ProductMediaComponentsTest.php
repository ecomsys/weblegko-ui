<?php

use Weblegko\UI\Tests\Support\BladeTestApp;

test('stock indicator renders statuses, quantities and custom labels', function () {
    $html = BladeTestApp::render('<x-ui::stock-indicator status="low-stock" :quantity="3" :show-quantity="true" size="sm" />');

    expect($html)->toContain('data-slot="stock-indicator"')
        ->toContain('data-status="low-stock"')
        ->toContain('role="status"')
        ->toContain('Only 3 left')
        ->toContain('animate-pulse');

    $label = BladeTestApp::render('<x-ui::stock-indicator status="out-of-stock" label="Sold out" />');
    expect($label)->toContain('data-status="out-of-stock"')
        ->toContain('Sold out');

    $default = BladeTestApp::render('<x-ui::stock-indicator status="unknown" />');
    expect($default)->toContain('data-status="in-stock"')->toContain('In stock');

    $auto = BladeTestApp::render('<x-ui::stock-indicator :quantity="3" :show-quantity="true" />');
    expect($auto)->toContain('data-status="low-stock"')->toContain('Only 3 left');

    $autoOut = BladeTestApp::render('<x-ui::stock-indicator :quantity="0" />');
    expect($autoOut)->toContain('data-status="out-of-stock"')->toContain('Out of stock');

    $many = BladeTestApp::render('<x-ui::stock-indicator :quantity="42" :show-quantity="true" />');
    expect($many)->toContain('data-status="in-stock"')->toContain('42 in stock');
});



test('product card reuses gallery, price display, badges, rating, stock, wishlist and cart button', function () {
    $html = BladeTestApp::render('<x-ui::product-card title="Trail Shoe" url="/product/shoe" description="Light shoe" :images="[ \'/a.jpg\', \'/b.jpg\' ]" :price="79.99" :original="99.99" currency="USD" :badges="[ \'sale\', [\'status\' => \'new\'] ]" :rating="4.5" :review-count="24" stock="low-stock" :stock-quantity="2" product-id="shoe-1" />');

    expect($html)->toContain('data-slot="product-card"')
        ->toContain('data-product-id="shoe-1"')
        ->toContain('href="/product/shoe"')
        ->toContain('data-slot="gallery"')
        ->toContain('data-slot="price-display"')
        ->toContain('data-slot="product-badge"')
        ->toContain('data-status="sale"')
        ->toContain('data-slot="star-rating"')
        ->toContain('data-slot="stock-indicator"')
        ->toContain('data-status="low-stock"');
});

test('product card handles missing images and badges', function () {
    $html = BladeTestApp::render('<x-ui::product-card title="Basic" :price="10" stock="out-of-stock" :badges="[ \'featured\' ]" />');

    expect($html)->toContain('data-slot="product-card-image-placeholder"')
        ->toContain('data-slot="product-badge"');
});

test('product comparison renders products, attributes, differences and remove controls', function () {
    $html = BladeTestApp::render('<x-ui::product-comparison :products="[ [\'id\' => \'a\', \'title\' => \'Alpha\', \'image\' => \'/a.jpg\', \'url\' => \'/a\', \'price\' => 20, \'original\' => 30, \'rating\' => 4.5, \'reviewCount\' => 12, \'stock\' => \'in-stock\', \'attributes\' => [\'brand\' => \'Acme\', \'weight\' => \'200 g\']], [\'id\' => \'b\', \'title\' => \'Beta\', \'price\' => 25, \'rating\' => 4, \'stock\' => \'out-of-stock\', \'attributes\' => [\'brand\' => \'Acme\', \'weight\' => \'250 g\']] ]" :specs="[ [\'key\' => \'brand\', \'label\' => \'Brand\'], [\'key\' => \'weight\', \'label\' => \'Weight\'] ]" />');

    expect($html)->toContain('data-slot="product-comparison"')
        ->toContain('data-slot="comparison-product"')
        ->toContain('data-slot="comparison-remove"')
        ->toContain('uiProductComparison')
        ->toContain('data-slot="price-display"')
        ->toContain('data-slot="star-rating"')
        ->toContain('data-slot="stock-indicator"')
        ->toContain('data-row="brand"')
        ->toContain('data-row="weight"')
        ->toContain('data-differs="true"')
        ->toContain('Acme')
        ->toContain('250 g')
        ->toContain('&quot;ids&quot;:[&quot;a&quot;,&quot;b&quot;]');
});

test('product comparison renders empty state without products', function () {
    $html = BladeTestApp::render('<x-ui::product-comparison :products="[]" empty-label="Nothing to compare" />');

    expect($html)->toContain('data-slot="product-comparison-empty"')
        ->toContain('Nothing to compare');
});

test('review card renders rating, verified badge, initials, body and helpful count', function () {
    $html = BladeTestApp::render('<x-ui::review-card name="Jane Doe" :rating="4.5" title="Great" date="Jan 1, 2027" :verified="true" body="Very good product" :helpful="7" :images="[ \'/r.jpg\' ]" />');

    expect($html)->toContain('data-slot="review-card"')
        ->toContain('data-slot="review-avatar"')
        ->toContain('JD')
        ->toContain('data-slot="star-rating"')
        ->toContain('data-slot="product-badge"')
        ->toContain('Verified purchase')
        ->toContain('data-slot="review-title"')
        ->toContain('Great')
        ->toContain('Very good product')
        ->toContain('data-slot="review-images"')
        ->toContain('Helpful (7)');
});


test('review summary renders average rating, stars and recommended percentage', function () {
    $html = BladeTestApp::render('<x-ui::review-summary :rating="4.6" :count="128" :recommended="92" />');

    expect($html)->toContain('data-slot="review-summary"')
        ->toContain('data-slot="review-summary-value"')
        ->toContain('4.6')
        ->toContain('data-slot="star-rating"')
        ->toContain('128 reviews')
        ->toContain('92%')
        ->toContain('of customers recommend this product');
});





test('image cropper renders crop box, handles, aspect options and help text', function () {
    $html = BladeTestApp::render('<x-ui::image-cropper src="/photo.jpg" alt="Photo" aspect="16/9" :initial="[ \'x\' => 5, \'y\' => 10, \'width\' => 60, \'height\' => 50 ]" />');

    expect($html)->toContain('data-slot="image-cropper"')
        ->toContain('src="/photo.jpg"')
        ->toContain('alt="Photo"')
        ->toContain('data-slot="image-cropper-box"')
        ->toContain('role="group"')
        ->toContain('data-slot="image-cropper-handle"')
        ->toContain('data-handle="se"')
        ->toContain('uiImageCropper')
        ->toContain('&quot;aspect&quot;:1.777')
        ->toContain('&quot;x&quot;:5')
        ->toContain('&quot;width&quot;:60')
        ->toContain('Use arrow keys to move the crop area');

    $disabled = BladeTestApp::render('<x-ui::image-cropper src="/photo.jpg" disabled aspect="free" />');
    expect($disabled)->toContain('data-disabled="true"')
        ->toContain('&quot;aspect&quot;:null');
});

test('video player renders native video, source, tracks, poster and events', function () {
    $html = BladeTestApp::render('<x-ui::video-player src="/video.mp4" poster="/poster.jpg" type="video/mp4" title="Demo video" caption="A short clip" loop muted autoplay :controls="false" :tracks="[ [\'src\' => \'/subs.vtt\', \'kind\' => \'subtitles\', \'srclang\' => \'en\', \'label\' => \'English\', \'default\' => true] ]" aspect="square" />');

    expect($html)->toContain('data-slot="video-player"')
        ->toContain('data-aspect="square"')
        ->toContain('data-slot="video-player-video"')
        ->toContain('poster="/poster.jpg"')
        ->toContain('autoplay')
        ->toContain('muted')
        ->toContain('loop')
        ->toContain('playsinline')
        ->toContain('aria-label="Demo video"')
        ->toContain('<source src="/video.mp4" type="video/mp4"')
        ->toContain('src="/subs.vtt"')
        ->toContain('kind="subtitles"')
        ->toContain('srclang="en"')
        ->toContain('label="English"')
        ->toContain('default')
        ->toContain('x-on:play="emit(\'play\', $event)"')
        ->toContain('x-on:loadedmetadata="emit(\'ready\', $event)"')
        ->toContain('data-slot="video-player-caption"')
        ->toContain('A short clip');
});

test('file preview renders list, grid, type icons, sizes and remove actions', function () {
    $html = BladeTestApp::render('<x-ui::file-preview :files="[ [\'name\' => \'photo.png\', \'type\' => \'image/png\', \'size\' => 2048, \'url\' => \'/photo.png\'], [\'name\' => \'report.pdf\', \'type\' => \'application/pdf\', \'size\' => 1536000], [\'name\' => \'archive.zip\', \'size\' => 524288], [\'name\' => \'data.csv\', \'size\' => 2048], [\'name\' => \'clip.mp4\', \'size\' => 1024], [\'name\' => \'song.mp3\', \'size\' => 1024], [\'name\' => \'notes\', \'size\' => 0] ]" title="Files" />');

    expect($html)->toContain('data-slot="file-preview"')
        ->toContain('data-layout="list"')
        ->toContain('data-slot="file-preview-item"')
        ->toContain('data-slot="file-preview-remove"')
        ->toContain('uiFilePreview')
        ->toContain('data-slot="file-preview-thumbnail"')
        ->toContain('src="/photo.png"')
        ->toContain('PNG')
        ->toContain('PDF')
        ->toContain('ZIP')
        ->toContain('CSV')
        ->toContain('MP4')
        ->toContain('MP3')
        ->toContain('FILE')
        ->toContain('2 KB')
        ->toContain('1.5 MB')
        ->toContain('&quot;count&quot;:7');

    $grid = BladeTestApp::render('<x-ui::file-preview layout="grid" :files="[]" empty-label="No uploads" />');
    expect($grid)->toContain('data-layout="grid"')
        ->toContain('data-slot="file-preview-empty"')
        ->toContain('No uploads');
});
