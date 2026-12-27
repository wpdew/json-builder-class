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
<html lang="ua-UA">
<?php
session_start();
$price_old = '1320';
$price_new = '649';
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new2 = round($price_new - ($price_new*0.05)); // -5%
$price_new3 = round($price_new - ($price_new*0.1)); // -10%
$price_new4 = round($price_new - ($price_new*0.15)); // -15%
//$price_new3 = round($price_new * 2) / 3; // 1+1=3

$product_id = '362';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;


$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=480">

	<title>Вентилятор-кондиционер на аккумуляторе</title>
	<meta name="description" content="">

	<link rel="shortcut icon" href="favicon.ico">

	<link rel="stylesheet" href="css/reset.css">
	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/styles.css">
	<link rel="stylesheet" href="css/add.css">
	<link rel="stylesheet" href="css2.css">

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
.features svg{
	width: 30px;
    float: left;
    margin: 0px 20px;
}
.features{
	padding: 20px 0px;
    background-color: #4dedfb;
}
.features p{
	font-size: 18px;
	font-weight: 500;
	color: #000;
	margin: 0;
	padding: 5px;
}
.features li{
	list-style: none;
	height: 40px;
}
</style>
</head>

<body>


	<div class="main_wrapper">

		<img src="images/1.webp" alt="">

		<div>
			
			<div class="order-block">
				<div class="prices">
					<div class="old-price">
						<p>ЗВИЧАЙНА ЦІНА:</p>
						<span><?= $price_old; ?> грн.</span>
					</div>
					<div class="new-price">
						<p>ЦІНА ПО АКЦІЇ:</p>
						<span><?= $price_new; ?> грн.</span>
					</div>
				</div>
				<a href="#form-block" class="new-button">
					<span class="flex absolute h-10 w-10 top-2 left-7">
						<span
							class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white-200 opacity-75"></span>
					</span>
					Замовити зі знижкою
				</a>
				<p class="under-text">
					Залишилося товару по акції: <span>8</span> штук.
				</p>
			</div>
		</div>


		<img src="images/2.webp" alt="">



		<div class="new-reviews">
			<h2 style="text-align: center; font-size: 24px; padding: 20px; text-transform: uppercase;">Відгуки від наших
				<span>клієнтів</span></h2>
			<div class="review">
				<div class="left">
					<div class="rev-avatar">
						<span>A</span>
					</div>
				</div>
				<div class="right">
					<h3 class="rev-name">Анастасія</h3>
					<span class="rev-date">20 черв. 2026 р.</span>
					<div class="stars">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
					</div>
					<p class="rev-text">
						Дуже класний вентилятор У таку погоду саме те взяла спеціально на роботу, замість кондиціонера, колеги обзаздрилися))) Зручно, що є режим прокручування, і повітря рівномірно розподіляється на обличчя та верхню частину тіла! Спробувала залити воду у верхній відсік для зволоження, з ним взагалі краса! В офісі жару в +33 не відчуваю 🤩 дуже задоволена покупкою

					</p>
					<div class="rev-images">
						<img src="images/rew1.webp" alt="">
					</div>
				</div>
			</div>
			<div class="review">
				<div class="left">
					<div class="rev-avatar">
						<span>C</span>
					</div>
				</div>
				<div class="right">
					<h3 class="rev-name">Світлана</h3>
					<span class="rev-date">14 черв. 2026 р.</span>
					<div class="stars">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
					</div>
					<p class="rev-text">
						Гарна штука! Навіть не додаючи лід дуже добре освіжає за рахунок зволоження. Працює добре, у використанні все дуже просто, брали для літню людину, щастя немає межі! Дякую продавцю!

					</p>
					<div class="rev-images">
						<img src="images/rew2.webp" alt="">
					</div>
				</div>
			</div>
			<div class="review">
				<div class="left">
					<div class="rev-avatar">
						<span>І</span>
					</div>
				</div>
				<div class="right">
					<h3 class="rev-name">Ірина</h3>
					<span class="rev-date">17 жовтня 2024 р.</span>
					<div class="stars">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
							aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
							<path fill-rule="evenodd"
								d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
								clip-rule="evenodd"></path>
						</svg>
					</div>
					<p class="rev-text">
						Просто бомба, мама щаслива, кішка теж, купили форму для льоду, кульки вкладаємо в ємність і дме крижаним повітрям, легке в керуванні, підсвічування світить дуже м'яко, але при цьому все в кімнаті видно. Дякуємо продавцеві, упаковано було дуже акуратно. на 35 кв. добре вистачає. Дуже тихий, зручно спати. Якщо немає можливості встановити кондиціонер, рятує 💯

					</p>
					<div class="rev-images">
						<img src="images/rew3.webp" alt="">
					</div>
				</div>
			</div>
		</div>
		<img src="images/1.webp" alt="">

		<div>
			<ul class="new-list">
				<li>
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
						class="h-6 w-6 text-green-500 mr-4">
						<path fill-rule="evenodd"
							d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
							clip-rule="evenodd"></path>
					</svg>
					<p>Відправляємо без передоплати УкрПошта та Нова Пошта</p>
				</li>
				<li>
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
						class="h-6 w-6 text-green-500 mr-4">
						<path fill-rule="evenodd"
							d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
							clip-rule="evenodd"></path>
					</svg>
					<p>Перевіряємо кожен товар перед відправкою</p>
				</li>
				<li>
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
						class="h-6 w-6 text-green-500 mr-4">
						<path fill-rule="evenodd"
							d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
							clip-rule="evenodd"></path>
					</svg>
					<p>Працюємо без вихідних та відправляємо в день замовлення</p>
				</li>
			</ul>
			<div class="order-block">
				<div class="prices">
					<div class="old-price">
						<p>ЗВИЧАЙНА ЦІНА:</p>
						<span><?= $price_old; ?> грн.</span>
					</div>
					<div class="new-price">
						<p>ЦІНА ПО АКЦІЇ:</p>
						<span><?= $price_new; ?> грн.</span>
					</div>
				</div>
				<form id="form-block" action="order.php" method="post">
					<input type="hidden" name="product" id="hiddenProduct"  value="Вентилятор-кондиционер на аккумуляторе" hidden="hidden" />
					<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" hidden="hidden" />
					<input type="hidden" name="product_price" id="product_price"  value="<?= $price_new; ?>" hidden="hidden" />
					<input type="hidden" name="fbp" id="fbp"  value="<?= $fbp; ?>" hidden="fbp" />
					<input type="hidden" name="count" value="1"/>
					<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
					<input type="hidden" name="type" value="offer">
					<div class="input-wrap">
						<label for="name">Оберіть кількість</label>
						<select name="comment" class="form-control form-select mb-3">
							<option value="" selected="" disabled="">Оберіть кількість</option>
							<option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?>грн</option>
							<option value="2 шт" data-productid="<?= $product_id; ?>" data-count="2" data-prise="<?= $price_new2; ?>">2 шт - <?= round($price_new2 *2); ?>грн (-5% знижки)</option>
							<option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">3 шт - <?= round($price_new3 *3); ?>грн (-10% знижки)</option>
							<option value="4 шт" data-productid="<?= $product_id; ?>" data-count="4" data-prise="<?= $price_new4; ?>">4 шт - <?= round($price_new4 *4); ?>грн (-15% знижки)</option>
						</select>
					</div>
					<div class="input-wrap">
						<label for="name">Ваше ім'я</label>
						<input type="text" name="name" id="name" required="">
					</div>
					<div class="input-wrap">
						<label for="phone">Ваш телефон</label>
						<input type="text" name="phone" id="phone" required="">
					</div>
					<button type="submit" class="new-button" style="margin-top: 20px;">
						<span class="flex absolute h-10 w-10 top-2 left-7">
							<span
								class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white-200 opacity-75"></span>
						</span>
						Замовити зі знижкою
					</button>
				<?php if (!empty($razomProducts)): ?>
