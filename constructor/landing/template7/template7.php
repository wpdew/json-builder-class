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
<!DOCTYPE html>
<html lang="ru-RU">
<?php
session_start();
$price_old = '499';
$price_new = '280';
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new2 = round($price_new - ($price_new*0.05)); // -5%
$price_new3 = round($price_new - ($price_new*0.1)); // -10%
$price_new4 = round($price_new - ($price_new*0.15)); // -15%
//$price_new3 = round($price_new * 2) / 3; // 1+1=3
//$price_new6 = round($price_new * 4) / 6; // 2+2=6

//$formatted_price_new = number_format($price_new, 0, '.', '&nbsp;');
//$formatted_price_old = number_format($price_old, 0, '.', '&nbsp;');

$product_id = '5';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=480, user-scalable=no">

	<link rel="profile" href="https://gmpg.org/xfn/11">
	<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
	<style>
		img:is([sizes="auto"i], [sizes^="auto,"i]) {
			contain-intrinsic-size: 3000px 1500px
		}
	</style>

	<title>Експрес-спрей для миттєвого відновлення кришталевої ясності фар</title>



	<link rel="stylesheet" id="wp-block-library-css" href="css/style.min.css" type="text/css" media="all">
	<style id="classic-theme-styles-inline-css" type="text/css">
		/*! This file is auto-generated */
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

		:where(.is-layout-flex) {
			gap: 0.5em;
		}

		:where(.is-layout-grid) {
			gap: 0.5em;
		}

		body .is-layout-flex {
			display: flex;
		}

		.is-layout-flex {
			flex-wrap: wrap;
			align-items: center;
		}

		.is-layout-flex> :is(*, div) {
			margin: 0;
		}

		body .is-layout-grid {
			display: grid;
		}

		.is-layout-grid> :is(*, div) {
			margin: 0;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		.has-black-color {
			color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-color {
			color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-color {
			color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-color {
			color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-color {
			color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-color {
			color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-color {
			color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-color {
			color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-color {
			color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-color {
			color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-color {
			color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-color {
			color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-background-color {
			background-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-background-color {
			background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-background-color {
			background-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-background-color {
			background-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-background-color {
			background-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-background-color {
			background-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-background-color {
			background-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-background-color {
			background-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-background-color {
			background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-background-color {
			background-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-border-color {
			border-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-border-color {
			border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-border-color {
			border-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-border-color {
			border-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-border-color {
			border-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-border-color {
			border-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-border-color {
			border-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-border-color {
			border-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-border-color {
			border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-border-color {
			border-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-vivid-cyan-blue-to-vivid-purple-gradient-background {
			background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
		}

		.has-light-green-cyan-to-vivid-green-cyan-gradient-background {
			background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
		}

		.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-orange-to-vivid-red-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
		}

		.has-very-light-gray-to-cyan-bluish-gray-gradient-background {
			background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
		}

		.has-cool-to-warm-spectrum-gradient-background {
			background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
		}

		.has-blush-light-purple-gradient-background {
			background: var(--wp--preset--gradient--blush-light-purple) !important;
		}

		.has-blush-bordeaux-gradient-background {
			background: var(--wp--preset--gradient--blush-bordeaux) !important;
		}

		.has-luminous-dusk-gradient-background {
			background: var(--wp--preset--gradient--luminous-dusk) !important;
		}

		.has-pale-ocean-gradient-background {
			background: var(--wp--preset--gradient--pale-ocean) !important;
		}

		.has-electric-grass-gradient-background {
			background: var(--wp--preset--gradient--electric-grass) !important;
		}

		.has-midnight-gradient-background {
			background: var(--wp--preset--gradient--midnight) !important;
		}

		.has-small-font-size {
			font-size: var(--wp--preset--font-size--small) !important;
		}

		.has-medium-font-size {
			font-size: var(--wp--preset--font-size--medium) !important;
		}

		.has-large-font-size {
			font-size: var(--wp--preset--font-size--large) !important;
		}

		.has-x-large-font-size {
			font-size: var(--wp--preset--font-size--x-large) !important;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:root :where(.wp-block-pullquote) {
			font-size: 1.5em;
			line-height: 1.6;
		}
	</style>
	<link rel="stylesheet" id="contact-form-7-css" href="css/styles.css" type="text/css" media="all">
	<link rel="stylesheet" id="tovarka-style-css" href="css/style.css" type="text/css" media="all">
	<link rel="stylesheet" id="tovarka-style-access-css" href="css/app.min.css" type="text/css" media="all">
	<script type="text/javascript" src="js/jquery.min_1.js" id="jquery-core-js">
	</script>
	<script type="text/javascript" src="js/jquery-migrate.min.js" id="jquery-migrate-js"></script>


	<style>
		:root {
			--button_color: #ff0000 !important;
		}

		:root {
			--style1: linear-gradient(90deg, #9a01a8 0%, #300034 100%);
			--style2: linear-gradient(to right, #004FF9, #FFF94C);
			--style7: linear-gradient(87.4deg, rgb(120 71 71) 1.9%, rgb(196 101 39) 49.7%, rgb(83, 54, 54) 100.5%);
			--style3: radial-gradient(circle at 10% 20%, rgb(69, 86, 102) 0%, rgb(34, 34, 34) 90%);
			--style5: linear-gradient(90deg, rgb(203 111 255) 0%, rgb(163 0 255) 100%);
			--style6: radial-gradient(circle at 50% 50%, #405581 0, #10141f 50%, #000000 100%);
			--style4: radial-gradient(circle at 50% 50%, #6f59e1 0, #4243b8 25%, #072c8d 50%, #001764 75%, #00003f 100%);

			--style7: linear-gradient(90deg, #7dd347 0%, #277db3 100%);
			--style8: #00446f !important;
			--style9: linear-gradient(87.4deg, rgb(120 71 71) 1.9%, rgb(196 101 39) 49.7%, rgb(83, 54, 54) 100.5%);

			--button1: #1E8DF2;
			--button2: #00AAF8;
			--button3: #c32439;
			--button4: #ff0022;
			--button5: #00a0ca;
			--button6: #009933;
			--button7: #3b3b3b;

			--color-base1: #a5b5de;
			--secondary_color1: #e266ee;
			--color-base2: #4d007e;
			--secondary_color2: #7f00cf;
			--color-base3: #3156ff;
			--secondary_color3: #02a1f7;
			--color-base4: #6f4233 !important;
			--secondary_color4: #ff812e !important;

			--color-base6: #a5b5de;
			--secondary_color6: #939393;
			--background: var(--style3);

			--buttonbackground: var(--button3);
		}

		:root {}
	</style>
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

<body class="wp-singular post-template-default single single-post postid-897 single-format-standard wp-theme-tovarka">







	<div class="wrap">
		<style>
			.colortext {
				color: white;
				/* Красный цвет выделения */
			}
		</style>
		<div class="offer_section offer3 ">

			<div class="site_title">
				<h1 class="product-title">Експрес-спрей для миттєвого відновлення кришталевої ясності фар.</h1>

			</div>
			<div class="timer_block clearfix">
				<p>Ця пропозиція закінчиться через:</p>
				<div class="timer clearfix">
					<div class="timer_item">
						<div class="text">годин</div>
						<div class="count hours"></div>
					</div>
					<div class="timer_item">
						<div class="text">хвилин</div>
						<div class="count minutes"></div>
					</div>
					<div class="timer_item">
						<div class="text">секунд</div>
						<div class="count seconds"></div>
					</div>
				</div>
			</div>

			<div style="    height: 100%;

    background-size: 100% 100%;
    color: #3c4152;
    text-align: center;
    font-size: 16px;
    padding-top: 2px;
    font-weight: 900;">

				<div class="marquee-container">
					<div class="marquee-text">
						ВСТИГНИ ЗАМОВИТИ ДО ПІДВИЩЕННЯ ЦІН, ЗАМОВЛЯЙ ВЖЕ СЬОГОДНІ ЗІ ЗНИЖКОЮ <?= $discount; ?>%!
					</div>
				</div>

			</div>

			<section class="offer">
				<picture>
					<source
						srcset="images/10f8dda2-1624-4108-e345-b430e3452900_1.gif 500w, images/10f8dda2-1624-4108-e345-b430e3452900-300x300_1.gif 300w, images/10f8dda2-1624-4108-e345-b430e3452900-150x150_1.gif 150w"
						sizes="(max-width: 500px) 100vw, 500px" type="image/webp">
					<img width="500" height="500" src="images/10f8dda2-1624-4108-e345-b430e3452900.gif"
						class="attachment-full size-full webpexpress-processed" alt="" decoding="async"
						srcset="images/10f8dda2-1624-4108-e345-b430e3452900.gif 500w, images/10f8dda2-1624-4108-e345-b430e3452900-300x300.gif 300w, images/10f8dda2-1624-4108-e345-b430e3452900-150x150.gif 150w"
						sizes="(max-width: 500px) 100vw, 500px" loading="lazy">
				</picture>

				<div class="benefits_list clearfix">
					<div class="benefit_item">Доставка по Україні</div>
					<div class="benefit_item">Обмежена пропозиція</div>
					<div class="benefit_item">Оплата при отриманні </div>
				</div>

				<div class="price_block clearfix">
					<div class="price_item old">
						<div class="text">Звичайна ціна:</div>
						<div class="value"><?= $price_old; ?> грн</div>
					</div>
					<div class="price_item new">
						<div class="text"><span>Ви заощаджуєте -<?= $price_old - $price_new; ?> грн</span></div>
						<div class="value"><?= $price_new; ?> грн</div>
					</div>
				</div>

				<ul>
					<li>Відновлює прозорість фар за 30 секунд</li>
					<li>Повертає яскраве світло та безпеку на дорозі</li>
					<li>Простий у використанні — без інструментів і майстрів</li>
					<li>Не залишає подряпин чи розводів</li>
					<li>Підходить для всіх типів фар</li>
				</ul>

				<div class="btn-block">
					<a href="index.html#order_form" class="button">Придбати зі знижкою</a>
				</div>
				<div class="products_count" style="padding-bottom:15px">* Залишилось <b>13</b> шт по знижці</div>
			</section>
		</div>

		<div class="discount">
			<div class="number-discount">
				<h3 class="block-title">ЗАОЩАДЖУЙ ПРЯМО ЗАРАЗ!</h3>
				<ol role="list" class="discount-list">
					<li>
						1 шт =
						<strong><?= $price_new; ?></strong> грн
					</li>
					<li>
						1+1=3 шт =
						<strong><?= round($price_new3 *3); ?></strong> грн
					</li>
				</ol>
			</div>
		</div>


		<div class="product-description">
			<div class="presentation-wrap">
				<div class="presentation">

					<p style="text-align: center;"><img decoding="async" class="aligncenter size-full wp-image-899"
							src="images/ukpuppuiu.avif" alt=""></p>
					<p style="text-align: center;"><em><strong>Миттєво відновлює чіткість фар без клопоту</strong></em>
					</p>
					<p style="text-align: center;">На відміну від брудних шліфувальних наборів або дорогих гаражних
						послуг, спрей для відновлення фар діє за лічені секунди. Достатньо простого розпилення та
						протирання, щоб розчинити багаторічне окислення та пожовтіння, миттєво відновлюючи прозорість
						фар, як у нових.</p>
					<p style="text-align: center;"><img decoding="async" class="aligncenter size-full wp-image-900"
							src="images/fgergerg.avif" alt=""></p>
					<p style="text-align: center;">Забудьте про маскування автомобіля, зняття фар чи години роботи з
						наждачним папером різної зернистості. Цей спрей не вимагає жодних навичок чи інструментів. Якщо
						ви можете розпорошити засіб з пляшки та протерти ганчіркою, ви зможете повністю відновити свої
						фари.</p>
					<p><img fetchpriority="high" decoding="async" class="aligncenter size-full wp-image-901"
							src="images/ergerergeg.gif" alt="" width="800" height="800"></p>
					<p style="text-align: center;" data-start="28" data-end="100"><em><strong data-start="28"
								data-end="98">Секретна формула, яка робить професійні реставрації
								застарілими</strong></em></p>
					<p style="text-align: center;" data-start="102" data-end="362" data-is-last-node=""
						data-is-only-node="">Запатентована гідроактивна дезокиснююча формула не просто очищає поверхню,
						а й хімічно руйнує окислення при контакті, одночасно наносячи прозоре захисне покриття. Ця
						технологія подвійної дії пояснює, чому вона миттєво діє там, де інші продукти не справляються.
					</p>
					<p data-start="102" data-end="362" data-is-last-node="" data-is-only-node=""><img decoding="async"
							class="aligncenter size-full wp-image-902" src="images/ergergegrgr.avif" alt=""></p>
					<p style="text-align: center;" data-start="28" data-end="93"><em><strong data-start="28"
								data-end="91">Додає захисний шар, щоб запобігти майбутньому пожовтінню</strong></em></p>
					<p style="text-align: center;" data-start="95" data-end="270" data-is-last-node=""
						data-is-only-node="">На відміну від тимчасових рішень, цей спрей створює УФ-бар’єр, який захищає
						ваші фари від майбутнього окислення. Це як захист ваших фар від стихій, які спричинили
						пошкодження.</p>
					<p style="text-align: center;" data-start="95" data-end="270" data-is-last-node=""
						data-is-only-node=""><img decoding="async" class="aligncenter size-full wp-image-903"
							src="images/etrgergeg.avif" alt=""></p>
				</div>
			</div>
		</div>








		<section id="order5" class="reviews_section">
			<h3 class="title">Відгуки покупців</h3>
			<div class="wtsp_rev owl-carousel">



				<div class="wtsp_item">
					<div class="info clearfix">
						<div class="text">
							<p>Андрій, 39 років</p>
						</div>
					</div>

					<div class="message_container clearfix">
						<div class="message client">
							<p>Дуже задоволений спреєм для оновлення фар! Легко наноситься і дає чудовий результат. Фари
								стали яскравіші, а колір виглядає як новий. Рекомендую всім, хто хоче повернути фаром
								їхній первісний вигляд!</p>
							<img src="images/ukpuppuiu.avif" alt="" class="review_img">
							<div class="time">17:01</div>
						</div>

						<div class="message author">
							<p>Добрий вечір! Ми дуже раді, що Ви залишилися задоволені! Дякуємо за відгук😍</p>
							<div class="time">17:12</div>
						</div>

					</div>
				</div>


				<div class="wtsp_item">
					<div class="info clearfix">
						<div class="text">
							<p>Ольга, 27 років</p>
						</div>
					</div>

					<div class="message_container clearfix">
						<div class="message client">
							<p>Придбала цей спрей для фар і була вражена результатом! Дуже легко застосовувати, а фару
								оновлює буквально за кілька хвилин. Виглядає, наче фару тільки що встановили. Тепер фари
								не потемніли і виглядають чудово.</p>
							<img src="images/ukpuppuiu.avif" alt="" class="review_img">
							<div class="time">17:01</div>
						</div>

						<div class="message author">
							<p>
								Приєднуюсь до слів моїх колег! Дуже дякуємо за відгук! Ми раді, що Вам все
								сподобалося!❤️
							</p>
							<div class="time">19:12</div>
						</div>

					</div>
				</div>


				<div class="wtsp_item">
					<div class="info clearfix">
						<div class="text">
							<p>Віталій, 45 років</p>
							
						</div>
					</div>

					<div class="message_container clearfix">
						<div class="message client">
							<p>Спрей для оновлення фар — це справжня знахідка. Після використання фарки стали чистими і
								яскравими, наче нові. Дуже радий, що знайшов цей засіб, бо він дійсно працює, і при
								цьому не потрібно витрачати багато часу.</p>
							<img src="images/ukpuppuiu.avif" alt="" class="review_img">
							<div class="time">17:01</div>
						</div>


						<div class="message author">
							<p>
								Дякуємо за ваш відгук! Ми завжди прагнемо покращити наш сервіс і раді, що ви
								задоволені!❤️
							</p>
							<div class="time">21:12</div>
						</div>

					</div>
				</div>


			</div>
		</section>


		<section class="b1">
			<h2 class="title"><span>Як замовити?</span></h2>
			<ul class="order-list">
				<li>
					<div class="txt">
						<h4>Крок 1:</h4>
						<p>Заповніть форму замовлення</p>
					</div>
				</li>
				<li>
					<div class="txt">
						<h4>Крок 2:</h4>
						<p>Дочекайтесь дзвінка оператора</p>
					</div>
				</li>
				<li>
					<div class="txt">
						<h4>Крок 3:</h4>
						<p>Оплатіть товар після отримання</p>
					</div>
				</li>
			</ul>
		</section>

		<div class="offer_section offer3 ">

			<div class="timer_block clearfix">
				<p>Ця пропозиція закінчиться через:</p>
				<div class="timer clearfix">
					<div class="timer_item">
						<div class="text">годин</div>
						<div class="count hours"></div>
					</div>
					<div class="timer_item">
						<div class="text">хвилин</div>
						<div class="count minutes"></div>
					</div>
					<div class="timer_item">
						<div class="text">секунд</div>
						<div class="count seconds"></div>
					</div>
				</div>
			</div>

			<div style="    height: 100%;

    background-size: 100% 100%;
    color: #3c4152;
    text-align: center;
    font-size: 16px;
    padding-top: 2px;
    font-weight: 900;">

				<div class="marquee-container">
					<div class="marquee-text">
						ВСТИГНИ ЗАМОВИТИ ДО ПІДВИЩЕННЯ ЦІН, ЗАМОВЛЯЙ ВЖЕ СЬОГОДНІ ЗІ ЗНИЖКОЮ <?= $discount; ?>%!
					</div>
				</div>

			</div>
			<section class="offer">
				<picture>
					<source
						srcset="images/10f8dda2-1624-4108-e345-b430e3452900_1.gif 500w, images/10f8dda2-1624-4108-e345-b430e3452900-300x300_1.gif 300w, images/10f8dda2-1624-4108-e345-b430e3452900-150x150_1.gif 150w"
						sizes="(max-width: 500px) 100vw, 500px" type="image/webp">
					<img width="500" height="500" src="images/10f8dda2-1624-4108-e345-b430e3452900.gif"
						class="attachment-full size-full webpexpress-processed" alt="" decoding="async"
						srcset="images/10f8dda2-1624-4108-e345-b430e3452900.gif 500w, images/10f8dda2-1624-4108-e345-b430e3452900-300x300.gif 300w, images/10f8dda2-1624-4108-e345-b430e3452900-150x150.gif 150w"
						sizes="(max-width: 500px) 100vw, 500px" loading="lazy">
				</picture>

				<div class="benefits_list clearfix">
					<div class="benefit_item">Доставка по Україні</div>
					<div class="benefit_item">Обмежена пропозиція</div>
					<div class="benefit_item">Оплата при отриманні </div>
				</div>

				<div class="price_block clearfix">
					<div class="price_item old">
						<div class="text">Звичайна ціна:</div>
						<div class="value"><?= $price_old; ?> грн</div>
					</div>
					<div class="price_item new">
						<div class="text"><span>Ви заощаджуєте -<?= $price_old - $price_new; ?> грн</span></div>
						<div class="value"><?= $price_new; ?> грн</div>
					</div>
				</div>

				<div style="text-align: center; margin: 10px auto; display: block; font-size: 24px; line-height: 26px;">
					<strong>Залишіть заявку</strong>
					<p>та отримайте консультацію</p>
				</div>

				<div id="order_form" class="order-form">

					<div class="thanks" data-thankyou-page="#">
						<div class="sending-message" style="display:none;">
							Ваше повідомлення відправлено!<br> Дякуємо за замовлення.
						</div>

						<div class="wpcf7 no-js" id="wpcf7-f199-p897-o1" lang="ru-RU" dir="ltr" data-wpcf7-id="199">
							<div class="screen-reader-response">
								<p role="status" aria-live="polite" aria-atomic="true"></p>
								<ul></ul>
							</div>
							<form action="order.php" method="post" class="wpcf7-form init" aria-label="Контактная форма"
								data-status="init">
								<fieldset class="hidden-fields-container">
									<input type="hidden" name="product" id="hiddenProduct"  value="Спрей для відновлення фар" hidden="hidden" />
									<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" hidden="hidden" />
									<input type="hidden" name="product_price" id="product_price"  value="<?= $price_new; ?>" hidden="hidden" />
									<input type="hidden" name="fbp" id="fbp"  value="<?= $fbp; ?>" hidden="fbp" />
									<input type="hidden" name="count" value="1"/>
									<input type="hidden" name="payment" value="4"/>
									<input type="hidden" name="delivery" value="1"/>
									<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
									<input type="hidden" name="type" value="offer">
								</fieldset>
								<p><span class="wpcf7-form-control-wrap your-quantity"><select name="comment"
											class="wpcf7-form-control wpcf7-select select-discount" required=""
											aria-required="true">
											<option value="">Обрати кiлькiсть (шт.)</option>
											<option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?>грн</option>
											<option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">1+1=3 шт - <?= round($price_new3 *3); ?>грн</option>
										</select>
									</span>
								</p>
								<p><span class="wpcf7-form-control-wrap" data-name="name"><input size="40"
											maxlength="400"
											class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required field"
											autocomplete="name" aria-required="true" aria-invalid="false"
											placeholder="Ввeдіть Ваше ім'я" value="" type="text" name="name"
											required=""></span>
								</p>
								<p><span class="wpcf7-form-control-wrap" data-name="phone"><input size="40"
											maxlength="400"
											class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel field"
											autocomplete="tel" aria-required="true" aria-invalid="false"
											placeholder="Ввeдіть Вaш тeлeфoн" value="" type="tel" name="phone"
											required=""></span>
								</p>
								<p><button type="submit" class="big-button button-submit">Придбати зараз</button>
								</p>
								<div class="wpcf7-response-output" aria-hidden="true"></div>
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

					<div class="products_count">* Залишилось <b>13</b> шт по знижці</div>

				</div>




				<footer class="footer">
					<div
						style="text-align: center; margin: 10px auto; display: block; font-size: 14px; line-height: 26px;">

						<img src="images/footer.webp" alt="Footer Image">

						<div class="footer-text">
							
							<p style="text-align: center">Україна, вул.Базова,  буд.12,<br>
								м.Одеса, Одеська обл.</p>
						</div>

						<a href="privacy-policy.php">ПОЛІТИКА КОНФІДЕНЦІЙНОСТІ</a>

						<a href="ofert.php">ПУБЛІЧНА ОФЕРТА</a>

						<a href="cookies.php">ФАЙЛИ COOKIE</a>

						<a href="payment-and-delivery.php">ОПЛАТА ТА ДОСТАВКА</a>

						Всі права захищено © 2026
					</div>
				</footer>
			</section>








		</div>
	</div>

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


	<link rel="stylesheet" id="default-style-css" href="css/style_1.css" type="text/css" media="all">
	<link rel="stylesheet" id="swiper-style-css" href="css/swiper-bundle.css" type="text/css" media="all">
	<link rel="stylesheet" id="owl-carousel-style-css" href="css/owl.carousel.min.css" type="text/css" media="all">
	<script type="text/javascript" src="js/navigation.js" id="tovarka-navigation-js"></script>
	<script type="text/javascript" src="js/app.min.js" id="tovarka-access-js"></script>
	<script type="text/javascript" src="js/skip-link-focus-fix.js" id="tovarka-skip-link-focus-fix-js"></script>
	<script type="text/javascript" src="js/maskedinput.js" id="tovarka-maska-js"></script>
	<script type="text/javascript" src="js/swiper-bundle.min.js" id="swiper-script-js"></script>
	<script type="text/javascript" src="js/owl.carousel.min.js" id="owl-carousel-script-js"></script>
	<script type="text/javascript" src="js/script.js" id="default-script-js"></script>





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