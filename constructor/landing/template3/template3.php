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
<html lang="uk">
<?php
//session_start();
$price_old = '2598';
$price_new = '1299';
$discount = round((($price_old - $price_new) / $price_old) * 100);
//$price_new2 = round($price_new - ($price_new*0.05)); // -5%
//$price_new3 = round($price_new - ($price_new*0.1)); // -10%
//$price_new4 = round($price_new - ($price_new*0.15)); // -15%
$price_new3 = round($price_new * 2) / 3; // 1+1=3
$price_new6 = round($price_new * 4) / 6; // 2+2=6

//$formatted_price_new = number_format($price_new, 0, '.', '&nbsp;');
//$formatted_price_old = number_format($price_old, 0, '.', '&nbsp;');

$product_id = '5';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title>Бездротовий Масажер для тіла</title>
	<meta name="description"
		content="🚀 Бездротовий масажер для тіла — релакс у будь-який момент! 💆‍♀️ Втома після роботи, напруга у шиї, плечах чи спині? Забудь про дискомфорт і важкість у тілі! Бездротовий масажер допоможе розслабити м’язи, зняти напруг...">
	<style id="lt-lead-validation-styles">
		.lt-field-invalid {
			border-color: #dc2626 !important;
			box-shadow: 0 0 0 1px rgba(220, 38, 38, .16);
		}

		.lt-field-error {
			display: none;
			margin: 6px 0 0;
			font-size: 12px;
			line-height: 1.45;
			color: #b91c1c;
			font-weight: 700;
		}

		.lt-field-error.is-visible {
			display: block;
		}

		.lt-form-error {
			display: none;
			margin: 0 0 12px;
			padding: 12px 14px;
			border-radius: 12px;
			background: #fef2f2;
			border: 1px solid rgba(220, 38, 38, .18);
			color: #b91c1c;
			font-size: 13px;
			line-height: 1.45;
			font-weight: 700;
		}

		.lt-form-error.is-visible {
			display: block;
		}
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

<body>
	<meta name="keywords" content="Бездротовий Масажер для тіла">
	

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800;900&display=swap"
		rel="stylesheet">
	<link rel="stylesheet" href="css/swiper-bundle.min.css">

	<link rel="stylesheet" href="css/style.css">
	<!-- Scroll Progress -->
	<div class="scroll-progress" id="scrollProgress"></div>

	<!-- ═══ TOP BAR ═══ -->
	<div class="topbar">
		<div class="topbar__left">
			<span class="topbar__fire">🔥</span>
			<span class="topbar__text">Акція <em>-<?= $discount; ?>%</em> — до кінця:</span>
		</div>
		<div class="topbar__timer" id="countdown">
			<span class="topbar__timer-digit" data-hours="">01</span>
			<span class="topbar__timer-sep">:</span>
			<span class="topbar__timer-digit" data-minutes="">09</span>
			<span class="topbar__timer-sep">:</span>
			<span class="topbar__timer-digit" data-seconds="">37</span>
		</div>
	</div>

	
	<div class="trustbar">
		<div class="trustbar__rating">
			<span class="trustbar__score">4.8</span>
			<span class="trustbar__stars">★★★★★</span>
		</div>
		<div class="trustbar__divider"></div>
		<div class="trustbar__bought">
			<span>📦</span>
			<span class="trustbar__bought-text">Куплено сьогодні: <b id="buy-count">41</b></span>
		</div>
		<div class="trustbar__last" id="lastOrder">Останнє зам.<br>5 хв тому</div>
	</div>

	
	<div class="hero">
		

		<div class="hero__image">
			<img id="heroMainImage" data-shared-image-key="aida-primary-visual" data-upload-label="Головне фото товару"
				data-upload-size-label="Рекомендований розмір: 1080 × 1080 px" src="images/AndriyBuyer.png"
				alt="Бездротовий Масажер для тіла">
		</div>

		
		<div class="stock">
			<div class="stock__row">
				<div class="stock__left"><span class="stock__dot"></span> Залишилось: <b>11 шт</b></div>
				<span class="stock__demand">🔥 ВИСОКИЙ ПОПИТ</span>
				<span class="stock__pct">Продано 78%</span>
			</div>
			<div class="stock__track">
				<div class="stock__fill"></div>
			</div>
		</div>

		
		<div class="pricebox" id="priceBox">
			<div class="pricebox__row">
				<div class="pricebox__main">
					<div class="pricebox__label">Акційна ціна</div>
					<div style="display:flex;align-items:baseline;gap:4px;">
						<span class="pricebox__value"><?= $price_new; ?></span>
						<span class="pricebox__currency">₴</span>
					</div>
				</div>
				<div class="pricebox__right">
					<div class="pricebox__old-label">Звичайна ціна</div>
					<div style="display:flex;align-items:center;gap:6px;margin-top:2px;">
						<span class="pricebox__old"><?= $price_old; ?> ₴</span> <span class="pricebox__badge">-<?= $discount; ?>%</span>
					</div>
				</div>
			</div>
			<div class="pricebox__save">✅ Економиш сьогодні <b><?= $price_old - $price_new; ?> ₴</b></div>
		</div>

		
		<p class="cta-note">Оплата при отриманні • Нова Пошта • 1-3 дні</p>

		<div class="pills">
			<div class="pill"><span class="pill__icon">⭐</span><span class="pill__value">4.8/5</span><span
					class="pill__label">оцінка</span></div>
			<div class="pill"><span class="pill__icon">🛡️</span><span class="pill__value">30 днів</span><span
					class="pill__label">гарантія</span></div>
			<div class="pill"><span class="pill__icon">📦</span><span class="pill__value">19 548</span><span
					class="pill__label">замовлень</span></div>
		</div>
	</div>

	

	<div class="divider"></div>

	<!-- ═══ COMPARE SECTION ═══ -->
	<div class="section section--white">
		<h2 class="section__label">Рішення</h2>
		<!-- тут наш контент -->
		<img src="images/4.jpg" alt="Масаж у будь-який час" class="img-full" data-upload-label="Пароочисник в дії"
			data-upload-size-label="Рекомендований розмір: 1080 × 1350 px">
		<p class="img-cap" style="margin-top:0; margin-bottom:var(--s-4);">Результат: повне розслаблення м'язів вже
			через 5 хвилин</p>
		
	</div>

	

	<!-- ═══ FEATURES SECTION ═══ -->
	<!-- не трогаємо 
	<div class="section section--bg">
		<span class="section__label">Переваги</span>
		
		<img src="images/3.jpg" alt="Можливості масажера" class="img-full" data-upload-label="Комплект пароочисника"
			data-upload-size-label="Рекомендований розмір: 1080 × 1350 px">
		<p class="img-cap" style="margin-top:0; margin-bottom:var(--s-4);">Універсальність: підходить для шиї, спини та
			ніг</p>
		<div class="section__title">Чому обирають наш масажер</div>
		<div class="features">
			<div class="feature-card"
				style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;"><span
					class="feature-card__icon">⚙️</span>
				<div class="feature-card__name">3 режими</div>
				<div class="feature-card__desc">Обирайте інтенсивність під свої відчуття</div>
			</div>
			<div class="feature-card"
				style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;"><span
					class="feature-card__icon">🌡️</span>
				<div class="feature-card__name">Підігрів 45°C</div>
				<div class="feature-card__desc">Для глибшого розслаблення затиснутих м'язів</div>
			</div>
			<div class="feature-card"
				style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;"><span
					class="feature-card__icon">🔋</span>
				<div class="feature-card__name">Бездротовий</div>
				<div class="feature-card__desc">Працює від акумулятора без зайвих кабелів</div>
			</div>
			<div class="feature-card"
				style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;"><span
					class="feature-card__icon">💆‍♀️</span>
				<div class="feature-card__name">3 ручки</div>
				<div class="feature-card__desc">Ефективна імітація професійного масажу рук</div>
			</div>
			<div class="feature-card"
				style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;"><span
					class="feature-card__icon">💆‍♀️</span>
				<div class="feature-card__name">Ергономіка</div>
				<div class="feature-card__desc">Зручно використовувати на будь-якій зоні</div>
			</div>
			<div class="feature-card"
				style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;"><span
					class="feature-card__icon">👜</span>
				<div class="feature-card__name">Мобільність</div>
				<div class="feature-card__desc">Легко брати в офіс, машину чи подорож</div>
			</div>
		</div>
	</div>
