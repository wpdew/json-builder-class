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
$price_old = '399'; // Дефолтні значення, якщо файл порожній або відсутній
$price_new = '299';
$product_name = 'БАКТЕРІЇ ДЛЯ ПІДСТИЛКИ';
$title = 'Подбайте про своїх тварин';
$subtitle = '';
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

// Динамічна математика знижок
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new2 = round($price_new - ($price_new * 0.05)); // -5%
$price_new3 = round($price_new - ($price_new * 0.10)); // -10%
$price_new4 = round($price_new - ($price_new * 0.15)); // -15%

$product_id = '5';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;

date_default_timezone_set('Europe/Kiev');
$dateac = '';
$stop_date_m = new DateTime();
$stop_date_m->modify('-2 day');
$dateac .= 'з '. $stop_date_m->format('d.m.Y');
$dateac .= ' по ';           
$stop_date = new DateTime();
$stop_date->modify('+5 day');
$dateac .= $stop_date->format('d.m.Y');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=480">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	
	<title><?= htmlspecialchars($product_name); ?> <?= !empty($title) ? '– ' . htmlspecialchars($title) : ''; ?></title>
	<meta name="robots" content="noindex, nofollow">
	<style>
		img:is([sizes="auto"i], [sizes^="auto,"i]) {
			contain-intrinsic-size: 3000px 1500px
		}
	</style>
	<link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
	<link rel="dns-prefetch" href="//cdn.jsdelivr.net">
	<link rel="dns-prefetch" href="//fonts.googleapis.com">
	
	<link rel="stylesheet" id="wp-block-library-css" href="css/style.min.css" type="text/css" media="all">
	<style id="classic-theme-styles-inline-css" type="text/css">
		.wp-block-button__link {
			color: #fff;
			background-color: #32373c;
			border-radius: 9999px;
			box-shadow: none;
			text-decoration: none;
			padding: calc(.667em + 2px) calc(1.333em + 2px);
			font-size: 1.125em
		}

		.wp-block-file__button {
			background: #32373c;
			color: #fff;
			text-decoration: none
		}
	</style>
	<style id="global-styles-inline-css" type="text/css">
		:root {
			--wp--preset--aspect-ratio--square: 1;
			--wp--preset--aspect-ratio--4-3: 4/3;
			--wp--preset--aspect-ratio--3-4: 3/4;
			--wp--preset--aspect-ratio--3-2: 3/2;
			--wp--preset--aspect-ratio--2-3: 2/3;
			--wp--preset--aspect-ratio--16-9: 16/9;
			--wp--preset--aspect-ratio--9-16: 9/16;
			--wp--preset--color--black: #000000;
			--wp--preset--color--cyan-bluish-gray: #abb8c3;
			--wp--preset--color--white: #ffffff;
			--wp--preset--color--pale-pink: #f78da7;
			--wp--preset--color--vivid-red: #cf2e2e;
			--wp--preset--color--luminous-vivid-orange: #ff6900;
			--wp--preset--color--luminous-vivid-amber: #fcb900;
			--wp--preset--color--light-green-cyan: #7bdcb5;
			--wp--preset--color--vivid-green-cyan: #00d084;
			--wp--preset--color--pale-cyan-blue: #8ed1fc;
			--wp--preset--color--vivid-cyan-blue: #0693e3;
			--wp--preset--color--vivid-purple: #9b51e0;
			--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
			--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
			--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
			--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
			--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
			--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
			--wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
			--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
			--wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
			--wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
			--wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
			--wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
			--wp--preset--font-size--small: 13px;
			--wp--preset--font-size--medium: 20px;
			--wp--preset--font-size--large: 36px;
			--wp--preset--font-size--x-large: 42px;
			--wp--preset--spacing--20: 0.44rem;
			--wp--preset--spacing--30: 0.67rem;
			--wp--preset--spacing--40: 1rem;
			--wp--preset--spacing--50: 1.5rem;
			--wp--preset--spacing--60: 2.25rem;
			--wp--preset--spacing--70: 3.38rem;
			--wp--preset--spacing--80: 5.06rem;
			--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
			--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
			--wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
		}

		:where(.is-layout-flex) { gap: 0.5em; }
		:where(.is-layout-grid) { gap: 0.5em; }
		body .is-layout-flex { display: flex; }
		.is-layout-flex { flex-wrap: wrap; align-items: center; }
		.is-layout-flex> :is(*, div) { margin: 0; }
		body .is-layout-grid { display: grid; }
		.is-layout-grid> :is(*, div) { margin: 0; }
		:where(.wp-block-columns.is-layout-flex) { gap: 2em; }
		:where(.wp-block-columns.is-layout-grid) { gap: 2em; }
		:where(.wp-block-post-template.is-layout-flex) { gap: 1.25em; }
		:where(.wp-block-post-template.is-layout-grid) { gap: 1.25em; }

		.has-black-color { color: var(--wp--preset--color--black) !important; }
		.has-cyan-bluish-gray-color { color: var(--wp--preset--color--cyan-bluish-gray) !important; }
		.has-white-color { color: var(--wp--preset--color--white) !important; }
		.has-pale-pink-color { color: var(--wp--preset--color--pale-pink) !important; }
		.has-vivid-red-color { color: var(--wp--preset--color--vivid-red) !important; }
		.has-luminous-vivid-orange-color { color: var(--wp--preset--color--luminous-vivid-orange) !important; }
		.has-luminous-vivid-amber-color { color: var(--wp--preset--color--luminous-vivid-amber) !important; }
		.has-light-green-cyan-color { color: var(--wp--preset--color--light-green-cyan) !important; }
		.has-vivid-green-cyan-color { color: var(--wp--preset--color--vivid-green-cyan) !important; }
		.has-pale-cyan-blue-color { color: var(--wp--preset--color--pale-cyan-blue) !important; }
		.has-vivid-cyan-blue-color { color: var(--wp--preset--color--vivid-cyan-blue) !important; }
		.has-vivid-purple-color { color: var(--wp--preset--color--vivid-purple) !important; }
		.has-black-background-color { background-color: var(--wp--preset--color--black) !important; }
		.has-cyan-bluish-gray-background-color { background-color: var(--wp--preset--color--cyan-bluish-gray) !important; }
		.has-white-background-color { background-color: var(--wp--preset--color--white) !important; }
		.has-pale-pink-background-color { background-color: var(--wp--preset--color--pale-pink) !important; }
		.has-vivid-red-background-color { background-color: var(--wp--preset--color--vivid-red) !important; }
		.has-luminous-vivid-orange-background-color { background-color: var(--wp--preset--color--luminous-vivid-orange) !important; }
		.has-luminous-vivid-amber-background-color { background-color: var(--wp--preset--color--luminous-vivid-amber) !important; }
		.has-light-green-cyan-background-color { background-color: var(--wp--preset--color--light-green-cyan) !important; }
		.has-vivid-green-cyan-background-color { background-color: var(--wp--preset--color--vivid-green-cyan) !important; }
		.has-pale-cyan-blue-background-color { background-color: var(--wp--preset--color--pale-cyan-blue) !important; }
		.has-vivid-cyan-blue-background-color { background-color: var(--wp--preset--color--vivid-cyan-blue) !important; }
		.has-vivid-purple-background-color { background-color: var(--wp--preset--color--vivid-purple) !important; }
		.has-black-border-color { border-color: var(--wp--preset--color--black) !important; }
		.has-cyan-bluish-gray-border-color { border-color: var(--wp--preset--color--cyan-bluish-gray) !important; }
		.has-white-border-color { border-color: var(--wp--preset--color--white) !important; }
		.has-pale-pink-border-color { border-color: var(--wp--preset--color--pale-pink) !important; }
		.has-vivid-red-border-color { border-color: var(--wp--preset--color--vivid-red) !important; }
		.has-luminous-vivid-orange-border-color { border-color: var(--wp--preset--color--luminous-vivid-orange) !important; }
		.has-luminous-vivid-amber-border-color { border-color: var(--wp--preset--color--luminous-vivid-amber) !important; }
		.has-light-green-cyan-border-color { border-color: var(--wp--preset--color--light-green-cyan) !important; }
		.has-vivid-green-cyan-border-color { border-color: var(--wp--preset--color--vivid-green-cyan) !important; }
		.has-pale-cyan-blue-border-color { border-color: var(--wp--preset--color--pale-cyan-blue) !important; }
		.has-vivid-cyan-blue-border-color { border-color: var(--wp--preset--color--vivid-cyan-blue) !important; }
		.has-vivid-purple-border-color { border-color: var(--wp--preset--color--vivid-purple) !important; }
		.has-vivid-cyan-blue-to-vivid-purple-gradient-background { background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important; }
		.has-light-green-cyan-to-vivid-green-cyan-gradient-background { background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important; }
		.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background { background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important; }
		.has-luminous-vivid-orange-to-vivid-red-gradient-background { background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important; }
		.has-very-light-gray-to-cyan-bluish-gray-gradient-background { background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important; }
		.has-cool-to-warm-spectrum-gradient-background { background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important; }
		.has-blush-light-purple-gradient-background { background: var(--wp--preset--gradient--blush-light-purple) !important; }
		.has-blush-bordeaux-gradient-background { background: var(--wp--preset--gradient--blush-bordeaux) !important; }
		.has-luminous-dusk-gradient-background { background: var(--wp--preset--gradient--luminous-dusk) !important; }
		.has-pale-ocean-gradient-background { background: var(--wp--preset--gradient--pale-ocean) !important; }
		.has-electric-grass-gradient-background { background: var(--wp--preset--gradient--electric-grass) !important; }
		.has-midnight-gradient-background { background: var(--wp--preset--gradient--midnight) !important; }
		.has-small-font-size { font-size: var(--wp--preset--font-size--small) !important; }
		.has-medium-font-size { font-size: var(--wp--preset--font-size--medium) !important; }
		.has-large-font-size { font-size: var(--wp--preset--font-size--large) !important; }
		.has-x-large-font-size { font-size: var(--wp--preset--font-size--x-large) !important; }
		:where(.wp-block-post-template.is-layout-flex) { gap: 1.25em; }
		:where(.wp-block-post-template.is-layout-grid) { gap: 1.25em; }
		:where(.wp-block-columns.is-layout-flex) { gap: 2em; }
		:where(.wp-block-columns.is-layout-grid) { gap: 2em; }
		:root :where(.wp-block-pullquote) { font-size: 1.5em; line-height: 1.6; }
	</style>
	<link rel="stylesheet" id="acft-gf-css" href="https://fonts.googleapis.com/css?family=Montserrat&ver=d100f59d5df9aafab2c0c1b95f082568" type="text/css" media="all">
	<link rel="stylesheet" id="contact-form-7-css" href="css/styles.css" type="text/css" media="all">
	<link rel="stylesheet" id="tovar-style-css" href="css/style.css" type="text/css" media="all">
	<link rel="stylesheet" id="fancybox-css-css" href="css/jquery.fancybox.min.css" type="text/css" media="all">
	<link rel="stylesheet" id="slick-min-css-css" href="css/slick.min.css" type="text/css" media="all">
	<link rel="stylesheet" id="slick-theme-css-css" href="css/slick-theme.min.css" type="text/css" media="all">
	<link rel="stylesheet" id="product-catalog-css-css" href="css/product-catalog.css" type="text/css" media="screen">
	<link rel="stylesheet" id="swiper-slider-css" href="css/swiper-bundle.min.css" type="text/css" media="screen">
	<link rel="stylesheet" id="landing-design-css" href="css/land-6.css" type="text/css" media="screen">
	<link rel="stylesheet" id="custom-features-style-css" href="css/custom-features.css" type="text/css" media="all">
	<script type="text/javascript" src="js/countdown.js" id="countdown-js"></script>
	<script type="text/javascript" src="js/jquery.min.js" id="jquery-main-js"></script>
	
	<link rel="icon" href="images/cropped-leonardo_phoenix_10_detailed_ecommerce_logo_featuring_a_stylis_3-3-32x32.jpg" sizes="32x32">
	<link rel="icon" href="images/cropped-leonardo_phoenix_10_detailed_ecommerce_logo_featuring_a_stylis_3-3-192x192.jpg" sizes="192x192">
	<link rel="apple-touch-icon" href="images/cropped-leonardo_phoenix_10_detailed_ecommerce_logo_featuring_a_stylis_3-3-180x180.jpg">
	<meta name="msapplication-TileImage" content="images/cropped-leonardo_phoenix_10_detailed_ecommerce_logo_featuring_a_stylis_3-3-270x270.jpg">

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
	<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<? echo $fbp; ?>&ev=PageView&noscript=1"/></noscript>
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