<div class="razom-upsells" data-razom-upsells-block="1" style="margin-top:14px;padding:12px;border:1px solid #d5dbe7;border-radius:12px;background:#fff;">
    <div style="font-weight:700;margin-bottom:8px;">З цим товаром часто замовляють</div>
    <?php foreach ($razomProducts as $product): ?>
        <label style="display:grid;grid-template-columns:52px 1fr auto;gap:8px;align-items:center;margin-bottom:8px;border:1px solid #e8ecf3;border-radius:10px;padding:8px;">
            <img src="<?= htmlspecialchars((string) $product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #d7dce8;">
            <span>
                <span style="display:block;font-weight:600;line-height:1.2;"><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span style="font-size:13px;color:#475467;">
                    <s><?= htmlspecialchars((string) $product['old_price'], ENT_QUOTES, 'UTF-8'); ?> грн</s>
                    <b><?= htmlspecialchars((string) $product['new_price'], ENT_QUOTES, 'UTF-8'); ?> грн</b>
                </span>
            </span>
            <input
                type="checkbox"
                class="razom-upsell-checkbox"
                data-id="<?= (int) $product['id']; ?>"
                data-name="<?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                data-price="<?= htmlspecialchars((string) $product['new_price'], ENT_QUOTES, 'UTF-8'); ?>"
            >
        </label>
    <?php endforeach; ?>
    <div style="font-size:14px;font-weight:700;">Допродажі: <span class="razom-upsell-total-value">0</span> грн</div>
</div>
<?php endif; ?>
<input type="hidden" name="upsells" class="razom-upsells-field" value="[]">
</form>

				<p class="under-text">
					Залишилося товару по акції: <span>8</span> штук.
				</p>
			</div>
		</div>

		<footer class="footer_section">

			<a href="politics.html" target="_blank">Політика конфіденційності</a><br>
			<a target="_blank" href="umovy.html">Умови гарантії і повернення</a><br>

			<!-- Copyright © 2023 -->

		</footer>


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
	<script src="js/maskedinput.js"></script>
	<script>
		

		$(document).on('submit', 'form', function () {
			let btn = $(this).find('button');

			$(btn).text('Відправка...');
			$(btn).attr('disabled');
			$(btn).css('background-color', 'gray');
			$(btn).css('color', 'white');
		})
	</script>




<script>
/* __RAZOM_UPSELLS_SCRIPT__ */
(function () {
    var forms = document.querySelectorAll('form[action="order.php"]');
    if (!forms.length) return;

    forms.forEach(function (form) {
        var checkboxes = form.querySelectorAll('.razom-upsell-checkbox');
        var upsellsField = form.querySelector('.razom-upsells-field');
        var totalNode = form.querySelector('.razom-upsell-total-value');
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