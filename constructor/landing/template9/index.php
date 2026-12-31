<?php

if(file_exists('engine.php')) {
    include 'engine.php';
}

$priceData = is_array($data['priceData'] ?? null) ? $data['priceData'] : [];
$price_old = trim((string) ($priceData['oldPrice'] ?? '598'));
$price_new = trim((string) ($priceData['newPrice'] ?? '299'));
$product_id = trim((string) ($priceData['id'] ?? '5'));
if ($price_old === '') {
    $price_old = '598';
}
if ($price_new === '') {
    $price_new = '299';
}
$discount = (float) $price_old > 0
    ? round(((float) $price_old - (float) $price_new) / (float) $price_old * 100)
    : 0;
$configured_discount_mode = $data['discount_mode'] ?? 'percent';
$discount_mode = in_array($configured_discount_mode, ['percent', 'fixed'], true)
    ? $configured_discount_mode
    : 'percent';
$discount_options = [
	['count' => 1, 'discount' => 0, 'label' => '1 шт'],
	['count' => 2, 'discount' => 5, 'label' => '2 шт'],
	['count' => 3, 'discount' => 10, 'label' => '3 шт'],
	['count' => 4, 'discount' => 15, 'label' => '4 шт'],
];

$fbp = isset($_GET['fbp']) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$productName = content('hero_title', 'Товар');
?>

