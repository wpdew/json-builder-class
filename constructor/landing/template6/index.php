<?php
if (!defined('__RAZOM_UPSELLS_BOOTSTRAP__')) {
    define('__RAZOM_UPSELLS_BOOTSTRAP__', true);

    if (is_file(__DIR__ . '/_wpdew_order/autoload.php')) {
        require_once __DIR__ . '/_wpdew_order/autoload.php';
    }

    $razomProducts = [];
    if (class_exists(\Wpdew\Order\Razom\Storage::class)) {
        try {
            $razomStorage = new \Wpdew\Order\Razom\Storage(__DIR__ . '/razom-data');
            $razomPdo = $razomStorage->db();
            $razomStmt = $razomPdo->query(
                'SELECT id, name, old_price, new_price, image, description
                 FROM upsale_products
                 WHERE is_razom = 1
                 ORDER BY sort_order ASC, id ASC'
            );
            $razomProducts = $razomStmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $razomProducts = [];
        }
    }
}
?>
<?php
session_start();

// --- ЗАВАНТАЖЕННЯ ДАНИХ З JSON ---
$price_old = '630'; // Дефолтні значення
$price_new = '299';
$product_name = 'PinClean';
$title = 'ПРОФЕСІЙНИЙ ОЧИСНИК ДЛЯ ПРАЛЬНОЇ МАШИНИ';
$subtitle = 'ВІД НАЛЬОТУ ТА ЗАПАХУ • АНТИБАКТЕРІАЛЬНИЙ ЕФЕКТ • 1 Л';
$blocks = [];
$reviews = [];

if (file_exists('data.json')) {
    $json_data = json_decode(file_get_contents('data.json'), true);
    if ($json_data) {
        // Завантажуємо priceData
        if (isset($json_data['priceData'])) {
            $p = $json_data['priceData'];
            if (!empty($p['oldPrice'])) $price_old = $p['oldPrice'];
            if (!empty($p['newPrice'])) $price_new = $p['newPrice'];
            if (!empty($p['productname'])) $product_name = $p['productname'];
            if (!empty($p['title'])) $title = $p['title'];
            if (!empty($p['subtitle'])) $subtitle = $p['subtitle'];
        }
        // Завантажуємо блоки контенту та відгуки
        if (isset($json_data['blocks'])) $blocks = $json_data['blocks'];
        if (isset($json_data['reviews'])) $reviews = $json_data['reviews'];
    }
}

// Математика динамічних цін
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new3 = round($price_new * 2) / 3; // 1+1=3

$product_id = '12';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<title><?= htmlspecialchars($product_name); ?> – <?= htmlspecialchars($title); ?></title>
	<meta name="description" content="<?= htmlspecialchars($subtitle); ?>">
	<meta property="og:title" content="<?= htmlspecialchars($product_name); ?> — <?= htmlspecialchars($title); ?>">
	<meta property="og:description" content="<?= htmlspecialchars($subtitle); ?>">
	
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="css/style.css">

<?php if($fbp != ""){ ?>
	<!-- Facebook Pixel Code -->
	<script>
	!function(f,b,e,v,n,t,s)
	{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
	n.callMethod.apply(n,arguments):n.queue.push(arguments)};
	if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
	n.queue=[];t=b.createElement(e);t.async=!0;
	t.src=v;s=b.getElementsByTagName(e)[0];
	s.parentNode.insertBefore(t,s)}(window, document,'script',
	'https://connect.facebook.net/en_US/fbevents.js');
	fbq('init', '<? echo $fbp; ?>');
	fbq('track', 'PageView');
	</script>
	<noscript><img height="1" width="1" style="display:none"
	src="https://www.facebook.com/tr?id=<? echo $fbp; ?>&ev=PageView&noscript=1"
	/></noscript>
	<!-- End Facebook Pixel Code -->
<?php } ?>

<?php if($tiktok != ""){ ?>
	<!-- TikTok Pixel Code Start -->
	<script>
	!function (w, d, t) {
	w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(
	var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script")
	;n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};

	ttq.load('<?= $tiktok; ?>');
	ttq.page();
	}(window, document, 'ttq');
	</script>
	<!-- TikTok Pixel Code End -->
<?php } ?>
</head>

