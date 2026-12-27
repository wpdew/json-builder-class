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
$price_old = '1082';
$price_new = '649';
$product_name = 'СКЛАДНА ТРОСТИНА';
$title = 'БАГАТОФУНКЦІОНАЛЬНА СКЛАДНА ТРОСТИНА 4 В 1';
$subtitle = 'Надійна опора та впевненість у кожному кроці вдень і вночі!';
$main_image = 'images/2.jpg';

$blocks = [];
$reviews = [];

if (file_exists('data.json')) {
    $json_data = json_decode(file_get_contents('data.json'), true);
    if ($json_data) {
        if (isset($json_data['priceData'])) {
            $p = $json_data['priceData'];
            //if (!empty($p['oldPrice'])) $price_old = $p['oldPrice'];
            //if (!empty($p['newPrice'])) $price_new = $p['newPrice'];
            if (!empty($p['productname'])) $product_name = $p['productname'];
            if (!empty($p['title'])) $title = $p['title'];
            if (!empty($p['subtitle'])) $subtitle = $p['subtitle'];
            if (!empty($p['img'])) $main_image = $p['img'];
        }
        if (isset($json_data['blocks'])) $blocks = $json_data['blocks'];
        if (isset($json_data['reviews'])) $reviews = $json_data['reviews'];
    }
}

// Математика знижок та цін
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new2 = round($price_new - ($price_new * 0.05)); // -5%
$price_new3 = round($price_new - ($price_new * 0.1));  // -10%
$price_new4 = round($price_new - ($price_new * 0.15)); // -15%

