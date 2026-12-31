<?php
session_start();

$dataFile = __DIR__ . '/data.json';
$data = file_exists($dataFile)
    ? (json_decode(file_get_contents($dataFile), true) ?: [])
    : [];

function content($key, $default = '') {
    global $data;
    $value = $data[$key] ?? $default;
    
    if (is_array($value)) {
        return '';
    }
    
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function hasContent($key) {
    global $data;
    $value = $data[$key] ?? null;
    
    if (is_array($value)) {
        return !empty($value);
    }
    
    return !empty($value);
}

function getArray($key) {
    global $data;
    return is_array($data[$key] ?? null) ? $data[$key] : [];
}

function renderGalleryBlock($galleryKey, $class = '') {
    global $data;

    if (empty($data[$galleryKey]) || !is_array($data[$galleryKey])) {
        return;
    }

    $galleryList = array_values($data[$galleryKey]);
    $carouselId = 'carousel-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $galleryKey);
    $total = count($galleryList);
    ?>
    <div id="<?= $carouselId; ?>" class="product-gallery <?= $class; ?>">
        <div class="carousel-inner">
            <?php foreach ($galleryList as $index => $imgUrl): ?>
                <?php $safeUrl = htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8'); ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : ''; ?>">
                    <img src="<?= $safeUrl; ?>" alt="Фото товару" loading="<?= $index === 0 ? 'eager' : 'lazy'; ?>">
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total > 1): ?>
            <div class="gallery-controls">
                <button type="button" class="gallery-prev" data-carousel="#<?= $carouselId; ?>" aria-label="Попереднє фото">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="gallery-dots">
                    <?php foreach ($galleryList as $index => $imgUrl): ?>
                        <button
                            type="button"
                            class="gallery-dot <?= $index === 0 ? 'active' : ''; ?>"
                            data-carousel="#<?= $carouselId; ?>"
                            data-slide="<?= $index; ?>"
                            aria-label="Фото <?= $index + 1; ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="gallery-next" data-carousel="#<?= $carouselId; ?>" aria-label="Наступне фото">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