<body>
	<div class="topbar">
		<div class="topbar__inner">
			<div class="google-badge">
				<div class="google-badge__row">
					<span class="google-badge__g">G</span>
					<span class="google-badge__score">4.9</span>
					<span class="google-badge__stars">★★★★★</span>
				</div>
				<div class="google-badge__sub">GOOGLE ВІДГУКИ <span>(1 842)</span></div>
			</div>

			<div class="topbar__sales">
				<div class="topbar__sales-main">КУПЛЕНО СЬОГОДНІ: <b id="topSold">58 ШТ</b></div>
				<div class="topbar__sales-sub" id="lastOrder">ОСТАННЄ ЗАМОВЛЕННЯ: 4хв тому</div>
			</div>
		</div>
	</div>

	<main class="page">
		<section class="section">
			<div class="container">
				<div class="hero-card">
					<h1 class="hero-title"><?= htmlspecialchars($title); ?></h1>
					<div class="hero-subtitle"><?= htmlspecialchars($subtitle); ?></div>

					<div class="slider">
						<button class="slider__nav slider__nav--prev" id="prevBtn" type="button" aria-label="Попереднє фото">‹</button>
						<div class="slider__stage">
							<div class="slide is-active">
								<?php if(!empty($json_data['priceData']['img'])): ?>
									<img src="<?= $json_data['priceData']['img']; ?>" alt="<?= htmlspecialchars($product_name); ?>">
								<?php else: ?>
									<img src="images/IMG_1464.webp" alt="<?= htmlspecialchars($product_name); ?>">
								<?php endif; ?>
							</div>
						</div>
						<button class="slider__nav slider__nav--next" id="nextBtn" type="button" aria-label="Наступне фото">›</button>
					</div>

					<div class="pricebox">
						<div class="pricebox__old-wrap">
							<div class="pricebox__label">ЗВИЧАЙНА ЦІНА:</div>
							<div class="pricebox__old"><?= $price_old; ?> грн</div>
						</div>
						<div class="pricebox__new-wrap">
							<div class="pricebox__save">ВИГОДА -<?= $price_old - $price_new; ?> ГРН</div>
							<div class="pricebox__new"><?= $price_new; ?> грн</div>
						</div>
					</div>

					<div class="stock-inline">🔥 ЗАЛИШИЛОСЬ <span>МЕНШЕ 30 ШТ</span></div>

					<a href="#order" class="big-cta">ОФОРМИТИ ЗАМОВЛЕННЯ</a>
				</div>
			</div>
		</section>

		<!-- ДИНАМІЧНІ БЛОКИ З JSON -->
		<section class="section">
			<div class="container">
				<?php if(!empty($blocks)): ?>
					<?php foreach($blocks as $block): ?>
						<div class="content-card mb-4">
							<?= $block['content']; ?>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					<div class="content-card">
						<h2 class="content-card__title">ГЛИБОКЕ ОЧИЩЕННЯ ЗСЕРЕДИНИ</h2>
						<div class="content-card__subtitle">НАЛІТ • ЗАПАХ • ЗАБРУДНЕННЯ</div>
						<p class="content-card__text">
							Навіть коли техніка зовні виглядає чистою, всередині можуть накопичуватися залишки засобів, наліт і бруд. 
							<b><?= htmlspecialchars($product_name); ?></b> допомагає швидко розв'язати цю проблему.
						</p>
						<img class="content-card__image" src="images/IMG_1467.webp" alt="Очищення">
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- ВІДГУКИ -->
		<section class="section reviews-section" id="reviews">
			<div class="container">
				<h2 class="section-title section-title--left">ВІДГУКИ НАШИХ КЛІЄНТІВ</h2>

				<?php if(!empty($reviews)): ?>
					<?php foreach($reviews as $review): ?>
						<div class="review-card">
							<div class="review-card__head">
								<div class="review-card__avatar">
									<?php if(!empty($review['img'])): ?>
										<img src="<?= $review['img']; ?>" alt="avatar" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
									<?php else: ?>
										<?= mb_substr($review['name'] ?? 'К', 0, 1); ?>
									<?php endif; ?>
								</div>
								<div>
									<div class="review-card__name"><?= htmlspecialchars($review['name']); ?></div>
									<?php if(!empty($review['date'])): ?>
										<div class="review-card__date"><?= htmlspecialchars($review['date']); ?></div>
									<?php endif; ?>
								</div>
							</div>
							<div class="review-card__stars">★★★★★</div>
							<div class="review-card__text"><?= htmlspecialchars($review['text']); ?></div>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					<div class="review-card">
						<div class="review-card__head">
							<div class="review-card__avatar">М</div>
							<div>
								<div class="review-card__name">Олена Марченко</div>
								<div class="review-card__date">21 черв. 2026 р.</div>
							</div>
						</div>
						<div class="review-card__stars">★★★★★</div>
						<div class="review-card__text">Чудовий засіб! Дуже задоволена результатом. Все очистилося і зник неприємний запах.</div>
					</div>
				<?php endif; ?>

				<a href="#order" class="big-cta review-cta">ЗАМОВИТИ ЗІ ЗНИЖКОЮ</a>
			</div>
		</section>

		<section class="section">
			<div class="container">
				<h2 class="section-title">ЯК ЗАМОВИТИ?</h2>
				<div class="how-grid">
					<div class="how-card"><span class="how-card__num">01</span>
						<div>
							<h3>ЗАЯВКА</h3>
							<p>Залишаєте замовлення на сайті через форму</p>
						</div><span class="how-card__icon">📝</span>
					</div>
					<div class="how-card"><span class="how-card__num">02</span>
						<div>
							<h3>ПІДТВЕРДЖЕННЯ</h3>
							<p>Менеджер зв'яжеться для уточнення деталей</p>
						</div><span class="how-card__icon">📞</span>
					</div>
					<div class="how-card"><span class="how-card__num">03</span>
						<div>
							<h3>ВІДПРАВКА</h3>
							<p>Швидка доставка Новою Поштою (1–2 дні)</p>
						</div><span class="how-card__icon">🚚</span>
					</div>
					<div class="how-card"><span class="how-card__num">04</span>
						<div>
							<h3>ОТРИМАННЯ</h3>
							<p>Оплата при отриманні після перевірки</p>
						</div><span class="how-card__icon">📦</span>
					</div>
				</div>
			</div>
		</section>

		<!-- ФОРМА ЗАМОВЛЕННЯ -->
		<section class="section order-section" id="order">
			<div class="container">
				<div class="order-card">
					<h2 class="section-title">ОФОРМЛЕННЯ ЗАМОВЛЕННЯ</h2>

					<div class="order-product-box">
						<div class="order-product-box__image-wrap">
							<?php if(!empty($json_data['priceData']['img'])): ?>
								<img src="<?= $json_data['priceData']['img']; ?>" alt="<?= htmlspecialchars($product_name); ?>" class="order-product-box__image">
							<?php else: ?>
								<img src="images/IMG_1464.webp" alt="<?= htmlspecialchars($product_name); ?>" class="order-product-box__image">
							<?php endif; ?>
						</div>
					</div>

					<div class="order-price-box">
						<div class="order-price-box__top">
							<div class="order-price-box__old-wrap">
								<div class="order-price-box__label">ЗВИЧАЙНА ЦІНА:</div>
								<div class="order-price-box__old"><?= $price_old; ?> грн</div>
							</div>

							<div class="order-price-box__new-wrap">
								<div class="order-price-box__save">ВИГОДА -<?= $price_old - $price_new; ?> ГРН</div>
								<div class="order-price-box__new"><?= $price_new; ?> грн</div>
							</div>
						</div>

						<form action="order.php" method="POST" class="main-order-form">
							<label>
								Оберіть кількість *
								<select name="comment" class="form-control form-select mb-3" required="">
									<option value="" selected="" disabled="">Оберіть кількість</option>
									<option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?>грн</option>
									<option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">1+1=3 шт - <?= round($price_new3 * 3); ?>грн</option>
								</select>
							</label>

							<label>
								Введіть ваше ім’я *
								<input type="text" name="name" required="" placeholder="Ім'я">
							</label>

							<label>
								Введіть номер телефону *
								<input type="tel" name="phone" required="" placeholder="Телефон">
							</label>

							<input type="hidden" name="product" id="hiddenProduct" value="<?= htmlspecialchars($product_name); ?>" />
							<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" />
							<input type="hidden" name="product_price" id="product_price" value="<?= $price_new; ?>" />
							<input type="hidden" name="fbp" id="fbp" value="<?= $fbp; ?>" />
							<input type="hidden" name="count" value="1"/>
							<input type="hidden" name="payment" value="4"/>
							<input type="hidden" name="delivery" value="1"/>
							<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
							<input type="hidden" name="type" value="offer">

							<button class="big-cta" type="submit">
								ПІДТВЕРДИТИ ЗАМОВЛЕННЯ
							</button>
						<?php if (!empty($razomProducts)): ?>