$product_id = '5';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<title><?= htmlspecialchars($title); ?></title>
	<meta name="description" content="<?= htmlspecialchars($subtitle); ?>">
	<meta name="keywords" content="<?= htmlspecialchars($title); ?>">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800;900&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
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
	
	<div class="fixed-background"></div>

	<div class="fomo-toast" id="fomoToast">
		<div class="fomo-icon">🛒</div>
		<div class="fomo-info">
			<div class="fomo-title" id="fomoTitle"></div>
			<div class="fomo-desc" id="fomoDesc"></div>
		</div>
		<div class="fomo-time" id="fomoTime"></div>
	</div>

	<div class="mobile-wrapper">

		<div class="hero-card">
			<div class="hero-text-area">
				<h1 class="d7-title"><?= htmlspecialchars($title); ?></h1>
				<span class="ht-sub"><?= htmlspecialchars($subtitle); ?></span>
			</div>

			<div class="hero-media-frame" data-gpt-lock="1" data-no-gpt="1">
				<img id="heroMainImage" class="offer_image" src="<?= htmlspecialchars($main_image); ?>" alt="<?= htmlspecialchars($product_name); ?>">
			</div>

			<div class="hero-content-pad">
				<div class="price-layout">
					<div class="p-left"><span class="p-main"><?= $price_new; ?>₴</span></div>
					<div class="p-right">
						<span class="p-label-promo">АКЦІЙНА ЦІНА</span>
						<div class="p-old-row">
							<span class="p-old"><?= $price_old; ?>₴</span>
							<span class="p-badge">-<?= $discount; ?>%</span>
						</div>
					</div>
				</div>

				<div class="demand-struct">
					<div class="ds-row">
						<span class="ds-icon fire-anim">🔥</span>
						<div class="ds-text-col">
							<div class="ds-title">НЕ ПРОПУСТІТЬ СПЕЦІАЛЬНУ ПРОПОЗИЦІЮ</div>
							<div class="ds-desc">Кількість за акційною ціною обмежена! Встигніть замовити для себе чи близьких.</div>
						</div>
					</div>
					<div class="ds-track">
						<div class="ds-fill" style="width:75%"></div>
					</div>
				</div>

				<div class="timer-section">
					<div class="timer-label">Акція закінчиться через:</div>
					<div class="timer-container">
						<div class="timer-block">
							<div class="timer-count hours"></div>
							<div class="timer-text">Годин</div>
						</div>
						<div class="timer-block">
							<div class="timer-count minutes"></div>
							<div class="timer-text">Хвилин</div>
						</div>
						<div class="timer-block">
							<div class="timer-count seconds"></div>
							<div class="timer-text">Секунд</div>
						</div>
					</div>
				</div>

				<a href="#order2" class="btn-liquid-text"><span class="blt-text">ЗАМОВИТИ ЗІ ЗНИЖКОЮ</span></a>
			</div>
		</div>

		<div class="content-pad">
			<div class="savings-card">
				<div class="sc-header">
					<div class="sc-title-text">ВИБЕРІТЬ НАЙКРАЩУ ПРОПОЗИЦІЮ</div>
				</div>
				<div class="sc-row">
					<div class="ribbon-wrap">
						<div class="ribbon">АКЦІЯ</div>
					</div>
					<div class="sc-content">
						<span class="sc-qty">1 шт</span>
						<span class="sc-price"><?= $price_new; ?>₴</span>
						<span class="sc-tag">-<?= $discount; ?>%</span>
					</div>
				</div>
				<div class="sc-row">
					<div class="ribbon-wrap">
						<div class="ribbon">Мега</div>
					</div>
					<div class="sc-content">
						<span class="sc-qty">1+1=3 шт</span>
						<span class="sc-price"><?= round($price_new3 * 3); ?>₴</span>
						<span class="sc-tag">-<?= $price_new; ?>₴</span>
					</div>
				</div>
			</div>
		</div>

		<!-- ДИНАМІЧНІ БЛОКИ КОНТЕНТУ 3 JSON АБО ДЕФОЛТ -->
		<div class="hero-card-middle">
			<div class="section-separator"></div>
			<div class="hero-content-pad" style="padding-bottom:20px">
				<div class="desc-text">
					<?php if(!empty($blocks)): ?>
						<?php foreach($blocks as $block): ?>
							<div class="dynamic-json-block">
								<?= $block['content']; ?>
							</div>
						<?php endforeach; ?>
					<?php else: ?>
						<!-- Дефолтний контент тростини -->
						<h1 class="d7-title">ПЕРЕВАГИ БАГАТОФУНКЦІОНАЛЬНОЇ СКЛАДНОЇ ТРОСТИНИ 4 В 1</h1>
						
						<div class="aida-copy">
							Відчуваєте невпевненість під час ходьби, а постійний страх падіння заважає вільно пересуватися? 
							<strong>Подбайте про безпеку та комфорт!</strong> Наша тростина розроблена для того, щоб повернути стійкість.
						</div>

						<div class="aida-grid">
							<div class="aida-grid__item">
								<div class="aida-grid__title">СТІЙКА 4-ТОЧКОВА ОПОРА</div>
								<div class="aida-grid__text">Широка поворотна основа з чотирма точками контакту забезпечує максимальну стабільність.</div>
							</div>
							<div class="aida-grid__item">
								<div class="aida-grid__title">ВБУДОВАНА LED-ПІДСВІТКА</div>
								<div class="aida-grid__text">Яскравий ліхтарик у ручці освітлює шлях попереду.</div>
							</div>
							<div class="aida-grid__item">
								<div class="aida-grid__title">САМОСТІЙНО СТОЇТЬ І СКЛАДАЄТЬСЯ</div>
								<div class="aida-grid__text">Просто відпустіть, і вона залишиться стояти. Легко складається в сумку.</div>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<!-- ВІДГУКИ З JSON АБО ДЕФОЛТ -->
		<div class="reviews-section">
			<div class="reviews-title">ВІДГУКИ НАШИХ ПОКУПЦІВ</div>
			<div class="reviews">
				<?php if(!empty($reviews)): ?>
					<?php foreach($reviews as $review): ?>
						<div class="rev_item">
							<?php if(!empty($review['img'])): ?>
								<img src="<?= htmlspecialchars($review['img']); ?>" alt="ava" style="width:50px; height:50px; border-radius:50%; object-fit:cover; margin-bottom:8px;float: left;margin: 0px 16px 0px 0px;">
							<?php endif; ?>
							<div class="rev-name"><?= htmlspecialchars($review['name']); ?></div>
							<div class="rev-text"><?= htmlspecialchars($review['text']); ?></div>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					
				<?php endif; ?>
			</div>
		</div>

		<!-- ФОРМА ЗАМОВЛЕННЯ -->
		<div id="order-card">
			<div class="order-media-frame">
				<img id="orderMainImage" src="<?= htmlspecialchars($main_image); ?>" alt="<?= htmlspecialchars($product_name); ?>">
			</div>

			<div class="hero-text-area">
				<h1 class="d7-title">ОФОРМІТЬ ЗАМОВЛЕННЯ ЗАРАЗ!</h1>
				<span class="ht-sub">Отримайте товар за спеціальною акційною ціною.</span>
			</div>

			<div class="hero-content-pad" style="margin-top:20px; padding-bottom:25px">
				<div class="price-layout">
					<div class="p-left"><span class="p-main"><?= $price_new; ?>₴</span></div>
					<div class="p-right">
						<span class="p-label-promo">АКЦІЙНА ЦІНА</span>
						<div class="p-old-row">
							<span class="p-old"><?= $price_old; ?>₴</span>
							<span class="p-badge">-<?= $discount; ?>%</span>
						</div>
					</div>
				</div>

				<div class="timer-section">
					<div class="timer-label">До кінця акції:</div>
					<div class="timer-container">
						<div class="timer-block">
							<div class="timer-count hours"></div>
							<div class="timer-text">Годин</div>
						</div>
						<div class="timer-block">
							<div class="timer-count minutes"></div>
							<div class="timer-text">Хвилин</div>
						</div>
						<div class="timer-block">
							<div class="timer-count seconds"></div>
							<div class="timer-text">Секунд</div>
						</div>
					</div>
				</div>
			</div>

			<form id="order2" class="main-order-form main_form" action="order.php" method="post">
				<select name="comment" class="form-control form-select mb-3" required="">
					<option value="" selected="" disabled="">Оберіть кількість</option>
					<option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?> грн</option>
					<option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">1+1=3 шт - <?= round($price_new3 * 3); ?> грн</option>
				</select>
				<input type="text" name="name" placeholder="Введіть ваше ім'я" required="" autocapitalize="words" autocomplete="name">
				<input type="tel" name="phone" placeholder="+(380) XX-XXX-XX-XX" required="" autocomplete="tel" inputmode="tel">
				<button class="button-m" type="submit">ЗАМОВИТИ ЗІ ЗНИЖКОЮ</button>
				
				<input type="hidden" name="product" id="hiddenProduct" value="<?= htmlspecialchars($product_name); ?>" />
				<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" />
				<input type="hidden" name="product_price" id="product_price" value="<?= $price_new; ?>" />
				<input type="hidden" name="fbp" id="fbp" value="<?= $fbp; ?>" />
				<input type="hidden" name="count" value="1"/>
				<input type="hidden" name="payment" value="4"/>
				<input type="hidden" name="delivery" value="1"/>
				<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
				<input type="hidden" name="type" value="offer">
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

		<div id="sticky-bar" class="sticky-bar">
			<div class="sb-info">
				<div class="sb-price"><?= $price_new; ?>₴</div>
				<div class="sb-status">
					<div class="sb-dot"></div> в наявності
				</div>
			</div>
			<button class="sb-btn" onclick="document.getElementById('order2').scrollIntoView({behavior:'smooth'})">
				<span style="position:relative;z-index:2">ЗАМОВИТИ</span>
			</button>
		</div>

		<footer class="d7-legal-footer">
			<div class="d7-footer-info">
				<p>© 2018-2026. Всі права захищені.</p>
			</div>
			<div class="menu-footer-menus">
				<ul class="d7-legal-list">
					<li><a href="politics.html" target="_blank">Політика конфіденційності</a></li>
					<li><a href="oferta.html" target="_blank">Договір оферти</a></li>
					<li><a href="usersagitment.html" target="_blank">Угода користувача</a></li>
					<li><a href="conditions.html" target="_blank">Умови гарантії та повернення</a></li>
				</ul>
			</div>
		</footer>

	</div>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>    
	<script src="js/maskedinput.js"></script> 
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