<body class="wp-singular post-template-default single single-post postid-5419 single-format-standard wp-theme-tovar-theme">
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
		body { font-family: Montserrat !important; }
	</style>

	<div id="page" class="site">
		<div class="container-body">
			<style>
				:root {
					--tov-main-color: rgb(120, 60, 20) !important;
					--tov-secondary_color: rgb(210, 120, 50) !important;
				}
			</style>

			<div class="content-wrap">
				<!-- БЛОК 1: ВЕРХНЯ КАРТКА -->
				<div class="top-card-wrap">
					<div class="title_block">
						<div class="reyt">
							<div class="stars" style="width: 30%; flex-direction: column">
								<div class="reyt-block">
									<b style="font-size: 16px">4.8/5</b>
									<picture>
										<source srcset="images/stars-rating.png.webp" type="image/webp">
										<img src="images/stars-rating.png" alt="stars-rating" class="webpexpress-processed">
									</picture>
								</div>
								<div class="reyt-desc" style="font-size: 12px">Рейтинг магазину</div>
							</div>
							<div style="font-weight: 700; line-height: 1.4">
								<p>
									<span> Куплено сьогодні: </span>
									<span style="border: 1px solid #fff; padding: 0 10px; border-radius: 5px; background: #fff; color: #06064b;">
										19 шт.
									</span>
								</p>
								<span style="font-weight: 400; font-size: 12px">Останнє замовлення: 10 хв тому</span>
							</div>
						</div>
					</div>

					<div class="item-card ">
						<div class="header">
							<h1 class="product-title"><?= htmlspecialchars($title); ?></h1>
						</div>

						<div class="featured-media" style="z-index:0">
							<div class="discount"><?= $discount; ?>% знижка</div>
							<?php if(!empty($json_data['priceData']['img'])): ?>
								<img width="800" height="1067" src="<?= $json_data['priceData']['img']; ?>" class="attachment-full size-full" alt="<?= htmlspecialchars($product_name); ?>">
							<?php else: ?>
								<img width="800" height="1067" src="images/main.webp" class="attachment-full size-full" alt="<?= htmlspecialchars($product_name); ?>">
							<?php endif; ?>
						</div>

						<div class="pricing-block">
							<div class="old-price">
								<span>Звичайна ціна</span>
								<div>
									<strong><?= $price_old; ?></strong>
									<small>грн</small>
								</div>
							</div>

							<div class="new-price">
								<span>Акційна ціна</span>
								<div>
									<strong><?= $price_new; ?></strong>
									<small>грн</small>
								</div>
							</div>
						</div>
					</div>

					<div class="order-button margin20">
						<a href="#order_form" class="big-button frame-default">ЗРОБИТИ ЗАМОВЛЕННЯ</a>
					</div>

					<div class="warehouse-stock">Залишилося: <span>13</span> шт по акції!<br>
						<small style="color:#303030;">(Оновлено 30 хв назад)</small>
					</div>

					<div class="countdown" id="countdown">
						<div class="countdown-text-d6">
							<p>Знижка доступна <span>З <span class="start-date"></span> ПО <span class="end-date"></span></span></p>
							<p>*- Цiну знижено через випуск нової моделi. </p>
						</div>
					</div>

					<div class="number-discount ">
						<h3 class="block-title">ЗАОЩАДЖУЙ ПРЯМО ЗАРАЗ!</h3>
						<ol role="list" class="discount-list">
							<li>2 шт = <strong><?= round($price_new2 * 2); ?></strong> грн ( знижка 5% )</li>
							<li>3 шт = <strong><?= round($price_new3 * 3); ?></strong> грн ( знижка 10% )</li>
							<li>4 шт = <strong><?= round($price_new4 * 4); ?></strong> грн ( знижка 15% )</li>
						</ol>
					</div>
				</div>

				<!-- БЛОК 2: ДИНАМІЧНИЙ КОНТЕНТ (BLOCKS) -->
				<div class="product-description">
					<?php if(!empty($blocks)): ?>
						<?php foreach($blocks as $block): ?>
							<div class="presentation-wrap">
								<div class="presentation frame-default">
									<?= $block['content']; ?>
								</div>
							</div>
						<?php endforeach; ?>
					<?php else: ?>
						<div class="presentation-wrap">
							<div class="presentation frame-default">
								<h2 style="text-align: center;"><span style="color: #ff6600;"><strong>Підстилка, що перетворюється на цінне добриво</strong></span></h2>
								<p><img fetchpriority="high" decoding="async" class="aligncenter wp-image-5424 size-full" src="images/1.webp" alt="" width="800" height="1067"></p>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<!-- БЛОК 3: ВІДГУКИ (REVIEWS) -->
				<div class="reviews">
					<h3 class="title">ВІДГУКИ ПОКУПЦІВ</h3>
					<div class="swiper swiper-reviews">
						<div class="swiper-wrapper">
							<?php if(!empty($reviews)): ?>
								<?php foreach($reviews as $review): ?>
									<div class="swiper-slide">
										<div class="rev_item">
											<div class="rev-text">
												<?php if(!empty($review['img'])): ?>
													<p style="text-align: center;">
														<img src="<?= $review['img']; ?>" alt="ava" class="rev_avatar_img">
													</p>
												<?php endif; ?>
												<p><?= htmlspecialchars($review['text']); ?></p>
												<div class="rev-name">
													<div class="rev-author">
														<b><?= htmlspecialchars($review['name']); ?></b>
													</div>
												</div>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								
							<?php endif; ?>
						</div>
						<div class="swiper-button-next"></div>
						<div class="swiper-button-prev"></div>
						<div class="swiper-pagination"></div>
					</div>
				</div>

				<!-- БЛОК 4: КРОКИ ЗАМОВЛЕННЯ -->
				<section class="order-step" style="padding:0;">
					<h2 class="title">Як замовити<strong><br><?= htmlspecialchars($title); ?></strong>?</h2>

					<div class="step-item">
						<div class="item-top">
							<div class="top-img"><img src="images/man-technologist-apple.webp" alt=""></div>
							<div class="top-text"><b> ЗАЛИШІТЬ ЗАЯВКУ</b></div>
						</div>
						<div class="item-botton">
							Залишіть заявку на сайті за допомогою кнопки <span class="order-color"> «ЗАМОВИТИ ЗАРАЗ»</span>
						</div>
					</div>
					<div class="step-item">
						<div class="item-top">
							<div class="top-img">
								<picture>
									<source srcset="images/phone.png.webp" type="image/webp">
									<img src="images/phone.png" alt="" class="webpexpress-processed">
								</picture>
							</div>
							<div class="top-text"><b> ДОЧЕКАЙТЕСЬ ДЗВІНКА</b></div>
						</div>
						<div class="item-botton">
							МИ ЯКОМОГА ШВИДШЕ ВАМ ЗАТЕЛЕФОНУЄМО, щоб УТОЧНИТИ ВСІ ДЕТАЛІ, відповісти НА запитання ТА <span class="order-color"> підтвердити ВАШЕ замовлення</span>
						</div>
					</div>
					<div class="step-item">
						<div class="item-top">
							<div class="top-img"><img src="images/package-apple.webp" alt=""></div>
							<div class="top-text"><b> отримайте посилку</b></div>
						</div>
						<div class="item-botton">
							Ми відправляємо товар Новою Поштою без жодних передоплат. Тож через 1-2 дні посилка до вас приїде. <span class="order-color"> ви зможете її оглянути та оплатити при отриманні </span>
						</div>
					</div>
				</section>

				<!-- БЛОК 5: НИЖНЯ КАРТКА ТА ФОРМА -->
				<div class="top-card-wrap">
					<div class="countdown">
						<h4>До кінця акції залишилось:</h4>
						<div class="value">
							<span class="js-countdown" data-timer="20700" data-labels="день, годин, хвилин, секунд"></span>
						</div>
						<div class="countdown-text">
							<p>*- Акція триває <?= $dateac; ?></p>
							<p>*- Цiну знижено через випуск нової моделi. Додаткову iнформацiю Вам надасть наш менеджер. Ваша розмова може бути записана з метою покращення якостi обслуговування.</p>
						</div>
					</div>

					<div class="item-card ">
						<div class="header">
							<h1 class="product-title"><?= htmlspecialchars($title); ?></h1>
						</div>

						<div class="featured-media" style="z-index:0">
							<div class="discount"><?= $discount; ?>% знижка</div>
							<?php if(!empty($json_data['priceData']['img'])): ?>
								<img width="800" height="1067" src="<?= $json_data['priceData']['img']; ?>" class="attachment-full size-full" alt="<?= htmlspecialchars($product_name); ?>">
							<?php else: ?>
								<img width="800" height="1067" src="images/main.webp" class="attachment-full size-full" alt="<?= htmlspecialchars($product_name); ?>">
							<?php endif; ?>
						</div>

						<div class="pricing-block">
							<div class="old-price">
								<span>Звичайна ціна</span>
								<div>
									<strong><?= $price_old; ?></strong>
									<small>грн</small>
								</div>
							</div>

							<div class="new-price">
								<span>Акційна ціна</span>
								<div>
									<strong><?= $price_new; ?></strong>
									<small>грн</small>
								</div>
							</div>
						</div>
					</div>

					<div class="contact-form" id="order_form" data-redirect="#">
						<div class="oreder-form">
							<div class="wpcf7 no-js" id="wpcf7-f3943-o2" lang="uk" dir="ltr" data-wpcf7-id="3943">
								<form action="order.php" method="post" class="wpcf7-form init" aria-label="Контактна форма" data-status="init">
									<fieldset class="hidden-fields-container">
										<input type="hidden" name="product" id="hiddenProduct" value="<?= htmlspecialchars($product_name); ?>" />
										<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" />
										<input type="hidden" name="product_price" id="product_price" value="<?= $price_new; ?>" />
										<input type="hidden" name="fbp" id="fbp" value="<?= $fbp; ?>" />
										<input type="hidden" name="count" value="1"/>
										<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
										<input type="hidden" name="type" value="offer">
									</fieldset>
										
									<span class="wpcf7-form-control-wrap modal_quantity">
										<select name="comment" class="input wpcf7-form-control wpcf7-select modal_quantity" required="">
											<option value="" selected="" disabled="">Оберіть кількість(шт.)</option>
											<option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?>грн</option>
											<option value="2 шт" data-productid="<?= $product_id; ?>" data-count="2" data-prise="<?= $price_new2; ?>">2 шт - <?= round($price_new2 * 2); ?>грн (-5% знижки)</option>
											<option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">3 шт - <?= round($price_new3 * 3); ?>грн (-10% знижки)</option>
											<option value="4 шт" data-productid="<?= $product_id; ?>" data-count="4" data-prise="<?= $price_new4; ?>">4 шт - <?= round($price_new4 * 4); ?>грн (-15% знижки)</option>
										</select>
									</span>

									<span class="wpcf7-form-control-wrap" data-name="name">
										<input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required field" aria-required="true" placeholder="Ввeдіть Ваше ім'я" value="" type="text" name="name" required="">
									</span>

									<span class="wpcf7-form-control-wrap" data-name="phone">
										<input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel field" aria-required="true" placeholder="Ввeдіть Вaш тeлeфoн" value="" type="tel" name="phone" required="">
									</span>

									<button class="button">Придбати зараз</button>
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
				</div>
			</div>

			<footer class="footer">
				<div class="menu-footer-menu-container">
					<ul id="menu-footer-menu" class="footer-menu">
						<li class="menu-item"><a href="oplata-ta-dostavka.php">ОПЛАТА ТА ДОСТАВКА</a></li>
						<li class="menu-item"><a rel="privacy-policy" href="politika-konfidencijnosti.php">ПОЛІТИКА КОНФІДЕНЦІЙНОСТІ</a></li>
						<li class="menu-item"><a href="publichna-oferta.php">ПУБЛІЧНА ОФЕРТА</a></li>
						<li class="menu-item"><a href="fajli-cookie.php">ФАЙЛИ COOKIE</a></li>
					</ul>
				</div>
			</footer>

			<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>    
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

			<script type="text/javascript" src="js/countdown-design4.js" id="countdown-design4-js"></script>
			<script type="text/javascript" src="js/jquery-migrate.min.js" id="jquery-migrate-js"></script>
			<script type="text/javascript" src="js/jquery.fancybox.min.js" id="fancybox-js-js"></script>
			<script type="text/javascript" src="js/bootstrap.bundle.min.js" id="bootstrap-js-js"></script>
			<script type="text/javascript" src="js/slick.min.js" id="slick-js-js"></script>
			<!--<script type="text/javascript" src="js/product-catalog.js" id="product-catalog-js-js"></script>-->
			<script type="text/javascript" src="js/swiper-bundle.min.js" id="swiper-slider-js"></script>
			<script type="text/javascript">
				const swiper = new Swiper('.swiper-reviews', {
					direction: 'horizontal',
					loop: true,
					pagination: { el: '.swiper-pagination' },
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev',
					},
				});
			</script>
			<script src="js/maskedinput.js"></script>
		</div>
	</div>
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