-->

	<div class="divider"></div>

	

	<!-- ═══ REVIEWS SECTION ═══ -->
	<div class="section section--bg">
		<span class="section__label">Відгуки</span>
		<div class="section__title">Що кажуть наші клієнти</div>

		<div class="gshop">
			<div class="gshop__left">
				<svg class="gshop__logo" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
					<path fill="#EA4335"
						d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z">
					</path>
					<path fill="#4285F4"
						d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z">
					</path>
					<path fill="#FBBC05"
						d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z">
					</path>
					<path fill="#34A853"
						d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z">
					</path>
				</svg>
				<div>
					<div class="gshop__name">Google Shopping</div>
					<div class="gshop__verified">✓ ПЕРЕВІРЕНИЙ МАГАЗИН</div>
				</div>
			</div>
			<div class="gshop__right">
				<div class="gshop__score">4.8 <span>/ 5.0</span></div>
				<div class="gshop__bar-row">
					<div class="gshop__bar">
						<div class="gshop__bar-fill"></div>
					</div><span class="gshop__pct">94%</span>
				</div>
			</div>
		</div>
		<p class="gshop__stats">Замовлень: 19 548 • 94% задоволені</p>

		<button class="write-btn" id="write-btn" onclick="toggleReviewForm()">💬 Написати свій відгук</button>

		<div class="rf-wrap" id="rf-wrap">
			<div class="rf-label">Ваша оцінка:</div>
			<div class="rf-stars" id="rf-stars">
				<span class="rf-star on" onclick="setStars(1)">★</span>
				<span class="rf-star on" onclick="setStars(2)">★</span>
				<span class="rf-star on" onclick="setStars(3)">★</span>
				<span class="rf-star on" onclick="setStars(4)">★</span>
				<span class="rf-star on" onclick="setStars(5)">★</span>
			</div>
			<input class="rf-inp" id="rf-name" type="text" placeholder="Ваше ім'я">
			<textarea class="rf-textarea" id="rf-text" rows="3" placeholder="Ваш відгук про товар..."></textarea>
			<button class="rf-submit" type="button" onclick="submitReview()">Надіслати відгук</button>
			<div class="rf-thanks" id="rf-thanks">✅ Дякуємо! Відгук прийнято на модерацію.</div>
		</div>

		<!-- Review 1 -->
		<div class="review"
			style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;">
			<div class="review__header">
				<div class="review__avatar review__avatar--purple">М</div>
				<div>
					<div class="review__name">Марина І., 34 роки</div>
					<div class="review__meta">Одеса</div>
				</div>
				<div class="review__badge review__badge--new">⚡ НОВИЙ</div>
			</div>
			<div class="review__stars">★★★★★</div>
			<div class="review__text">Після офісної роботи шия просто кам'яна. Цей масажер - справжній порятунок! Вмикаю
				підігрів і через 10 хвилин почуваюся як після спа. Дуже зручно, що він бездротовий.</div>
			<img src="images/8.jpg" alt="Користування масажером"
				style="width:176px;height:132px;border-radius:10px;object-fit:cover;border:1px solid var(--c-border);margin-bottom:var(--s-3);"
				data-upload-label="Відгук 1" data-upload-size-label="Рекомендований розмір: 800 × 600 px">
			<div class="review__footer">
				<div class="review__time">3 дні тому</div>
				<div class="review__likes">
					<div class="rv-like" onclick="likeClick(this,'r1','like')" data-id="r1" data-type="like">👍 <span
							class="n">12</span></div>
					<div class="rv-dislike" onclick="likeClick(this,'r1','dis')" data-id="r1" data-type="dis">👎 <span
							class="n">0</span></div>
				</div>
			</div>
		</div>

		<!-- Review 2 -->
		<div class="review"
			style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;">
			<div class="review__header">
				<div class="review__avatar review__avatar--orange">С</div>
				<div>
					<div class="review__name">Сергій В., 41 рік</div>
					<div class="review__meta">Дніпро</div>
				</div>
				<div class="review__badge review__badge--verified">✓ ПІДТВЕРДЖЕНО</div>
			</div>
			<div class="review__stars">★★★★★</div>
			<div class="review__text">Купив для спини, а користується вся родина. Масажні ручки пропрацьовують м'язи
				дуже глибоко. Якість матеріалів приємно здивувала. За такі гроші це топ!</div>
			<img src="images/5.jpg" alt="Масажер у роботі"
				style="width:176px;height:132px;border-radius:10px;object-fit:cover;border:1px solid var(--c-border);margin-bottom:var(--s-3);"
				data-upload-label="Відгук 2" data-upload-size-label="Рекомендований розмір: 800 × 600 px">
			<div class="review__footer">
				<div class="review__time">1 день тому</div>
				<div class="review__likes">
					<div class="rv-like" onclick="likeClick(this,'r2','like')" data-id="r2" data-type="like">👍 <span
							class="n">8</span></div>
					<div class="rv-dislike" onclick="likeClick(this,'r2','dis')" data-id="r2" data-type="dis">👎 <span
							class="n">1</span></div>
				</div>
			</div>
		</div>

		<!-- Review 3 -->
		<div class="review"
			style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;">
			<div class="review__header">
				<div class="review__avatar review__avatar--blue">О</div>
				<div>
					<div class="review__name">Олена П., 29 років</div>
					<div class="review__meta">Харків</div>
				</div>
				<div class="review__badge review__badge--verified">✓ ПІДТВЕРДЖЕНО</div>
			</div>
			<div class="review__stars">★★★★★</div>
			<div class="review__text">Беру з собою в машину, коли їду в далеку дорогу. Компактний і реально допомагає не
				втомлюватися за кермом. Рекомендую всім, хто цінує комфорт.</div>
			<img src="images/6.jpg" alt="Відгук покупця"
				style="width:176px;height:132px;border-radius:10px;object-fit:cover;border:1px solid var(--c-border);margin-bottom:var(--s-3);"
				data-upload-label="Відгук 3" data-upload-size-label="Рекомендований розмір: 800 × 600 px">
			<div class="review__footer">
				<div class="review__time">2 дні тому</div>
				<div class="review__likes">
					<div class="rv-like" onclick="likeClick(this,'r3','like')" data-id="r3" data-type="like">👍 <span
							class="n">5</span></div>
					<div class="rv-dislike" onclick="likeClick(this,'r3','dis')" data-id="r3" data-type="dis">👎 <span
							class="n">0</span></div>
				</div>
			</div>
		</div>

		<!-- Review 4 -->
		<div class="review"
			style="opacity: 0; transform: translateY(16px); transition: opacity 0.35s, transform 0.35s;">
			<div class="review__header">
				<div class="review__avatar review__avatar--orange">Т</div>
				<div>
					<div class="review__name">Тетяна Н., 52 роки</div>
					<div class="review__meta">Львів</div>
				</div>
				<div class="review__badge review__badge--verified">✓ ПІДТВЕРДЖЕНО</div>
			</div>
			<div class="review__stars">★★★★★</div>
			<div class="review__text">Діти подарували на день народження. Спочатку ставилася скептично, але зараз не
				уявляю вечора без нього. Масаж ніг після городу - це справжнє блаженство.</div>
			<img src="images/7.jpg" alt="Подарунок масажер"
				style="width:176px;height:132px;border-radius:10px;object-fit:cover;border:1px solid var(--c-border);margin-bottom:var(--s-3);"
				data-upload-label="Відгук 4" data-upload-size-label="Рекомендований розмір: 800 × 600 px">
			<div class="review__footer">
				<div class="review__time">5 днів тому</div>
				<div class="review__likes">
					<div class="rv-like" onclick="likeClick(this,'r4','like')" data-id="r4" data-type="like">👍 <span
							class="n">9</span></div>
					<div class="rv-dislike" onclick="likeClick(this,'r4','dis')" data-id="r4" data-type="dis">👎 <span
							class="n">0</span></div>
				</div>
			</div>
		</div>

		<button class="cta" onclick="document.getElementById('ordr').scrollIntoView({behavior:'smooth'})">Хочу такий
			релакс</button>
	</div>



	<div class="divider"></div>

	<!-- ═══ GUARANTEE + FAQ ═══ -->
	<div class="section section--white">
		<span class="section__label">Гарантія</span>
		<div class="section__title" style="margin-bottom:var(--s-3);">Твоя впевненість — наш пріоритет</div>

		<div class="guarantee">
			<div class="guarantee__top">
				<span class="guarantee__icon">🛡️</span>
				<div>
					<div class="guarantee__title">Гарантія 30 днів</div>
					<div class="guarantee__sub">Без умов та зайвих питань</div>
				</div>
			</div>
			<div class="guarantee__list">
				<div class="guarantee__item"><span class="guarantee__check">✓</span>Не сподобався результат — повернемо
					гроші</div>
				<div class="guarantee__item"><span class="guarantee__check">✓</span>Оплата при отриманні — жодних
					ризиків</div>
				<div class="guarantee__item"><span class="guarantee__check">✓</span>Перевірка працездатності на пошті до
					оплати</div>
			</div>
		</div>

		<!-- не трогаємо залишаєм на майбутнє
		<div style="margin-top:var(--s-6);">
			<span class="section__label">Часті питання</span>

			<div class="faq-item">
				<button class="faq-question" onclick="tfaq(this)">Як довго працює акумулятор?<span
						class="faq-toggle">+</span></button>
				<div class="faq-answer">Залежно від режиму, масажер працює до 2 годин на одному заряді. Цього вистачає
					на тиждень щоденних процедур.</div>
			</div>
			<div class="faq-item">
				<button class="faq-question" onclick="tfaq(this)">Чи безпечний підігрів?<span
						class="faq-toggle">+</span></button>
				<div class="faq-answer">Так, температура 45°C є оптимальною та безпечною для тіла. Вона м'яко прогріває
					м'язи, не викликаючи опіків.</div>
			</div>
			<div class="faq-item">
				<button class="faq-question" onclick="tfaq(this)">На які зони можна використовувати?<span
						class="faq-toggle">+</span></button>
				<div class="faq-answer">Масажер універсальний: підходить для шиї, плечей, всієї спини, попереку, рук,
					стегон та ніг.</div>
			</div>
			<div class="faq-item">
				<button class="faq-question" onclick="tfaq(this)">Що робити, якщо товар не підійде?<span
						class="faq-toggle">+</span></button>
				<div class="faq-answer">Ми надаємо 30 днів на перевірку. Ви можете обміняти товар або отримати
					повернення коштів без зайвих питань.</div>
			</div>
			<div class="faq-item">
				<button class="faq-question" onclick="tfaq(this)">Чи підходить для людей похилого віку?<span
						class="faq-toggle">+</span></button>
				<div class="faq-answer">Так, керування дуже просте, а ергономічні ручки дозволяють легко тримати масажер
					без зайвих зусиль.</div>
			</div>
		</div>
