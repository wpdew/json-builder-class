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
$price_old = '1598'; // Дефолтні значення, якщо файл порожній
$price_new = '799';
$product_name = 'SmokeOff';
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

// Ваша оригінальна математика динамічних цін
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new2 = round($price_new - ($price_new*0.05)); // -5%
$price_new3 = round($price_new - ($price_new*0.1)); // -10%
$price_new4 = round($price_new - ($price_new*0.15)); // -15%
$price_new3 = round($price_new * 2) / 3; // 1+1=3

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
    <meta name="viewport" content="width=480">
    <title><?= htmlspecialchars($product_name); ?> – <?= htmlspecialchars($title ?? ''); ?></title>
    <meta name="description"
        content="<?= htmlspecialchars($subtitle ?? ''); ?>">

    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/GothamPro.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">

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
    <div class="main_wrapper">

        <section class="offer_section">
            <h1 class="main_title1"><?= htmlspecialchars($subtitle ?? ''); ?></h1>
            <h2 class="main_title"><?= htmlspecialchars($title ?? ''); ?></h2>

            <div class="info_block">
                <?php if(!empty($json_data['priceData']['img'])): ?>
                    <img style="width: 100%;" src="<?= $json_data['priceData']['img']; ?>" alt="<?=$product_name; ?>">
                <?php else: ?>
                    <img style="width: 100%;" src="images/noimage.webp" alt="<?=$product_name; ?>">
                <?php endif; ?>
            </div>

            <div class="prod_count"><span><b>15</b> шт.</span> залишилося по акції!</div>

            <div class="timer">
                <p>Акція закінчиться через:</p>
                <div class="timer_container">
                    <div class="timer_block">
                        <div class="count hours"></div>
                        <div class="text">Годин</div>
                    </div>
                    <div class="timer_block">
                        <div class="count minutes"></div>
                        <div class="text">Хвилин</div>
                    </div>
                    <div class="timer_block">
                        <div class="count seconds"></div>
                        <div class="text">Секунд</div>
                    </div>
                </div>
            </div>

            <div class="price clearfix">
                <div class="old">Звичайна ціна:<p><span><?= $price_old; ?></span><small>грн</small></p></div>
                <div class="new">Ціна по акції:<p><span><?= $price_new; ?></span><small>грн</small></p></div>
            </div>

            <a href="#order2" class="button-m">Замовити зі знижкою</a>
        </section>

        
        <section class="sect4">
            <?php if(!empty($blocks)): ?>
                <?php foreach($blocks as $block): ?>
                    <div class="dynamic-json-block">
                        <?= $block['content']; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>тут контент (дефолтний)</p>
            <?php endif; ?>
        </section>

        <a href="#order2" class="button-m">Замовити зі знижкою</a>
		<br>    
        <section class="sect7">
            <h2 class="title">Що кажуть <span>наші клієнти</span></h2>
            <div class="reviews_info clearfix">
				<div class="reviews_like"></div>
                <div class="text">
                    <b>1 842 позитивних відгуків</b>
                    <p>Загальна оцінка: <span>4.9</span></p>
                </div>
            </div>

            <div class="reviews">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <?php if(!empty($reviews)): ?>
                            <?php foreach($reviews as $review): ?>
                                <div class="rev_item swiper-slide">
                                    <p>
                                        <?php if(!empty($review['img'])): ?>
                                            <img src="<?= $review['img']; ?>" alt="ava" class="rev_avatar_img">
                                        <?php else: ?>
                                            <span class="rev_avatar_placeholder"></span>
                                        <?php endif; ?>
                                    </p>
                                    <p><b><?= htmlspecialchars($review['name']); ?></b></p>
                                    <p><?= htmlspecialchars($review['text']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            
                        <?php endif; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </section>

        <section class="sect8">
            <h2 class="title">Як замовити <span>Доставка та оплата</span></h2>
            <ul class="order_list">
                <li><p><b>Швидка доставка</b> Новою Поштою 1–3 дні по всій Україні.</p></li>
                <li><p><b>Оплата при отриманні</b> Жодних ризиків — платите після огляду.</p></li>
                <li><p><b>Гарантія якості</b> Оригінальний продукт, перевірений часом.</p></li>
            </ul>
        </section>

        <section class="offer_section">
            <h1 class="main_title1"><?= htmlspecialchars($subtitle ?? ''); ?></h1>
            <h2 class="main_title"><?= htmlspecialchars($title ?? ''); ?></h2>

            <div class="info_block">
                <?php if(!empty($json_data['priceData']['img'])): ?>
                    <img style="width: 100%;" src="<?= $json_data['priceData']['img']; ?>" alt="<?=$product_name; ?>">
                <?php else: ?>
                    <img style="width: 100%;" src="images/noimage.webp" alt="<?=$product_name; ?>">
                <?php endif; ?>
            </div>

            <div class="prod_count"><span><b>15</b> шт.</span> залишилося по акції!</div>

            <div class="timer">
                <p>Акція закінчиться через:</p>
                <div class="timer_container">
                    <div class="timer_block"><div class="count hours"></div><div class="text">Годин</div></div>
                    <div class="timer_block"><div class="count minutes"></div><div class="text">Хвилин</div></div>
                    <div class="timer_block"><div class="count seconds"></div><div class="text">Секунд</div></div>
                </div>
            </div>

            <div class="price clearfix">
                <div class="old">Звичайна ціна:<p><span><?= $price_old; ?></span><small>грн</small></p></div>
                <div class="new">Ціна по акції:<p><span><?= $price_new; ?></span><small>грн</small></p></div>
            </div>
            
            <div class="promo-1p1">
                <h3>АКЦІЯ 1+1=3!</h3>
                <p>Купуй 2 та отримуй ще 1 у подарунок!</p>
            </div>

            <form id="order2" class="main-order-form main_form" action="order.php" method="post">
                <select name="comment" class="form-control form-select mb-3" required="">
                    <option value="" selected="" disabled="">Оберіть кількість</option>
                    <option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?>грн</option>
                    <option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">1+1=3 шт - <?= round($price_new3 * 3); ?>грн</option>
                </select>
                <input type="text" name="name" placeholder="Введіть ваше ім'я" required="">
                <input type="tel" name="phone" placeholder="Введіть ваш телефон" required="">
                <input type="hidden" name="product" id="hiddenProduct" value="<?= htmlspecialchars($product_name); ?>" />
                <input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" />
                <input type="hidden" name="product_price" id="product_price" value="<?= $price_new; ?>" />
                <input type="hidden" name="fbp" id="fbp" value="<?= $fbp; ?>" />
                <input type="hidden" name="count" value="1"/>
                <input type="hidden" name="payment" value="4"/>
                <input type="hidden" name="delivery" value="1"/>
                <input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>">
                <input type="hidden" name="type" value="offer">
                <button class="button-m">Замовити зі знижкою</button>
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
        </section>

        <footer class="footer_section">
            <p style="text-align: center; font-weight: bold;">
                Україна, 65031, Одеська обл.,<br> місто Одеса, вул.Грушевського Михайла
            </p>
            <br>
            <p style="margin: 0; padding: 0;"><a style="text-decoration: none;color: black;" href="politics.html" target="_blank">Політика конфіденційності</a></p>
            <p style="margin: 0; padding: 0;"><a style="text-decoration: none;color: black;" href="oferta.html" target="_blank">Договір оферти</a></p>
            <p style="margin: 0; padding: 0;"><a style="text-decoration: none;color: black;" href="conditions.html" target="_blank">Умови гарантії та повернення</a></p>
            <br>
        </footer>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>    
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/maskedinput.js"></script>
    <script src="js/main.js"></script>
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