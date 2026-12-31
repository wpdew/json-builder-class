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
$price_old = '1598'; // Дефолтні значення
$price_new = '799';
$product_name = 'Сарафан';
$title = 'Легкий та комфортний сарафан для спекотних літніх днів';
$subtitle = 'для спекотних літніх днів 🌸';
$blocks = [];
$reviews = [];

if (file_exists('data.json')) {
    $json_data = json_decode(file_get_contents('data.json'), true);
    if ($json_data) {
        // Завантажуємо priceData
        if (isset($json_data['priceData'])) {
            $p = $json_data['priceData'];
            //if (!empty($p['oldPrice'])) $price_old = $p['oldPrice'];
            //if (!empty($p['newPrice'])) $price_new = $p['newPrice'];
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
$price_new2 = round($price_new - ($price_new * 0.05)); // -5%
$price_new3 = round($price_new - ($price_new * 0.1));  // -10%
$price_new4 = round($price_new - ($price_new * 0.15)); // -15%

$product_id = '5';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;

$main_img = !empty($json_data['priceData']['img']) ? $json_data['priceData']['img'] : 'images/main.webp';
?>
<!doctype html>
<html lang="uk">

<head>
	<meta charset="utf-8">

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

	<title><?= htmlspecialchars($product_name); ?> – <?= htmlspecialchars($title); ?></title>
	<meta content="width=480" name="viewport">
	<meta name="description" content="<?= htmlspecialchars($subtitle); ?>">
	<link rel="stylesheet" href="css/style.css">

	<?php $url = ''; ?>
	<meta property="og:locale" content="ua_UA"/>
	<meta property="og:type" content="product"/>
	<meta property="og:title" content="<?= htmlspecialchars($title); ?>"/>
	<meta property="og:description" content="<?= htmlspecialchars($subtitle); ?>"/>
	<meta property="og:url" content="<?= $url; ?>"/>
	<meta property="og:site_name" content=""/>
	<meta property="og:image" content="<?= $main_img; ?>" />
	<meta property="og:image:width" content="968">
	<meta property="og:image:height" content="504">
	
	<script type="application/ld+json" id="mySchema">
		{
			"@context": "https://schema.org/",
			"@type": "Offer",
			"sku": 1458,
			"name": "<?= htmlspecialchars($product_name); ?>",
			"category": "Товары",
			"availability": "https://schema.org/InStock",
			"price": <?= $price_new; ?>,
			"priceCurrency": "UAH"
		}
	</script>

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
<style>
:root {
	--tov-main-color: #1c6d00;
	--button-color: linear-gradient(180deg, #cf0000 0%, #8d0000 100%);
    --button-shadow-color: #9a0000;
	--accent: #ff0000;
	--green: #117d12;
	--yellow: #f1c40f;
	--c-primary: #F97316;
    --c-primary-dark: #EA580C;
    --c-primary-glow: rgba(249, 115, 22, .22);
    --c-primary-light: #FFF7ED;
    --c-gold: #FBBF24;
    --c-dark: #1C1A17;
    --c-dark-2: #262320;
    --c-bg: #F7F5F0;
    --c-white: #FFFFFF;
    --c-border: #E8E4DC;
    --c-green: #15803D;
    --c-green-light: #F0FDF4;
    --c-green-border: #86EFAC;
    --c-red: #DC2626;
    --c-red-light: #FEF2F2;
    --c-muted: #57534E;
    --s-1: 4px;
    --s-2: 8px;
    --s-3: 12px;
    --s-4: 16px;
    --s-5: 20px;
    --s-6: 24px;
    --s-7: 28px;
    --s-8: 32px;
    --s-10: 40px;
    --s-12: 48px;
    --s-16: 64px;
    --r-sm: 8px;
    --r-md: 14px;
    --r-lg: 20px;
    --r-full: 999px;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, .06);
    --shadow-md: 0 4px 12px rgba(0, 0, 0, .08);
    --shadow-lg: 0 8px 24px rgba(0, 0, 0, .12);
    --shadow-glow: 0 4px 20px var(--c-primary-glow);
    --ease: cubic-bezier(.4, 0, .2, 1);
    --ease-bounce: cubic-bezier(.34, 1.56, .64, 1);
    --font: 'Manrope', -apple-system, sans-serif;
    --media-image-fit: cover;
    --media-main-ratio: 1 / 1;
    --media-main-min-height: 360px;
    --media-detail-ratio: 4 / 5;
    --media-detail-min-height: 460px;
    --media-review-ratio: 4 / 3;
    --media-review-min-height: 165px;
}
</style>
</head>

<body>

	<div class="content-wrap">
		<h1 class="uppercase center white b green_bg h1header">
			<?= htmlspecialchars($title); ?>
		</h1>
		<p class="center white b green_bg h2header">
			<?= htmlspecialchars($subtitle); ?>
		</p>
		
		<img alt="<?= htmlspecialchars($product_name); ?>" title="<?= htmlspecialchars($product_name); ?>" src="<?= $main_img; ?>" style="width: 100%">

		<div class="star-rating">
			<span class="stars">★★★★★</span>
			<span class="rating-text">4.8 / 5 &nbsp;·&nbsp; 127 відгуків</span>
			замовлень: 1954
		</div>
		<div class="benefits_list clearfix">
			<div class="benefit_item">100% гарантія якості</div>
			<div class="benefit_item">Обмежена пропозиція</div>
			<div class="benefit_item">Оплата при<br> отриманні</div>
		</div>

		<div class="promo-block">
			<div class="promo-pricing">
				<div class="price-old-wrap">
					<span class="price-old"><?= $price_old; ?> грн</span>
					<span class="price-discount">-<?= $discount; ?>%</span>
				</div>
				<div class="price-current"><?= $price_new; ?> <span>грн</span></div>
				<div class="promo-timer">
					<svg class="icon-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<circle cx="12" cy="12" r="10"></circle>
						<polyline points="12 6 12 16 14"></polyline>
					</svg>
					Акція діє сьогодні!
				</div>
			</div>

			<div class="promo-divider"></div>

			<div class="promo-actions">
				<a href="#order_form" style="text-decoration:none;">
					<button class="btn-order">
						<svg class="icon-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
							stroke-linecap="round" stroke-linejoin="round">
							<circle cx="9" cy="21" r="1"></circle>
							<circle cx="20" cy="21" r="1"></circle>
							<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
						</svg>
						ЗАМОВИТИ ЗАРАЗ
					</button>
				</a>

				<div class="info-badges">
					<div class="badge-item">
						<div class="badge-icon-wrap">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<rect x="1" y="3" width="15" height="13"></rect>
								<polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
								<circle cx="5.5" cy="18.5" r="2.5"></circle>
								<circle cx="18.5" cy="18.5" r="2.5"></circle>
							</svg>
						</div>
						<div class="badge-text">
							<span class="badge-title">Доставка</span>
							<span class="badge-value">1-2 дні</span>
						</div>
					</div>

					<div class="badge-item">
						<div class="badge-icon-wrap">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect>
								<line x1="2" y1="10" x2="22" y2="10"></line>
							</svg>
						</div>
						<div class="badge-text">
							<span class="badge-title">Оплата</span>
							<span class="badge-value">при отриманні</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="prices">
			<span><b>1 шт.</b> - <?= $price_new; ?> грн</span>
			<span><b>2 шт.</b> - <?= round($price_new2 * 2); ?> грн (знижка <b>5%</b>)</span>
			<span><b>3 шт.</b> - <?= round($price_new3 * 3); ?> грн (знижка <b>10%</b>)</span>
			<span><b>4 шт.</b> - <?= round($price_new4 * 4); ?> грн (знижка <b>15%</b>)</span>
		</div>

		<br>

		<!-- СЕКЦІЯ КОНТЕНТУ / ОПИСУ -->
		<div class="section promo-block">
			<?php if(!empty($blocks)): ?>
				<?php foreach($blocks as $block): ?>
					<div class="dynamic-json-block my-1">
						<?= $block['content']; ?>
					</div>
				<?php endforeach; ?>
			<?php else: ?>
				<div>
					<p>Дефолтний опис товару, якщо JSON порожній або відсутній...</p>
				</div>
			<?php endif; ?>
		</div>

		<!-- ВІДГУКИ -->
		<h2 class="result-title">
			ВІДГУКИ ТИХ,
			<span class="result-days">ХТО ВЖЕ ПРИДБАВ</span>
		</h2>

		<?php if(!empty($reviews)): ?>
			<?php foreach($reviews as $review): ?>
				<div class="promo-block">
					<div class="review">
						<div class="review-header d-flex align-items-center justify-content-between">
							<div class="d-flex align-items-center gap-2">
								<?php if(!empty($review['img'])): ?>
									<img src="<?= $review['img']; ?>" alt="avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
								<?php endif; ?>
								<div class="review-name"><?= htmlspecialchars($review['name']); ?></div>
							</div>
							<div class="review-rating">★★★★★</div>
						</div>
						<div class="review-body mt-2">
							<p><?= htmlspecialchars($review['text']); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		<?php else: ?>
			<div class="promo-block">
				<div class="review">
					<div class="review-header">
						<div class="review-name">Олена, 34 роки</div>
						<div class="review-rating">★★★★★</div>
					</div>
					<div class="review-body">
						<p>Чудовий товар! Все сподобалося, якість супер.</p>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<br>
		<h3>Залишіть <b>заявку</b></h3>

		<div class="posttile">
			Наші менеджери зв'яжуться з вами для консультації та допоможуть зробити замовлення
		</div>

		<form id="order_form" class="m1-form" action="order.php" method="post">
			<select name="comment" class="field" required="">
				<option value="" selected="" disabled="">Оберіть кількість</option>
				<option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?> грн</option>
				<option value="2 шт" data-productid="<?= $product_id; ?>" data-count="2" data-prise="<?= $price_new2; ?>">2 шт - <?= round($price_new2 * 2); ?> грн (-5% знижки)</option>
				<option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">3 шт - <?= round($price_new3 * 3); ?> грн (-10% знижки)</option>
				<option value="4 шт" data-productid="<?= $product_id; ?>" data-count="4" data-prise="<?= $price_new4; ?>">4 шт - <?= round($price_new4 * 4); ?> грн (-15% знижки)</option>
			</select>

			<input class="field" name="name" type="text" placeholder="Введіть ваше ім'я" required="">
			<input class="field" name="phone" type="tel" placeholder="Введіть ваш телефон" required="required" inputmode="text">
			<input type="hidden" name="product" id="hiddenProduct" value="<?= htmlspecialchars($product_name); ?>" />
			<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" />
			<input type="hidden" name="product_price" id="product_price" value="<?= $price_new; ?>" />
			<input type="hidden" name="fbp" id="fbp" value="<?= $fbp; ?>" />
			<input type="hidden" name="count" value="1"/>
			<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
			<input type="hidden" name="type" value="offer">

			<button class="button-m">Замовити зараз</button>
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

		<div class="guard_all">
			<div class="guard" style="width: 130px;">
				Захист покупця
			</div>
			<div class="products_count prod1">
				<b>7 шт.</b> залишилося за акцією
			</div>
		</div>

		<div class="footer">
			<div class="footer-content">
				<div class="footer-text">
					<p>© <?= date('Y'); ?>. Всі права захищені</p>
					<p>
						Доставка по всій Україні
						<br>
						<a href="privacy.html" target="_blank" class="privacy-link">Політика конфіденційності</a>
						<a href="offer.html" target="_blank" class="offer-link">Умови оферти</a>
						<a href="oplata.html" target="_blank" class="contact-link">Оплата та доставка</a>
					</p>
				</div>
			</div>
		</div>

	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
	</script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>    
	<script src="js/script.js"></script>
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