<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= $productName; ?></title>
    <meta name="description" content="<?= content('hero_subtitle', 'Замовляйте товар за акційною ціною'); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.2/font/bootstrap-icons.min.css">

    <style>
        :root {
            --accent: #ff6b57;
            --accent-dark: #ea564b;
            --accent-soft: #fff1ee;
            --green: #16a34a;
            --green-dark: #12863d;
            --black: #1b1b1b;
            --text: #1f2937;
            --muted: #6b7280;
            --bg: #f5f3ef;
            --bg-soft: #fefaf8;
            --card: #fff;
            --border: #f1e7e2;
            --radius: 22px;
            --max: 430px;
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background:
                radial-gradient(circle at top, rgba(255, 107, 87, 0.12), transparent 22%),
                var(--bg);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.55;
            padding-bottom: 80px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            width: min(100%, var(--max));
            margin: auto;
            background: #fff;
            min-height: 100vh;
            box-shadow: 0 0 0 1px rgba(17,17,17,0.02);
        }

        /* HEADER */

        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(17,17,17,.06);
        }

        .header-inner {
            min-height: 60px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .brand {
            font-size: .96rem;
            font-weight: 900;
            letter-spacing: -.35px;
            color: var(--black);
        }

        .header-note {
            color: #555;
            font-size: .68rem;
            font-weight: 700;
            text-align: center;
            flex: 1;
        }

        .header-order {
            border: 0;
            background: linear-gradient(135deg, var(--black), #2b2b2b);
            color: #fff;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: .74rem;
            font-weight: 800;
            box-shadow: 0 10px 22px rgba(17,17,17,.12);
        }

        /* SALE BAR */

        .sale-bar {
            background: linear-gradient(90deg, var(--black), #2a2a2a);
            color: #fff;
            text-align: center;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .3px;
            padding: 9px 12px;
        }

        /* HERO */

        .hero {
            padding: 28px 16px 18px;
            text-align: center;
            background: linear-gradient(180deg, #fff 0%, #fffaf8 100%);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent-dark);
            background: var(--accent-soft);
            border: 1px solid rgba(255, 107, 87, 0.15);
            border-radius: 999px;
            padding: 7px 12px;
            font-size: .68rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 12px;
        }

        .hero h1 {
            margin: 0 auto 12px;
            max-width: 680px;
            font-size: clamp(2rem, 8vw, 3rem);
            line-height: 1.02;
            letter-spacing: -1.4px;
            font-weight: 980;
            color: var(--black);
        }

        .hero-subtitle {
            max-width: 620px;
            margin: 0 auto 18px;
            color: #5b6474;
            font-size: .92rem;
        }

        .hero-gallery-wrap {
            position: relative;
            margin-top: 8px;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 42px rgba(17,17,17,.08);
        }

        .discount {
            position: absolute;
            left: 12px;
            top: 12px;
            z-index: 5;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff;
            border-radius: 12px;
            padding: 8px 12px;
            font-size: .82rem;
            font-weight: 900;
            box-shadow: 0 12px 24px rgba(255,107,87,.28);
        }

        /* GALLERY */

        .product-gallery {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            background: #f3f3f1;
        }

        .product-gallery .carousel-inner {
            position: relative;
            /* aspect-ratio: 1 / 1; */
        }

        .product-gallery .carousel-item {
            display: none;
            width: 100%;
            height: 100%;
        }

        .product-gallery .carousel-item.active {
            display: block;
            animation: galleryFade .3s ease;
        }

        @keyframes galleryFade {
            from { opacity: .5; transform: scale(.99); }
            to { opacity: 1; transform: scale(1); }
        }

        .product-gallery img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            background: #fff;
        }

        .gallery-controls {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 12px;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px;
        }

        .gallery-prev,
        .gallery-next {
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            color: #fff;
            background: rgba(0,0,0,.55);
            display: grid;
            place-items: center;
        }

        .gallery-dots {
            display: flex;
            gap: 5px;
            align-items: center;
            justify-content: center;
        }

        .gallery-dot {
            width: 7px;
            height: 7px;
            padding: 0;
            border: 0;
            border-radius: 20px;
            background: rgba(255,255,255,.65);
        }

        .gallery-dot.active {
            width: 22px;
            background: #fff;
        }

        /* HERO BENEFITS */

        .hero-benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin: 16px 0;
        }

        .hero-benefit {
            padding: 12px 7px;
            background: linear-gradient(180deg, #fff, #fffaf8);
            border: 1px solid var(--border);
            border-radius: 14px;
            font-size: .66rem;
            font-weight: 800;
            line-height: 1.35;
            box-shadow: 0 8px 18px rgba(17,17,17,.02);
        }

        .hero-benefit i {
            display: block;
            color: var(--green);
            font-size: 1.15rem;
            margin-bottom: 5px;
        }

        /* PRICE */

        .price-box {
            margin-top: 14px;
            padding: 18px 16px 16px;
            border: 1px solid #f0e1dc;
            border-radius: 20px;
            background: linear-gradient(180deg, #fff, #fffaf7);
            box-shadow: 0 18px 34px rgba(255,107,87,.06);
        }

        .timer-label {
            color: #5b6474;
            font-size: .7rem;
            font-weight: 800;
        }

        .timer {
            display: inline-flex;
            gap: 4px;
            margin-top: 4px;
        }

        .timer span {
            min-width: 70px;
            padding: 5px 4px;
            border-radius: 8px;
            background: linear-gradient(180deg, #1a1a1a, #2d2d2d);
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            box-shadow: inset 0 -2px 0 rgba(255,255,255,.08);
        }

        .price-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 14px;
        }

        .old-price {
            color: #8b8f96;
            font-size: 1.2rem;
            text-decoration: line-through;
        }

        .new-price {
            color: var(--accent-dark);
            font-size: 2.2rem;
            line-height: 1;
            font-weight: 980;
            letter-spacing: -1px;
        }

        .price-caption {
            color: var(--accent-dark);
            font-size: .68rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .main-cta {
            width: 100%;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: #fff;
            padding: 15px 18px;
            margin-top: 14px;
            font-size: .9rem;
            font-weight: 900;
            box-shadow: 0 16px 30px rgba(22,163,74,.22);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .main-cta:hover {
            background: var(--green-dark);
            transform: translateY(-1px);
            box-shadow: 0 18px 28px rgba(22,163,74,.28);
        }

        /* TRUST */

        .trust-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin: 14px 0 4px;
        }

        .trust-item {
            color: #444d5a;
            font-size: .63rem;
            font-weight: 800;
            line-height: 1.3;
            background: #f9f7f5;
            border-radius: 12px;
            padding: 10px 8px;
            border: 1px solid #f1ece8;
			text-align: center;
        }

        .trust-item i {
            display: block;
            color: var(--green);
            font-size: 1rem;
            margin-bottom: 3px;
        }

        .orders-today {
            margin-top: 15px;
            font-size: .74rem;
            color: #586274;
        }

        .orders-today strong {
            color: var(--black);
        }

        /* SECTIONS */

        .section {
            padding: 30px 16px;
        }

        .section.gray {
            background: linear-gradient(180deg, #faf7f5, #f5f3ef);
        }

        .section-title {
            margin: 0 0 8px;
            font-size: clamp(1.5rem, 6vw, 2.1rem);
            line-height: 1.08;
            letter-spacing: -.8px;
            font-weight: 950;
            color: var(--black);
        }

        .section-subtitle {
            color: #586274;
            font-size: .9rem;
            margin: 0 0 18px;
        }

        .section-image {
            margin: 18px 0;
        }

        .section-image .product-gallery {
            border-radius: 16px;
        }

        /* PAINS */

        .pain-list {
            display: grid;
            gap: 8px;
            margin-top: 18px;
        }

        .pain-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 14px 12px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            font-size: .84rem;
            box-shadow: 0 10px 20px rgba(17,17,17,.02);
        }

        .pain-item i {
            flex: 0 0 auto;
            color: var(--accent);
            font-size: 1rem;
        }

        /* FEATURE CARDS */

        .feature-grid {
            display: grid;
            gap: 12px;
        }

        .feature-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 12px 22px rgba(17,17,17,.03);
        }

        .feature-card .feature-image {
            aspect-ratio: 1.2 / 1;
            overflow: hidden;
            background: #f4f4f2;
        }

        .feature-card .feature-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .feature-content {
            padding: 15px;
        }

        .feature-number {
            color: var(--accent);
            font-size: .7rem;
            font-weight: 900;
        }

        .feature-content h3 {
            margin: 4px 0 6px;
            font-size: 1.05rem;
            font-weight: 900;
        }

        .feature-content p {
            margin: 0;
            color: #666;
            font-size: .82rem;
        }

        /* BENEFITS */

        .benefit-list {
            display: grid;
            gap: 10px;
        }

        .benefit-card {
            display: grid;
            grid-template-columns: 1fr;
            overflow: hidden;
            background: #fff;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 12px 22px rgba(17,17,17,.03);
        }

        .benefit-card .benefit-image {
            aspect-ratio: 1.35 / 1;
        }

        .benefit-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .benefit-content {
            padding: 15px;
        }

        .benefit-content h3 {
            margin: 0 0 5px;
            font-size: 1.05rem;
            font-weight: 900;
        }

        .benefit-content p {
            margin: 0;
            color: #666;
            font-size: .83rem;
        }

        /* REVIEWS */

        .reviews {
            display: grid;
            gap: 10px;
        }

        .review {
            padding: 17px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 12px 20px rgba(17,17,17,.02);
        }

        .review-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 9px;
        }

        .review-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #eee;
            overflow: hidden;
            flex: 0 0 auto;
        }

        .review-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .review-name {
            font-weight: 900;
            font-size: .85rem;
        }

        .review-city {
            color: #888;
            font-size: .7rem;
        }

        .stars {
            color: #f5a623;
            letter-spacing: 1px;
            font-size: .75rem;
        }

        .review p {
            margin: 0;
            color: #555;
            font-size: .82rem;
        }

        /* ORDER */

        .order-section {
            padding: 30px 16px;
            background: linear-gradient(180deg, #171717, #101010);
            color: #fff;
        }

        .order-section .section-title {
            color: #fff;
        }

        .order-section .section-subtitle {
            color: #aaa;
        }

        .order-form {
            background: #fff;
            color: #222;
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 20px 28px rgba(0,0,0,.12);
        }

        .form-control {
            min-height: 51px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(229,57,53,.1);
        }

        .submit-button {
            width: 100%;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: #fff;
            padding: 15px;
            font-weight: 900;
            font-size: .9rem;
            box-shadow: 0 18px 26px rgba(22,163,74,.18);
        }

        .submit-button:hover {
            background: var(--green-dark);
        }

        /* MODAL */

        .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
        }

        .modal-body {
            padding: 24px;
        }

        /* FAQ */

        .faq {
            display: grid;
            gap: 7px;
        }

        .faq details {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 13px 15px;
            box-shadow: 0 8px 12px rgba(17,17,17,.01);
        }

        .faq summary {
            cursor: pointer;
            font-size: .82rem;
            font-weight: 800;
        }

        .faq p {
            margin: 10px 0 0;
            color: #666;
            font-size: .78rem;
        }

        /* FOOTER */

        .footer {
            padding: 25px 10px 20px;
            background: #111;
            color: #aaa;
            text-align: center;
            font-size: .7rem;
        }

        .footer strong {
            color: #fff;
        }

        /* STICKY */

        .sticky-bar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1100;
            padding: 8px 12px;
            background: rgba(255,255,255,.97);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(17,17,17,.06);
            box-shadow: 0 -12px 30px rgba(17,17,17,.08);
        }

        .sticky-inner {
            width: min(100%, var(--max));
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .sticky-price small {
            display: block;
            color: #697385;
            font-size: .62rem;
        }

        .sticky-price strong {
            color: var(--accent-dark);
            font-size: 1.08rem;
        }

        .sticky-button {
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: #fff;
            padding: 10px 20px;
            font-size: .78rem;
            font-weight: 900;
            box-shadow: 0 12px 24px rgba(22,163,74,.2);
        }

        @media (min-width: 768px) {
            body {
                background: #eceae6;
            }

            .page {
                width: min(100%, 480px);
                box-shadow: 0 0 60px rgba(0,0,0,.06);
            }

            .hero {
                padding: 10px 15px 10px;
            }

            .section,
            .order-section {
                padding-left: 15px;
                padding-right: 15px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .benefit-card {
                grid-template-columns: 1fr;
            }

            .sticky-bar {
                display: none;
            }

            body {
                padding-bottom: 0;
            }
        }

        @media (max-width: 500px) {
            .header-note {
                display: none;
            }

            .header-order {
                padding: 8px 10px;
            }

            .hero-benefit {
                font-size: .62rem;
            }

            .price-row {
                gap: 12px;
            }

            .new-price {
                font-size: 2.05rem;
            }

            .trust-row {
                gap: 6px;
            }
        }
		.currency {
			font-size: 1.5rem;
			letter-spacing: 0;
		}
    </style>
</head>

<body>

<div class="page">

    <!-- HEADER -->
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <?= $productName; ?>
            </div>

            <div class="header-note">
                <i class="bi bi-shield-check"></i>
                Оплата при отриманні
            </div>

            <button class="header-order js-order">
                Замовити
            </button>
        </div>
    </header>

    <div class="sale-bar">
        🔥 ЗНИЖКА -<?= $discount; ?>% · АКЦІЙНА ЦІНА ДІЄ ОБМЕЖЕНИЙ ЧАС
    </div>

    <!-- HERO -->
    <section class="hero">

        <div class="eyebrow">
            <i class="bi bi-stars"></i>
            Спеціальна пропозиція
        </div>

        <h1>
            <?= $productName; ?>
        </h1>

        <p class="hero-subtitle">
            <?= content('hero_subtitle', 'Якісний товар за спеціальною ціною. Замовляйте зараз.'); ?>
        </p>

        <div class="hero-gallery-wrap">
            <?php renderGalleryBlock('hero_gallery'); ?>

            <span class="discount">
                -<?= $discount; ?>%
            </span>
        </div>

        <div class="hero-benefits">
            <div class="hero-benefit">
                <i class="bi bi-truck"></i>
                Швидка доставка
            </div>

            <div class="hero-benefit">
                <i class="bi bi-cash-coin"></i>
                Оплата при отриманні
            </div>

            <div class="hero-benefit">
                <i class="bi bi-shield-check"></i>
                Гарантія якості
            </div>
        </div>

        <div class="price-box">

            <div class="timer-label">
                Ціна <?= $price_new; ?> грн діє ще
            </div>

            <div class="timer">
                <span id="timer-h">08</span>
                <span id="timer-m">00</span>
                <span id="timer-s">00</span>
            </div>

            <div class="price-row">
                <div>
                    <div class="price-caption">Звичайна ціна</div>
                    <div class="old-price" data-old-price="<?= $price_old; ?>"><?= $price_old; ?> грн</div>
                </div>

                <div style="height:42px;border-left:1px solid #ddd;"></div>

                <div>
                    <div class="price-caption">Акційна ціна</div>
                    <div class="new-price" data-new-price="<?= $price_new; ?>">
                        <?= $price_new; ?>
                        <span class="currency">грн</span>
                    </div>
                </div>
            </div>

            <button class="main-cta js-order">
                Замовити зі знижкою →
            </button>
        </div>

        <div class="trust-row">
            <div class="trust-item">
                <i class="bi bi-box-seam"></i>
                Швидка доставка
            </div>
            <div class="trust-item">
                <i class="bi bi-credit-card"></i>
                Без передоплати
            </div>
            <div class="trust-item">
                <i class="bi bi-arrow-repeat"></i>
                Гарантія повернення
            </div>
        </div>

        <div class="orders-today">
            Сьогодні замовили <strong>9 покупців</strong>
        </div>
    </section>

    <!-- ABOUT / PROBLEM -->
    <?php if (hasContent('about_product') || hasContent('pain_points')): ?>
    <section class="section gray">

        <?php if (hasContent('about_product')): ?>

            <div class="section-image">
                <?php renderGalleryBlock('about_gallery'); ?>
            </div>

            <h2 class="section-title">
                Про товар
            </h2>

            <p class="section-subtitle">
                <?= content('about_product'); ?>
            </p>

        <?php endif; ?>

        <?php if (hasContent('pain_points')): ?>

            <h2 class="section-title" style="margin-top:28px;">
                Вам це знайомо?
            </h2>

            <div class="pain-list">
                <?php foreach (getArray('pain_points') as $pain): ?>
                    <div class="pain-item">
                        <i class="bi bi-x-circle-fill"></i>
                        <span><?= htmlspecialchars($pain, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php renderGalleryBlock('pains_gallery', 'section-image'); ?>

        <?php endif; ?>

    </section>
    <?php endif; ?>

    <!-- TARGET AUDIENCE -->
    <?php if (hasContent('target_audience')): ?>
    <section class="section">

        <h2 class="section-title">
            Кому підійде цей товар
        </h2>

        <p class="section-subtitle">
            <?= content('target_audience'); ?>
        </p>

        <?php renderGalleryBlock('audience_gallery', 'section-image'); ?>

    </section>
    <?php endif; ?>

    <!-- BENEFITS -->
    <?php if (hasContent('benefits')): ?>
    <section class="section gray">

        <h2 class="section-title">
            Що ви отримаєте
        </h2>

        <p class="section-subtitle">
            Основні переваги товару
        </p>

        <?php renderGalleryBlock('benefits_gallery', 'section-image'); ?>

        <div class="benefit-list">
            <?php foreach (getArray('benefits') as $index => $benefit): ?>
                <div class="benefit-card">
                    <div class="benefit-content">
                        <h3><span style="color:var(--accent);"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?>.</span> <?= htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8'); ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- WHY / EXTENDED BENEFITS -->
    <?php if (hasContent('extended_benefits')): ?>
    <section class="section">

        <h2 class="section-title">
            Чому обирають саме його
        </h2>

        <?php renderGalleryBlock('why_choose_us_gallery', 'section-image'); ?>

        <div class="feature-grid">
            <?php foreach (getArray('extended_benefits') as $index => $benefit): ?>
                <div class="feature-card">
                    <div class="feature-content">
                        <div class="feature-number"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></div>
                        <p><?= htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- REVIEWS -->
    <?php if (hasContent('reviews')): ?>
    <section class="section gray">

        <h2 class="section-title">
            Відгуки покупців
        </h2>

        <p class="section-subtitle">
            Реальні враження наших клієнтів
        </p>

        <div class="reviews">
            <?php foreach (getArray('reviews') as $review): ?>
                <div class="review">
                    <div class="review-top">
                        <div class="review-avatar">
                            <i class="bi bi-person-fill" style="font-size:2rem;color:#aaa;display:grid;place-items:center;width:100%;height:100%;"></i>
                        </div>

                        <div>
                            <div class="review-name"><?= htmlspecialchars($review['author'] ?? 'Покупець', ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="review-city">Перевірений покупець</div>
                            <div class="stars">★★★★★</div>
                        </div>
                    </div>

                    <p>"<?= htmlspecialchars($review['text'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"</p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- ORDER -->
    <section class="order-section" id="order-form">

        <h2 class="section-title">
            Замовити — оплата при отриманні
        </h2>

        <p class="section-subtitle">
            Залиште свої дані — ми зв'яжемося з вами для підтвердження замовлення.
        </p>

        <div class="order-form">

            <form class="order_form" action="order.php" method="post">

                <input
                    class="form-control mb-2"
                    type="text"
                    placeholder="Ваше ім'я"
                    name="name"
                    required
                >

                <input
                    class="form-control mb-3"
                    type="text"
                    placeholder="Ваш номер телефону"
                    name="phone"
                    required
                >

                <input type="hidden" name="product" value="<?= $productName; ?>">
                <input type="hidden" name="product_id" value="<?= $product_id; ?>">
                <input type="hidden" name="product_price" value="<?= $price_new; ?>">
                <input type="hidden" name="fbp" value="<?= htmlspecialchars($fbp, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="count" value="1">
				<input type="hidden" name="payment" value="4"/>
				<input type="hidden" name="delivery" value="1"/>
				<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
				<input type="hidden" name="type" value="offer">

                <button type="submit" class="submit-button">
                    Підтвердити замовлення →
                </button>

            </form>

            <div class="trust-row" style="margin-top:15px;">
                <div class="trust-item">
                    <i class="bi bi-cash-coin"></i>
                    Оплата при отриманні
                </div>
                <div class="trust-item">
                    <i class="bi bi-truck"></i>
                    Нова Пошта
                </div>
                <div class="trust-item">
                    <i class="bi bi-shield-check"></i>
                    Гарантія якості
                </div>
            </div>

        </div>
    </section>

    <!-- FAQ -->
    <?php if (hasContent('faq')): ?>
    <section class="section gray">

        <h2 class="section-title">
            Часті питання
        </h2>

        <div class="faq">
            <?php foreach (getArray('faq') as $item): ?>
                <details>
                    <summary><?= htmlspecialchars($item['question'] ?? '', ENT_QUOTES, 'UTF-8'); ?></summary>
                    <p><?= htmlspecialchars($item['answer'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                </details>
            <?php endforeach; ?>
        </div>

    </section>
    <?php endif; ?>

    <!-- FOOTER -->
    <footer class="footer">
        <strong><?= $productName; ?></strong>
        <br><br>
        Оплата при отриманні · Доставка по Україні
        <br><br>
        Підтримка: 9:00–21:00
    </footer>

</div>

<!-- MOBILE STICKY -->
<div class="sticky-bar">
    <div class="sticky-inner">

        <div class="sticky-price">
            <small>Акційна ціна:</small>
            <strong data-new-price-small="<?= $price_new; ?>"><?= $price_new; ?> грн</strong>
        </div>

        <button class="sticky-button js-order">
            Замовити
        </button>

    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <h4 class="fw-bold text-center mb-1">
                    Швидке замовлення
                </h4>

                <p class="text-center text-muted small mb-4">
                    Зафіксуйте акційну ціну <?= $price_new; ?> грн
                </p>

                <form class="order_form" action="order.php" method="post">

                    <input
                        class="form-control mb-2"
                        type="text"
                        placeholder="Ваше ім'я"
                        name="name"
                        required
                    >

                    <input
                        class="form-control mb-3"
                        type="text"
                        placeholder="Ваш номер телефону"
                        name="phone"
                        required
                    >

                    <input type="hidden" name="product" value="<?= $productName; ?>">
                    <input type="hidden" name="product_id" value="<?= $product_id; ?>">
                    <input type="hidden" name="product_price" value="<?= $price_new; ?>">
                    <input type="hidden" name="fbp" value="<?= htmlspecialchars($fbp, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="count" value="1">
					<input type="hidden" name="payment" value="4">
					<input type="hidden" name="delivery" value="1">
					<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
					<input type="hidden" name="type" value="offer">

                    <button type="submit" class="submit-button">
                        Підтвердити замовлення →
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script src="maskedinput.js"></script>
<?php if ($discount_mode === 'percent'): ?>
	<script src="simple-select-persent.js"
		data-discount="<?= htmlspecialchars(json_encode($discount_options, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>">
	</script>
<?php endif; ?>
<?php if ($discount_mode === 'fixed'): ?>
	<script src="simple-select-count.js" data-pricenew="<?= $price_new; ?>"></script>
<?php endif; ?>

<script>

function formatPrice(price) {
  return price
    .toString()
    .replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-old-price]').forEach(el => {
		const price = Number(el.dataset.oldPrice);
		el.textContent = formatPrice(price) + ' грн';
    });
    document.querySelectorAll('[data-new-price-small]').forEach(el => {
		const price = Number(el.dataset.newPriceSmall);
		el.textContent = formatPrice(price) + ' грн';
    });
    document.querySelectorAll('[data-new-price]').forEach(el => {
		const price = Number(el.dataset.newPrice);
		el.textContent = formatPrice(price) + ' ';
		const currency = document.createElement('span');
		currency.className = 'currency';
		currency.textContent = 'грн';
		el.appendChild(currency);
    });

    /*
     * ORDER MODAL
     */
    const modalElement = document.getElementById('orderModal');
    const modal = new bootstrap.Modal(modalElement);

    document.querySelectorAll('.js-order').forEach(function (button) {
        button.addEventListener('click', function () {
            modal.show();
        });
    });

    /*
     * GALLERIES
     */
    document.querySelectorAll('.product-gallery').forEach(function (gallery) {

        const items = gallery.querySelectorAll('.carousel-item');
        const dots = gallery.querySelectorAll('.gallery-dot');

        if (!items.length) {
            return;
        }

        let current = 0;

        function showSlide(index) {
            current = (index + items.length) % items.length;

            items.forEach(function (item, i) {
                item.classList.toggle('active', i === current);
            });

            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === current);
            });
        }

        gallery.querySelector('.gallery-prev')?.addEventListener('click', function () {
            showSlide(current - 1);
        });

        gallery.querySelector('.gallery-next')?.addEventListener('click', function () {
            showSlide(current + 1);
        });

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                showSlide(parseInt(dot.dataset.slide, 10));
            });
        });

        let startX = 0;

        gallery.addEventListener('touchstart', function (event) {
            startX = event.touches[0].clientX;
        }, { passive: true });

        gallery.addEventListener('touchend', function (event) {
            const endX = event.changedTouches[0].clientX;
            const diff = startX - endX;

            if (Math.abs(diff) > 50) {
                showSlide(current + (diff > 0 ? 1 : -1));
            }
        }, { passive: true });

    });

    /*
     * TIMER
     */
    const h = document.getElementById('timer-h');
    const m = document.getElementById('timer-m');
    const s = document.getElementById('timer-s');

    if (h && m && s) {

        let deadline = new Date();
        deadline.setHours(23, 59, 59, 999);

        function updateTimer() {
            const now = new Date();

            if (now >= deadline) {
                deadline = new Date();
                deadline.setHours(23, 59, 59, 999);
            }

            const remainingMs = Math.max(0, deadline.getTime() - now.getTime());
            const totalSeconds = Math.floor(remainingMs / 1000);
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            h.textContent = String(hours).padStart(2, '0');
            m.textContent = String(minutes).padStart(2, '0');
            s.textContent = String(seconds).padStart(2, '0');
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    }

});
</script>

</body>
</html>