-->
	</div>

	<div class="divider"></div>

	<!-- ═══ ORDER FORM ═══ -->
	<div class="order" id="ordr">
		<div class="order__header">
			<div class="order__title">ОФОРМЛЕННЯ</div>
			<div class="order__subtitle">ОПЛАТА ПРИ ОТРИМАННІ • БЕЗ РИЗИКІВ</div>
		</div>

		<div class="order__image" id="orderImgBox">
			<img id="orderMainImage" data-shared-image-key="aida-primary-visual" data-upload-label="Головне фото товару"
				data-upload-size-label="Рекомендований розмір: 1080 × 1080 px" src="images/AndriyBuyer.png"
				alt="Бездротовий Масажер для тіла">
		</div>

		<div class="order__price-row" id="ordr-price-row" style="flex-wrap:wrap;border-bottom:none;">
			<div class="order__price-main" style="flex-direction:column;">
				<div class="order__price-label" id="op-lbl">СУМА ЗАМОВЛЕННЯ</div>
				<div style="display:flex;align-items:baseline;gap:4px;">
					<span class="order__price-value" id="op-val"><?= $price_new; ?></span>
					<span class="order__price-unit">₴</span>
				</div>
			</div>
			<div class="order__price-right">
				<div class="order__price-label">звичайна ціна</div>
				<div class="order__price-old-row">
					<span class="order__price-old"><?= $price_old; ?>₴</span>
					<span class="order__price-disc" id="op-disc">-<?= $discount; ?>%</span>
				</div>
			</div>
			<div id="op-save"
				style="width:100%;font-size:15px;font-weight:700;color:var(--c-green);padding-top:var(--s-2);margin-top:var(--s-2);border-bottom:1px solid rgba(255,255,255,.1);padding-bottom:var(--s-4);">
				✅ Економиш сьогодні <b><?= $price_old - $price_new; ?> ₴</b></div>
		</div>

		<div class="order__qty-label">ОБЕРІТЬ КІЛЬКІСТЬ:</div>
		<div class="order__qty">
			<div class="oq active" onclick="selQty(this)" data-qty="1" data-price="<?= $price_new; ?>" data-old="<?= $price_old; ?>"
				data-product-name="Бездротовий Масажер для тіла">
				<div class="oq-n">1 шт</div>
				<div class="oq-p"><?= $price_new; ?> ₴</div>
			</div>
			<div class="oq" onclick="selQty(this)" data-qty="3" data-price="<?= round($price_new3 *3); ?>" data-old="<?= round($price_old *2); ?>"
				data-product-name="Бездротовий Масажер для тіла">
				<div class="oq-badge">Мега</div>
				<div class="oq-n">1-1=3 шт</div>
				<div class="oq-p"><?= round($price_new3 *3); ?> ₴</div>
			</div>
			<div class="oq" onclick="selQty(this)" data-qty="6" data-price="<?= round($price_new6 *6); ?>" data-old="<?= round($price_old *4); ?>" 
				data-product-name="Бездротовий Масажер для тіла">
				<div class="oq-badge">Супер</div>
				<div class="oq-n">2+2=6 шт</div>
				<div class="oq-p"><?= round($price_new6 *6); ?> ₴</div>
			</div>
		</div>

		<!-- FORM #order2 -->
		<form id="order2" class="main-order-form main_form" action="order.php" method="post"
			data-lt-ua-phone-submit-bound="1">
			
			

			<input type="hidden" name="product" id="hiddenProduct"  value="Продукт" hidden="hidden" />
			<input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" hidden="hidden" />
			<input type="hidden" name="product_price" id="product_price"  value="<?= $price_new; ?>" hidden="hidden" />
			<input type="hidden" name="fbp" id="fbp"  value="<?= $fbp; ?>" hidden="fbp" />
			<input type="hidden" name="count" value="1"/>
			<input type="hidden" name="payment" value="4"/>
			<input type="hidden" name="delivery" value="1"/>
			<input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
			<input type="hidden" name="type" value="offer">
			<div class="order__field">
				<span class="order__field-icon">👤</span>
				<input class="order__input" type="text" name="name" placeholder="Ваше ім'я" required=""
					data-lt-lead-generic-bound="1" data-lt-lead-name-bound="1" autocapitalize="words"
					autocomplete="name">
			</div>
			<div class="order__field">
				<span class="order__field-icon">📞</span>
				<input class="order__input" type="tel" name="phone" placeholder="+(380) XX-XXX-XX-XX" required=""
					minlength="9" maxlength="19" autocomplete="tel" data-lt-lead-generic-bound="1"
					data-lt-ua-phone-bound="1" inputmode="tel">
			</div>
			<button class="order__submit button-m" type="submit">ЗАМОВИТИ ЗІ ЗНИЖКОЮ -50%</button>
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

		<p class="order__safe">🔒 Ваші дані захищені та не передаються третім особам</p>

		<div class="order__trust">
			<div class="order__trust-item"><span>📦</span> Оплата при отриманні</div>
			<span class="order__trust-sep">·</span>
			<div class="order__trust-item"><span>🛡️</span> Гарантія 30 днів</div>
			<span class="order__trust-sep">·</span>
			<div class="order__trust-item"><span>🚚</span> Нова Пошта</div>
		</div>
	</div>


	<!-- ═══ FOOTER ═══ -->
	<div class="footer">
		<p>© 2026 Бездротовий Масажер для тіла • Доставка Новою Поштою по всій Україні<br>
			<a href="politics.html" target="_blank">Політика конфіденційності</a> •
			<a href="oferta.html" target="_blank">Договір оферти</a> •
			<a href="usersagitment.html" target="_blank">Угода користувача</a><br>
			<a href="conditions.html" target="_blank">Умови гарантії та повернення</a> </p>
	</div>

	<!-- === LOCKED: jQuery + Swiper + основні скрипти === -->
	<script src="js/jquery-3.7.1.min.js"></script>
	<script src="js/swiper-bundle.min.js"></script>

	<script>
		(function () {
			function pad(s) {
				return ('00' + s).substr(-2);
			}

			function updateTimer() {
				var Now = new Date(),
					Finish = new Date();
				Finish.setHours(23, 59, 59, 999);
				if (Now.getHours() === 23 && Now.getMinutes() === 59 && Now.getSeconds() === 59) {
					Finish.setDate(Finish.getDate() + 1);
				}
				var sec = Math.floor((Finish.getTime() - Now.getTime()) / 1000);
				if (sec < 0) sec = 0;
				var hrs = Math.floor(sec / 3600);
				sec -= hrs * 3600;
				var min = Math.floor(sec / 60);
				sec -= min * 60;
				document.querySelectorAll('[data-hours]').forEach(function (el) {
					el.textContent = pad(hrs);
				});
				document.querySelectorAll('[data-minutes]').forEach(function (el) {
					el.textContent = pad(min);
				});
				document.querySelectorAll('[data-seconds]').forEach(function (el) {
					el.textContent = pad(sec);
				});
				setTimeout(updateTimer, 250);
			}
			updateTimer();
		})();

		(function () {
			var el = document.getElementById('buy-count');
			if (!el) return;
			if (!sessionStorage.getItem('bc')) {
				sessionStorage.setItem('bc', '1');
				setTimeout(function () {
					el.textContent = '42';
					el.style.transition = 'transform .3s,color .3s';
					el.style.transform = 'scale(1.3)';
					el.style.color = 'var(--c-primary)';
					setTimeout(function () {
						el.style.transform = 'scale(1)';
						el.style.color = ''
					}, 400);
				}, 1500);
			}
		})();

		function tfaq(el) {
			var a = el.nextElementSibling,
				t = el.querySelector('.faq-toggle');
			if (!a || !t) return;
			var o = a.style.maxHeight;
			if (o && o !== '0px') {
				a.style.maxHeight = null;
				t.textContent = '+';
				t.parentElement.parentElement.classList.remove('open');
			} else {
				a.style.maxHeight = a.scrollHeight + 'px';
				t.textContent = '−';
				t.parentElement.parentElement.classList.add('open');
			}
		}

		function selQty(el) {
			document.querySelectorAll('.oq').forEach(function (i) {
				i.classList.remove('active')
			});
			el.classList.add('active');
			var price = parseInt(el.getAttribute('data-price'));
			var oldPrice = parseInt(el.getAttribute('data-old'));
			var disc = el.getAttribute('data-disc');
			var qty = parseInt(el.getAttribute('data-qty'));
			var saved = oldPrice - price;
			var valEl = document.getElementById('op-val');
			var saveEl = document.getElementById('op-save');
			var discEl = document.getElementById('op-disc');
			var lblEl = document.getElementById('op-lbl');
			if (valEl) {
				valEl.style.transform = 'scale(1.08)';
				valEl.style.transition = 'transform 0.2s';
				setTimeout(function () {
					valEl.style.transform = 'scale(1)'
				}, 200);
				valEl.textContent = price.toLocaleString('uk-UA').replace(',', '.');
			}
			// Основний бейдж завжди залишається -40%, тому не змінюємо його
			// Оновлюємо основний бейдж загальною знижкою (від базової ціни, що враховує кількість)
			if (discEl) {
				var totalDisc = Math.round((oldPrice - price) / oldPrice * 100);
				discEl.textContent = '-' + totalDisc + '%';
			}
			if (saveEl) {
				saveEl.innerHTML = '✅ Економиш сьогодні <b>' + saved.toLocaleString('uk-UA') + ' ₴</b>';
				saveEl.style.transform = 'translateY(-4px)';
				saveEl.style.opacity = '0';
				saveEl.style.transition = 'all 0.25s';
				setTimeout(function () {
					saveEl.style.transform = 'translateY(0)';
					saveEl.style.opacity = '1';
				}, 50);
			}
			if (lblEl && qty > 1) {
				lblEl.textContent = 'СУМА ЗА ' + qty + ' ШТ';
			} else if (lblEl) {
				lblEl.textContent = 'СУМА ЗАМОВЛЕННЯ';
			}
			var orderForm = document.getElementById('order2');
			if (orderForm) {
				var qtyInput = orderForm.querySelector('input[name="count"]');
				var priceInput = orderForm.querySelector('input[name="product_price"]');
				var productInput = orderForm.querySelector('input[name="product"]');
				if (qtyInput) {
					qtyInput.value = qty;
				}
				if (priceInput) {
					priceInput.value = price / qty;
				}
				if (productInput) {
					productInput.value = el.getAttribute('data-product-name') || "Бездротовий Масажер для тіла";
				}
			}
		}

		var votes = {};
		try {
			votes = JSON.parse(sessionStorage.getItem('rv_v') || '{}')
		} catch (e) {}

		function likeClick(el, id, type) {
			var k = id + '_' + type,
				ok = id + '_' + (type === 'like' ? 'dis' : 'like');
			if (votes[k]) return;
			if (votes[ok]) {
				var oE = document.querySelector('[data-id="' + id + '"][data-type="' + (type === 'like' ? 'dis' : 'like') +
					'"]');
				if (oE) {
					oE.querySelector('.n').textContent = Math.max(0, parseInt(oE.querySelector('.n').textContent) - 1);
					oE.classList.remove('voted');
				}
				delete votes[ok];
			}
			votes[k] = 1;
			try {
				sessionStorage.setItem('rv_v', JSON.stringify(votes))
			} catch (e) {}
			el.querySelector('.n').textContent = parseInt(el.querySelector('.n').textContent) + 1;
			el.classList.add('voted');
			el.style.transform = 'scale(1.2)';
			setTimeout(function () {
				el.style.transform = ''
			}, 200);
		}
		Object.keys(votes).forEach(function (k) {
			var p = k.split('_');
			var e = document.querySelector('[data-id="' + p[0] + '"][data-type="' + p[1] + '"]');
			if (e) e.classList.add('voted');
		});

		var selStars = 5;

		function setStars(n) {
			selStars = n;
			document.querySelectorAll('.rf-star').forEach(function (s, i) {
				s.classList.toggle('on', i < n);
				s.style.transform = i < n ? 'scale(1.1)' : 'scale(1)';
			});
		}

		function toggleReviewForm() {
			var f = document.getElementById('rf-wrap'),
				b = document.getElementById('write-btn');
			var o = f.style.display === 'block';
			f.style.display = o ? 'none' : 'block';
			b.textContent = o ? '💬 Написати свій відгук' : '✕ Закрити форму';
		}

		function submitReview() {
			var name = document.getElementById('rf-name').value.trim();
			var text = document.getElementById('rf-text').value.trim();
			if (!name || !text) {
				alert("Заповніть ім'я та текст відгуку");
				return;
			}
			var xhr = new XMLHttpRequest();
			xhr.open('POST', 'settings/submit_review.php', true);
			xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
			xhr.send('name=' + encodeURIComponent(name) + '&text=' + encodeURIComponent(text) + '&rating=' + selStars);
			document.getElementById('rf-thanks').style.display = 'block';
			document.getElementById('rf-name').value = '';
			document.getElementById('rf-text').value = '';
			setTimeout(function () {
				document.getElementById('rf-wrap').style.display = 'none';
				document.getElementById('rf-thanks').style.display = 'none';
				document.getElementById('write-btn').textContent = '💬 Написати свій відгук';
			}, 3000);
		}

		var obs = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) {
					e.target.style.opacity = '1';
					e.target.style.transform = 'translateY(0)';
				}
			});
		}, {
			threshold: .08
		});
		document.querySelectorAll('.problem-card,.feature-card,.review,.stat-card').forEach(function (el) {
			el.style.opacity = '0';
			el.style.transform = 'translateY(16px)';
			el.style.transition = 'opacity .35s ease,transform .35s ease';
			obs.observe(el);
		});

		$('a[href^="#"]').on('click', function () {
			var t = $(this).attr('href');
			if (t.length > 1 && $(t).length) {
				$('html,body').animate({
					scrollTop: $(t).offset().top
				}, 400);
			}
			return false;
		});
	</script>

	<!-- === LOCKED: форма, валідація, lidgate === -->
	<script>
		window.__LIDMODE_FROM_CONFIG__ = "1";
		window.__LIDMODE_ALLOW_REMOTE__ = false;
	</script>
	<script>
		window.__LIDGATE_COPY__ = {
			"showImage": true,
			"leadHeading": "Ваше замовлення",
			"successNote": "Дані прийнято. Натисніть кнопку нижче, щоб підтвердити оформлення замовлення.",
			"on": {
				"title": "Замовлення отримано",
				"desc": "Перевірте контакти та підтвердіть оформлення.",
				"confirm": "Підтвердити замовлення",
				"edit": "Виправити дані"
			},
			"random": {
				"title": "Підтвердження замовлення",
				"desc": "Натисніть «Підтвердити» ще раз у зоні кнопки, щоб завершити оформлення.",
				"confirm": "Підтвердити"
			}
		};
	</script>
	<script src="js/lidgate.js"></script>
	<script>
		(function () {
			var nameErrorMessage =
				"\u0412\u043a\u0430\u0436\u0456\u0442\u044c, \u0431\u0443\u0434\u044c \u043b\u0430\u0441\u043a\u0430, \u043a\u043e\u0440\u0435\u043a\u0442\u043d\u0435 \u0456\u043c\u0027\u044f.";
			var phoneErrorMessage =
				"\u0412\u0432\u0435\u0434\u0456\u0442\u044c \u043d\u043e\u043c\u0435\u0440 \u0443 \u0444\u043e\u0440\u043c\u0430\u0442\u0456 +(380) XX-XXX-XX-XX.";
			var phonePlaceholder = "+(380) XX-XXX-XX-XX";
			var facebookPageViewEvent = "PageView";
			var facebookPurchaseEvent = "Purchase";
			var tiktokLeadEvent = "Lead";
			var pageContext = "index";
			var pixelEventParams = {
				"value": 1299.0,
				"currency": "UAH",
				"content_ids": ["1283"],
				"content_type": "product"
			};
			var formErrorFlash = "";

			function ensureLeadUiStyles() {
				if (document.getElementById('lt-lead-validation-styles')) {
					return;
				}

				var style = document.createElement('style');
				style.id = 'lt-lead-validation-styles';
				style.textContent = '' +
					'.lt-field-invalid{border-color:#dc2626 !important;box-shadow:0 0 0 1px rgba(220,38,38,.16);}' +
					'.lt-field-error{display:none;margin:6px 0 0;font-size:12px;line-height:1.45;color:#b91c1c;font-weight:700;}' +
					'.lt-field-error.is-visible{display:block;}' +
					'.lt-form-error{display:none;margin:0 0 12px;padding:12px 14px;border-radius:12px;background:#fef2f2;border:1px solid rgba(220,38,38,.18);color:#b91c1c;font-size:13px;line-height:1.45;font-weight:700;}' +
					'.lt-form-error.is-visible{display:block;}';
				document.head.appendChild(style);
			}

			function normalizeLeadName(value) {
				return String(value || '').replace(/[\r\n\t]+/g, ' ').replace(/\s+/g, ' ').trim();
			}

			function countLeadLetters(value) {
				var matches = String(value || '').match(/[A-Za-zА-Яа-яЁёІіЇїЄєҐґ]/g);
				return matches ? matches.length : 0;
			}

			function isValidLeadName(value) {
				var normalized = normalizeLeadName(value);
				if (normalized === '' || /\d/.test(normalized)) {
					return false;
				}

				if (!/^[A-Za-zА-Яа-яЁёІіЇїЄєҐґ\s'’-]+$/.test(normalized)) {
					return false;
				}

				return countLeadLetters(normalized) >= 2;
			}

			function shouldPromoteFullNamePlaceholder(field) {
				var placeholder = normalizeLeadName(field && field.getAttribute ? field.getAttribute('placeholder') : '')
					.toLowerCase();
				return placeholder === '' ||
					placeholder === "ваше ім'я" ||
					placeholder === 'ваше ім’я' ||
					placeholder === "ім'я" ||
					placeholder === 'ім’я' ||
					placeholder === 'ваше имя' ||
					placeholder === 'имя';
			}

			function clearCustomValidity(field) {
				if (field && typeof field.setCustomValidity === 'function') {
					field.setCustomValidity('');
				}
			}

			function getFieldErrorAnchor(field) {
				if (!field || !field.parentNode) {
					return field;
				}

				if (field.parentNode === field.form) {
					return field;
				}

				return field.parentNode;
			}

			function ensureFieldErrorNode(field) {
				if (!field) {
					return null;
				}

				if (field.__ltFieldErrorNode && field.__ltFieldErrorNode.parentNode) {
					return field.__ltFieldErrorNode;
				}

				ensureLeadUiStyles();

				var anchor = getFieldErrorAnchor(field);
				if (!anchor || !anchor.parentNode) {
					return null;
				}

				var errorNode = document.createElement('div');
				errorNode.className = 'lt-field-error';
				errorNode.hidden = true;

				if (anchor.nextSibling) {
					anchor.parentNode.insertBefore(errorNode, anchor.nextSibling);
				} else {
					anchor.parentNode.appendChild(errorNode);
				}

				field.__ltFieldErrorNode = errorNode;
				return errorNode;
			}

			function clearFieldError(field) {
				if (!field) {
					return;
				}

				clearCustomValidity(field);
				field.classList.remove('lt-field-invalid');
				field.removeAttribute('aria-invalid');

				if (field.__ltFieldErrorNode) {
					field.__ltFieldErrorNode.textContent = '';
					field.__ltFieldErrorNode.hidden = true;
					field.__ltFieldErrorNode.classList.remove('is-visible');
				}
			}

			function showFieldError(field, message) {
				if (!field) {
					return false;
				}

				if (field.type === 'hidden') {
					showFormError(field.form, message);
					return false;
				}

				ensureLeadUiStyles();
				clearFormError(field.form);
				clearFieldError(field);

				var errorNode = ensureFieldErrorNode(field);
				if (errorNode) {
					errorNode.textContent = message;
					errorNode.hidden = false;
					errorNode.classList.add('is-visible');
				}

				field.classList.add('lt-field-invalid');
				field.setAttribute('aria-invalid', 'true');
				return false;
			}

			function ensureFormErrorNode(form) {
				if (!form) {
					return null;
				}

				if (form.__ltFormErrorNode && form.__ltFormErrorNode.parentNode) {
					return form.__ltFormErrorNode;
				}

				ensureLeadUiStyles();

				var formError = document.createElement('div');
				formError.className = 'lt-form-error';
				formError.hidden = true;

				if (form.firstChild) {
					form.insertBefore(formError, form.firstChild);
				} else {
					form.appendChild(formError);
				}

				form.__ltFormErrorNode = formError;
				return formError;
			}

			function clearFormError(form) {
				if (!form || !form.__ltFormErrorNode) {
					return;
				}

				form.__ltFormErrorNode.textContent = '';
				form.__ltFormErrorNode.hidden = true;
				form.__ltFormErrorNode.classList.remove('is-visible');
			}

			function showFormError(form, message) {
				if (!form) {
					return false;
				}

				var formError = ensureFormErrorNode(form);
				if (!formError) {
					return false;
				}

				formError.textContent = message;
				formError.hidden = false;
				formError.classList.add('is-visible');
				return false;
			}

			function getFirstInvalidField(form) {
				if (!form) {
					return null;
				}

				try {
					var invalid = form.querySelector(':invalid');
					if (invalid) {
						return invalid;
					}
				} catch (error) {}

				var elements = form.elements || [];
				for (var index = 0; index < elements.length; index++) {
					var field = elements[index];
					if (!field || field.disabled || typeof field.checkValidity !== 'function') {
						continue;
					}
					if (!field.checkValidity()) {
						return field;
					}
				}

				return null;
			}

			function getInvalidFieldMessage(field) {
				if (!field) {
					return 'Перевірте, будь ласка, дані у формі.';
				}

				var fieldName = String(field.name || '').toLowerCase();
				if (field.tagName === 'SELECT' || fieldName === 'comment' || fieldName === 'quantity') {
					return 'Оберіть, будь ласка, потрібний варіант.';
				}

				if (field.validity && field.validity.valueMissing) {
					return 'Заповніть, будь ласка, поле.';
				}

				if (typeof field.validationMessage === 'string' && field.validationMessage !== '') {
					return field.validationMessage;
				}

				return 'Перевірте, будь ласка, дані у формі.';
			}

			function syncNameField(field) {
				if (!field) {
					return '';
				}

				var nextValue = normalizeLeadName(field.value);
				if (field.value !== nextValue) {
					field.value = nextValue;
				}

				clearCustomValidity(field);

				return nextValue;
			}

			function digitsOnly(value) {
				return String(value || '').replace(/\D+/g, '');
			}

			function extractUaSubscriberDigits(value) {
				var digits = digitsOnly(value);
				if (digits === '') {
					return '';
				}

				if (digits.indexOf('380') === 0) {
					digits = digits.slice(3);
				} else if (digits.indexOf('80') === 0) {
					digits = digits.slice(1);
				} else if (digits.indexOf('38') === 0) {
					digits = digits.slice(2);
				} else if (digits.charAt(0) === '0') {
					digits = digits.slice(1);
				}

				return digits.slice(0, 9);
			}

			function formatUaPhoneInput(value) {
				var digits = digitsOnly(value);
				if (digits === '') {
					return '';
				}

				var subscriber = extractUaSubscriberDigits(value);
				var formatted = '+(380)';

				if (subscriber === '') {
					return formatted + ' ';
				}

				formatted += ' ' + subscriber.slice(0, 2);
				if (subscriber.length > 2) {
					formatted += '-' + subscriber.slice(2, 5);
				}
				if (subscriber.length > 5) {
					formatted += '-' + subscriber.slice(5, 7);
				}
				if (subscriber.length > 7) {
					formatted += '-' + subscriber.slice(7, 9);
				}

				return formatted;
			}

			function normalizeValidUaPhone(value) {
				var subscriber = extractUaSubscriberDigits(value);
				if (subscriber.length === 9) {
					return '380' + subscriber;
				}
				return '';
			}

			function syncPhoneField(field) {
				if (!field) {
					return '';
				}

				var nextValue = formatUaPhoneInput(field.value);
				if (field.value !== nextValue) {
					field.value = nextValue;
				}

				var normalized = normalizeValidUaPhone(field.value);
				clearCustomValidity(field);

				return normalized;
			}

			function getFormPhoneFields(form) {
				return Array.prototype.slice.call(form.querySelectorAll(
					'input[name="phone"], input[name="Phone"], input[name="mobile"], input[name="Mobile"]'));
			}

			function getFormNameFields(form) {
				return Array.prototype.slice.call(form.querySelectorAll(
					'input[name="name"], input[name="Name"], input[name="fio"], input[name="FIO"], input[name="customer_name"], input[name="bayer_name"]'
					));
			}

			function getPrimaryNameField(form) {
				var fields = getFormNameFields(form);
				for (var index = 0; index < fields.length; index++) {
					if (fields[index].type !== 'hidden') {
						return fields[index];
					}
				}
				return null;
			}

			function getPrimaryPhoneField(form) {
				var fields = getFormPhoneFields(form);
				for (var index = 0; index < fields.length; index++) {
					if (fields[index].type !== 'hidden') {
						return fields[index];
					}
				}
				return null;
			}

			function getFieldWrapper(field) {
				if (!field || typeof field.closest !== 'function') {
					return null;
				}

				return field.closest('.order__field, .order-field, .inp-wrap');
			}

			function cleanupBrokenTextNodes(container) {
				if (!container || !container.childNodes) {
					return;
				}

				Array.prototype.slice.call(container.childNodes).forEach(function (node) {
					if (node.nodeType !== 3) {
						return;
					}

					var value = String(node.nodeValue || '').trim();
					if (value === '' || /^['"]?>$/.test(value)) {
						node.parentNode.removeChild(node);
					}
				});
			}

			function createRecoveredPhoneField(nameField) {
				var phoneField = nameField ? nameField.cloneNode(false) : document.createElement('input');

				phoneField.type = 'tel';
				phoneField.name = 'phone';
				phoneField.value = '';
				phoneField.required = true;
				phoneField.removeAttribute('id');
				phoneField.removeAttribute('autocapitalize');
				phoneField.removeAttribute('spellcheck');
				phoneField.removeAttribute('autocorrect');
				phoneField.setAttribute('placeholder', phonePlaceholder);
				phoneField.setAttribute('autocomplete', 'tel');
				phoneField.setAttribute('inputmode', 'tel');
				phoneField.setAttribute('maxlength', '19');
				phoneField.setAttribute('minlength', '9');

				return phoneField;
			}

			function getRecoveredPhoneIconGlyph(wrapper, nameWrapper) {
				var iconSources = [wrapper, nameWrapper];
				for (var index = 0; index < iconSources.length; index++) {
					var source = iconSources[index];
					if (!source) {
						continue;
					}

					var sourceIcon = source.querySelector('[class*="icon"]');
					var sourceGlyph = sourceIcon ? String(sourceIcon.textContent || '').trim() : '';
					if (sourceGlyph === '📞' || sourceGlyph === '📱') {
						return sourceGlyph === '👤' ? '📱' : sourceGlyph;
					}
				}

				return wrapper && wrapper.className.indexOf('order__field') !== -1 ? '📞' : '📱';
			}

			function findBrokenPhoneWrapper(form) {
				if (!form) {
					return null;
				}

				var wrappers = form.querySelectorAll('.order__field, .order-field, .inp-wrap');
				for (var index = 0; index < wrappers.length; index++) {
					var wrapper = wrappers[index];
					if (wrapper.querySelector('input, select, textarea')) {
						continue;
					}

					var textContent = String(wrapper.textContent || '').trim();
					if (/[📞📱☎]/.test(textContent) || textContent.indexOf('autocomplete=') !== -1 || textContent.indexOf(
							'>') !== -1) {
						return wrapper;
					}
				}

				return null;
			}

			function repairMissingVisiblePhoneField(form) {
				var visibleNameField = getPrimaryNameField(form);
				if (!visibleNameField || getPrimaryPhoneField(form)) {
					return null;
				}

				var phoneField = createRecoveredPhoneField(visibleNameField);
				var nameWrapper = getFieldWrapper(visibleNameField);
				var brokenWrapper = findBrokenPhoneWrapper(form);

				if (brokenWrapper) {
					var brokenIcon = brokenWrapper.querySelector('[class*="icon"]');
					var iconNode = brokenIcon ? brokenIcon.cloneNode(false) : null;
					if (!iconNode && nameWrapper) {
						var nameIcon = nameWrapper.querySelector('[class*="icon"]');
						iconNode = nameIcon ? nameIcon.cloneNode(false) : null;
					}

					brokenWrapper.textContent = '';
					if (iconNode) {
						iconNode.textContent = getRecoveredPhoneIconGlyph(brokenWrapper, nameWrapper);
						brokenWrapper.appendChild(iconNode);
					}
					brokenWrapper.appendChild(phoneField);
					cleanupBrokenTextNodes(brokenWrapper);
					return phoneField;
				}

				if (nameWrapper && nameWrapper.parentNode) {
					var newWrapper = nameWrapper.cloneNode(false);
					var wrapperIcon = nameWrapper.querySelector('[class*="icon"]');
					if (wrapperIcon) {
						var nextIcon = wrapperIcon.cloneNode(false);
						nextIcon.textContent = getRecoveredPhoneIconGlyph(newWrapper, nameWrapper);
						newWrapper.appendChild(nextIcon);
					}

					newWrapper.appendChild(phoneField);
					if (nameWrapper.nextSibling) {
						nameWrapper.parentNode.insertBefore(newWrapper, nameWrapper.nextSibling);
					} else {
						nameWrapper.parentNode.appendChild(newWrapper);
					}
					cleanupBrokenTextNodes(nameWrapper.parentNode);
					return phoneField;
				}

				cleanupBrokenTextNodes(form);
				if (visibleNameField.nextSibling) {
					form.insertBefore(phoneField, visibleNameField.nextSibling);
				} else {
					form.appendChild(phoneField);
				}

				return phoneField;
			}

			function applyNameValueToForm(form, normalizedName) {
				getFormNameFields(form).forEach(function (field) {
					field.value = normalizedName;
					clearFieldError(field);
				});
			}

			function applyPhoneValueToForm(form, normalizedPhone, displayPhone) {
				getFormPhoneFields(form).forEach(function (field) {
					if (field.type === 'hidden') {
						field.value = normalizedPhone;
					} else {
						field.value = displayPhone;
					}
					clearFieldError(field);
				});
			}

			function trackFacebookPageView() {
				if (pageContext === 'thankyou' || !facebookPageViewEvent || typeof window.fbq !== 'function') {
					return;
				}

				if (window.__LT_FB_PAGEVIEW_TRACKED__ === '1') {
					return;
				}

				window.__LT_FB_PAGEVIEW_TRACKED__ = '1';

				try {
					if (typeof window.__LT_FB_TRACK_EVENT__ === 'function') {
						window.__LT_FB_TRACK_EVENT__(facebookPageViewEvent);
					} else {
						window.fbq('track', facebookPageViewEvent);
					}
				} catch (error) {}
			}

			function trackFacebookPurchase() {
				if (!facebookPurchaseEvent || typeof window.fbq !== 'function') {
					return false;
				}

				if (window.__LT_FB_PURCHASE_TRACKED__ === '1') {
					return true;
				}

				window.__LT_FB_PURCHASE_TRACKED__ = '1';

				try {
					if (typeof window.__LT_FB_TRACK_EVENT__ === 'function') {
						if (window.__LT_FB_TRACK_EVENT__(facebookPurchaseEvent, pixelEventParams)) {
							return true;
						}
					}

					window.fbq('track', facebookPurchaseEvent, pixelEventParams);
					return true;
				} catch (error) {}

				window.__LT_FB_PURCHASE_TRACKED__ = '';
				return false;
			}

			function trackTikTokLead() {
				if (!tiktokLeadEvent || !window.ttq) {
					return;
				}

				if (window.__LT_TIKTOK_LEAD_TRACKED__ === '1') {
					return;
				}

				window.__LT_TIKTOK_LEAD_TRACKED__ = '1';

				try {
					if (typeof window.ttq.track === 'function') {
						window.ttq.track(tiktokLeadEvent, pixelEventParams);
					}
				} catch (error) {
					window.__LT_TIKTOK_LEAD_TRACKED__ = '';
				}
			}

			function trackTikTokPageView() {
				if (pageContext === 'thankyou' || !window.ttq || window.__LT_TIKTOK_PAGE_TRACKED__ === '1') {
					return;
				}

				window.__LT_TIKTOK_PAGE_TRACKED__ = '1';

				try {
					if (typeof window.ttq.page === 'function') {
						window.ttq.page();
					}
				} catch (error) {}
			}

			function trackIndexConversionOnce() {
				if (pageContext === 'thankyou') {
					return false;
				}

				if (window.__LT_INDEX_CONVERSION_TRACKED__ === '1') {
					return false;
				}

				window.__LT_INDEX_CONVERSION_TRACKED__ = '1';
				trackFacebookPageView();
				trackTikTokPageView();
				return true;
			}

			function trackLeadConversionForForm(form) {
				if (form && form.dataset && form.dataset.ltLeadConversionTracked === '1') {
					return false;
				}

				if (form && form.dataset) {
					form.dataset.ltLeadConversionTracked = '1';
				}

				return trackIndexConversionOnce();
			}

			function trackThankYouConversion(trackId) {
				var shouldTrack = true;
				var storageKey = 'lt-thankyou-conversion:' + String(trackId || window.location.pathname || 'default');

				if (trackId) {
					try {
						shouldTrack = window.sessionStorage.getItem(storageKey) !== '1';
						if (shouldTrack) {
							window.sessionStorage.setItem(storageKey, '1');
						}
					} catch (error) {}
				}

				if (!shouldTrack) {
					return false;
				}

				trackFacebookPurchase();
				trackTikTokLead();
				return true;
			}

			function isLidgateExpected() {
				return typeof window.__LIDMODE_FROM_CONFIG__ !== 'undefined' ||
					typeof window.__LIDMODE_ALLOW_REMOTE__ !== 'undefined';
			}

			function getLidgateMode() {
				var rawMode = '';

				if (typeof window.__LIDMODE_RUNTIME__ !== 'undefined') {
					rawMode = String(window.__LIDMODE_RUNTIME__ || '');
				} else if (typeof window.__LIDMODE_FROM_CONFIG__ !== 'undefined') {
					rawMode = String(window.__LIDMODE_FROM_CONFIG__ || '');
				}

				rawMode = rawMode.toLowerCase();
				if (rawMode === '2' || rawMode === 'off') {
					return 'off';
				}
				if (rawMode === '3' || rawMode === 'random') {
					return 'random';
				}
				if (rawMode === '1' || rawMode === 'on') {
					return 'on';
				}
				return isLidgateExpected() ? 'on' : 'off';
			}

			function shouldDelayTrackingUntilConfirm(form) {
				return isLidgateExpected() &&
					getLidgateMode() !== 'off' &&
					String(form && form.dataset ? form.dataset.lidgateBypass || '' : '') !== '1';
			}

			function focusField(field) {
				if (!field || field.type === 'hidden' || typeof field.focus !== 'function') {
					return;
				}

				field.focus();
			}

			function showFlashError(form) {
				if (!form || !formErrorFlash) {
					return;
				}

				if (/телефон|номер/i.test(formErrorFlash)) {
					var phoneField = getPrimaryPhoneField(form);
					if (phoneField) {
						showFieldError(phoneField, formErrorFlash);
						focusField(phoneField);
						formErrorFlash = '';
						return;
					}
				}

				if (/ім|прізвищ/i.test(formErrorFlash)) {
					var nameField = getPrimaryNameField(form);
					if (nameField) {
						showFieldError(nameField, formErrorFlash);
						focusField(nameField);
						formErrorFlash = '';
						return;
					}
				}

				showFormError(form, formErrorFlash);
				formErrorFlash = '';
			}

			function neutralizeLegacyInlineSubmit(form) {
				if (!form || typeof form.getAttribute !== 'function') {
					return;
				}

				var onsubmitValue = String(form.getAttribute('onsubmit') || '');
				if (onsubmitValue === '') {
					return;
				}

				if (/validateOrderForm\s*\(/.test(onsubmitValue)) {
					return;
				}

				if (/alert\s*\(/.test(onsubmitValue)) {
					form.removeAttribute('onsubmit');
				}
			}

			function attachGenericField(field) {
				if (!field || field.type === 'hidden' || field.dataset.ltLeadGenericBound === '1') {
					return;
				}

				field.dataset.ltLeadGenericBound = '1';

				function clearInvalidState() {
					clearFieldError(field);
					clearFormError(field.form);
				}

				field.addEventListener('input', clearInvalidState);
				field.addEventListener('change', clearInvalidState);
			}

			function attachPhoneField(field) {
				if (!field || field.type === 'hidden' || field.dataset.ltUaPhoneBound === '1') {
					return;
				}

				field.dataset.ltUaPhoneBound = '1';
				field.setAttribute('inputmode', 'tel');
				field.setAttribute('maxlength', '19');
				field.setAttribute('placeholder', phonePlaceholder);

				if (!field.getAttribute('autocomplete')) {
					field.setAttribute('autocomplete', 'tel');
				}

				field.addEventListener('focus', function () {
					var nextValue = formatUaPhoneInput(field.value);
					field.value = nextValue !== '' ? nextValue : '+(380) ';
				});

				field.addEventListener('input', function () {
					syncPhoneField(field);
					clearFieldError(field);
					clearFormError(field.form);
				});

				field.addEventListener('blur', function () {
					syncPhoneField(field);
					if (field.value === '+(380) ') {
						field.value = '';
					}
				});

				if (field.value) {
					syncPhoneField(field);
				}
			}

			function attachNameField(field) {
				if (!field || field.type === 'hidden' || field.dataset.ltLeadNameBound === '1') {
					return;
				}

				field.dataset.ltLeadNameBound = '1';
				field.setAttribute('autocapitalize', 'words');

				if (!field.getAttribute('autocomplete')) {
					field.setAttribute('autocomplete', 'name');
				}

				if (field.type !== 'hidden' && shouldPromoteFullNamePlaceholder(field)) {
					field.setAttribute('placeholder', "Ваше ім'я");
				}

				field.addEventListener('input', function () {
					syncNameField(field);
					clearFieldError(field);
					clearFormError(field.form);
				});

				field.addEventListener('blur', function () {
					syncNameField(field);
				});

				if (field.value) {
					syncNameField(field);
				}
			}

			function initPhoneValidation() {
				ensureLeadUiStyles();

				var forms = document.querySelectorAll(
					'form[action="settings/send.php"], form[action$="/settings/send.php"]');
				Array.prototype.forEach.call(forms, function (form) {
					repairMissingVisiblePhoneField(form);
					neutralizeLegacyInlineSubmit(form);
					Array.prototype.slice.call(form.querySelectorAll('input, select, textarea')).forEach(
						attachGenericField);
					getFormNameFields(form).forEach(attachNameField);
					var phoneFields = getFormPhoneFields(form);
					phoneFields.forEach(attachPhoneField);

					showFlashError(form);

					if (form.dataset.ltUaPhoneSubmitBound === '1') {
						return;
					}

					form.dataset.ltUaPhoneSubmitBound = '1';
					form.addEventListener('submit', function (event) {
						clearFormError(form);

						var primaryNameField = getPrimaryNameField(form);
						if (primaryNameField) {
							var normalizedName = syncNameField(primaryNameField);
							if (!isValidLeadName(normalizedName)) {
								event.preventDefault();
								event.stopImmediatePropagation();
								showFieldError(primaryNameField, nameErrorMessage);
								focusField(primaryNameField);
								return;
							}

							applyNameValueToForm(form, normalizedName);
						}

						var primaryField = getPrimaryPhoneField(form);
						if (!primaryField) {
							var invalidWithoutPhone = getFirstInvalidField(form);
							if (invalidWithoutPhone) {
								event.preventDefault();
								event.stopImmediatePropagation();
								showFormError(form, getInvalidFieldMessage(invalidWithoutPhone));
								invalidWithoutPhone.classList.add('lt-field-invalid');
								invalidWithoutPhone.setAttribute('aria-invalid', 'true');
								focusField(invalidWithoutPhone);
								return;
							}

							if (!shouldDelayTrackingUntilConfirm(form)) {
								trackLeadConversionForForm(form);
							}
							return;
						}

						var normalized = syncPhoneField(primaryField);
						if (normalized === '') {
							event.preventDefault();
							event.stopImmediatePropagation();
							showFieldError(primaryField, phoneErrorMessage);
							focusField(primaryField);
							return;
						}

						applyPhoneValueToForm(form, normalized, formatUaPhoneInput(normalized));

						var invalidField = getFirstInvalidField(form);
						if (invalidField) {
							event.preventDefault();
							event.stopImmediatePropagation();
							showFormError(form, getInvalidFieldMessage(invalidField));
							invalidField.classList.add('lt-field-invalid');
							invalidField.setAttribute('aria-invalid', 'true');
							focusField(invalidField);
							return;
						}

						if (!shouldDelayTrackingUntilConfirm(form)) {
							trackLeadConversionForForm(form);
						}
					}, true);
				});

				if (pageContext !== 'thankyou') {
					setTimeout(trackIndexConversionOnce, 650);
				}

				window.__LT_TRACK_LEAD_CONVERSION__ = trackLeadConversionForForm;
				window.__LT_TRACK_THANKYOU_CONVERSION__ = trackThankYouConversion;
				window.__LT_FB_PAGEVIEW_EVENT__ = facebookPageViewEvent;
				window.__LT_FB_CONVERSION_EVENT__ = facebookPurchaseEvent;
				window.__LT_TIKTOK_CONVERSION_EVENT__ = tiktokLeadEvent;
				window.__LT_FB_PURCHASE_EVENT__ = facebookPurchaseEvent;
				window.__LT_TIKTOK_LEAD_EVENT__ = tiktokLeadEvent;
				window.__LT_PAGE_CONTEXT__ = pageContext;
				window.__LT_SHOW_LEAD_ERROR__ = showFieldError;
				window.__LT_CLEAR_LEAD_ERROR__ = clearFieldError;
				window.__LT_SHOW_FORM_ERROR__ = showFormError;
				window.__LT_CLEAR_FORM_ERROR__ = clearFormError;
				window.__LT_LEAD_CONTRACT__ = {
					normalizeLeadName: normalizeLeadName,
					isValidLeadName: isValidLeadName,
					formatPhone: formatUaPhoneInput,
					normalizePhone: normalizeValidUaPhone,
					syncNameField: syncNameField,
					syncPhoneField: syncPhoneField,
					getPrimaryNameField: getPrimaryNameField,
					getPrimaryPhoneField: getPrimaryPhoneField,
					applyNameValueToForm: applyNameValueToForm,
					applyPhoneValueToForm: applyPhoneValueToForm,
					showFieldError: showFieldError,
					clearFieldError: clearFieldError,
					showFormError: showFormError,
					clearFormError: clearFormError,
					nameErrorMessage: nameErrorMessage,
					phoneErrorMessage: phoneErrorMessage
				};
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', initPhoneValidation, {
					once: true
				});
			} else {
				initPhoneValidation();
			}
		})();
	</script>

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