<style>
		.frequently-bought {
			--fb-bg: #ffffff;
			--fb-surface: #f8fafc;
			--fb-border: #e2e8f0;
			--fb-text: #0f172a;
			--fb-muted: #64748b;
			--fb-accent: #16a34a;
			--fb-accent-soft: #f0fdf4;
			--fb-danger: #94a3b8;
			margin: 20px 0;padding: 16px;background: var(--fb-surface);border: 1px solid var(--fb-border);border-radius: 16px;font-family: inherit;color: var(--fb-text);
		}
		.frequently-bought h3 {margin: 0 0 12px;font-size: 16px;font-weight: 700;line-height: 1.3;text-align: center;}
		.upsell-item {display: grid;grid-template-columns: 56px 1fr auto;align-items: center;gap: 12px;padding: 10px 12px;margin-bottom: 8px;background: var(--fb-bg);border: 1px solid var(--fb-border);border-radius: 12px;cursor: pointer;transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;user-select: none;}
		.upsell-item:last-of-type {margin-bottom: 0;}
		.upsell-item:hover {border-color: #cbd5e1;}
		.upsell-item img {width: 56px;height: 56px;object-fit: cover;border-radius: 10px;border: 1px solid var(--fb-border);background: var(--fb-surface);display: block;}
		.upsell-item > span {display: flex;flex-direction: column;gap: 4px;min-width: 0;}
		.upsell-name {font-size: 14px;font-weight: 600;line-height: 1.3;color: var(--fb-text);white-space: nowrap;overflow: hidden;text-overflow: ellipsis;}
		.upsell-price {display: flex;align-items: baseline;gap: 8px;font-size: 13px;}
		.upsell-price s {color: var(--fb-danger);font-size: 12px;}
		.upsell-price b {color: var(--fb-text);font-weight: 700;}
		.upsell-checkbox {position: relative;appearance: none;-webkit-appearance: none;width: 46px;height: 26px;margin: 0;border-radius: 999px;background: #cbd5e1;cursor: pointer;flex-shrink: 0;transition: background-color 0.2s ease;}
		.upsell-checkbox::after {content: "";position: absolute;top: 2px;left: 3px;width: 20px;height: 20px;border-radius: 50%;background: #ffffff;box-shadow: 0 1px 3px rgba(15, 23, 42, 0.25);transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);}
		.upsell-checkbox:checked {background: var(--fb-accent);}
		.upsell-checkbox:checked::after {transform: translateX(20px);}
		.upsell-checkbox:focus-visible {outline: 2px solid var(--fb-accent);outline-offset: 2px;}
		.upsell-item:has(.upsell-checkbox:checked) {background: var(--fb-accent-soft);border-color: var(--fb-accent);box-shadow: 0 0 0 1px rgba(22, 163, 74, 0.15);}
		.upsell-total {margin-top: 12px;padding-top: 12px;border-top: 1px dashed var(--fb-border);display: flex;justify-content: flex-start;align-items: center;font-size: 14px;font-weight: 600;color: var(--fb-muted);}
		#upsell-total-value {color: var(--fb-text);font-size: 16px;font-weight: 700;padding: 0 10px;}
		</style>
<div class="frequently-bought" data-razom-upsells-block="1">
    <h3>З цим товаром часто замовляють</h3>
    <?php foreach ($razomProducts as $product): ?>
        <label class="upsell-item">
            <img src="<?= htmlspecialchars((string) $product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <span>
                <span class="upsell-name"><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="upsell-price">
                    <s><?= htmlspecialchars((string) $product['old_price'], ENT_QUOTES, 'UTF-8'); ?> грн</s>
                    <b><?= htmlspecialchars((string) $product['new_price'], ENT_QUOTES, 'UTF-8'); ?> грн</b>
                </span>
            </span>
            <input
                type="checkbox"
                class="upsell-checkbox"
                data-id="<?= (int) $product['id']; ?>"
                data-name="<?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                data-price="<?= htmlspecialchars((string) $product['new_price'], ENT_QUOTES, 'UTF-8'); ?>"
            >
        </label>
    <?php endforeach; ?>
    <div class="upsell-total">Допродажі: <span id="upsell-total-value">0</span> грн</div>
</div>
<?php endif; ?>
<input type="hidden" name="upsells" class="razom-upsells-field" value="[]">
</form>
					</div>
				</div>
			</div>
		</section>

		<footer class="footer">
			<div class="container">
				<div class="footer__top">
					<div class="footer__brand">GARANT <span>COMFORT</span></div>
					<div class="footer__insta">◎</div>
				</div>

				<div class="footer__grid">
					<div class="footer-column">
						<h4>Покупцям</h4>
						<ul>
							<li><a href="#reviews">Відгуки</a></li>
							<li><a href="#order">Доставка та оплата</a></li>
							<li><a href="exchange.html">Обмін та повернення</a></li>
						</ul>
					</div>

					<div class="footer-column">
						<h4>Інфо</h4>
						<ul>
							<li><a href="privacy.html">Політика конфіденційності</a></li>
							<li><a href="offer.html">Публічна оферта</a></li>
						</ul>
					</div>
				</div>
			</div>
		</footer>

		<div class="sticky-bar">
			<div class="sticky-bar__left">
				<div class="sticky-bar__icon">⏳</div>
				<div>
					<div class="sticky-bar__title">УВАГА! ОБМЕЖЕНА КІЛЬКІСТЬ</div>
					<div class="sticky-bar__sub">Залишилось: <b id="stickyStock">27 шт.</b> по акції</div>
				</div>
			</div>
			<a href="#order" class="sticky-bar__btn">ЗАМОВИТИ</a>
		</div>

		<script src="js/app.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> 
		<script src="js/maskedinput.js"></script>  
		<script>
		$('select[name="comment"]').on('change', function() {
		   var count = $(this).find('option:selected').data('count');
		   var prise = $(this).find('option:selected').data('prise');
		   var product_id = $(this).find('option:selected').data('productid');
		   $('input[name="count"]').val(count);
		   $('input[name="product_price"]').val(prise);
		   $('input[name="product_id"]').val(product_id);
		});
		</script>
	</main>
<script>
/* __RAZOM_UPSELLS_SCRIPT__ */
(function () {
    var forms = document.querySelectorAll('form[action="order.php"]');
    if (!forms.length) return;

    forms.forEach(function (form) {
        var checkboxes = form.querySelectorAll('.upsell-checkbox');
        var upsellsField = form.querySelector('.razom-upsells-field');
        var totalNode = form.querySelector('#upsell-total-value');
        if (!checkboxes.length || !upsellsField || !totalNode) return;

        function updateUpsells() {
            var upsells = [];
            var total = 0;
            checkboxes.forEach(function (checkbox) {
                if (!checkbox.checked) return;
                var price = parseFloat(checkbox.getAttribute('data-price') || '0');
                total += price;
                upsells.push({
                    id: checkbox.getAttribute('data-id') || '',
                    name: checkbox.getAttribute('data-name') || '',
                    price: price,
                    count: 1
                });
            });
            upsellsField.value = JSON.stringify(upsells);
            totalNode.textContent = String(total);
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateUpsells);
        });
        updateUpsells();
    });
})();
</script>
</body>
</html>