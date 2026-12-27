# wpdew/json-builder-class

Окремий пакет конструктора JSON-лендінгів (frontend + backend API) на базі `reakt_konstruktor`.

## Що входить

- React-адмінка конструктора (з `resources/admin.html`)
- API для:
  - авторизації (`check_auth`, `login`, `logout`)
  - збереження вибраного шаблону у `landing/<template>`
  - FTP-вивантаження вибраного шаблону
- Шаблони превʼю в [constructor/landing/](/Users/aleks/WORK_PROJECT/GITHUB/json-builder-class/constructor/landing)

## Встановлення

```bash
composer install
```

## Локальний запуск

```bash
php -S 127.0.0.1:8090
```

Відкрити:

- `http://127.0.0.1:8090/constructor/index.php` — адмінка
- `http://127.0.0.1:8090/constructor/api.php?action=check_auth` — API

## Облікові дані за замовчуванням

- login: `admin`
- password: `admin12345`

## Використання класу

```php
use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$builder = new JsonBuilder(
    __DIR__,            // baseDir
    'admin',            // login
    'admin12345'        // password
);

$result = $builder->handleApi($_SERVER, $_GET, (string) file_get_contents('php://input'), $_SESSION);
```

## Як встановити разом з `wpdew/order`

Якщо `json-builder-class` локально (сусідня папка), у вашому бойовому проекті додайте:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "../json-builder-class",
      "options": {
        "symlink": true
      }
    }
  ],
  "require": {
    "wpdew/order": "^1.0",
    "wpdew/json-builder-class": "*"
  }
}
```

Потім:

```bash
composer update
```

### Швидкий варіант: одразу 2 пакети однією командою

У вашому проекті виконайте:

```bash
composer require wpdew/order wpdew/json-builder-class
```

Після цього обидва класи будуть доступні через автозавантаження Composer:

- `Wpdew\JsonBuilder\JsonBuilder`
- `Wpdew\Order\Razom\Razom`

### Мінімальний запуск обох класів

1. Створіть сторінку конструктора, наприклад `constructor/index.php`:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$packageDir = dirname((new ReflectionClass(JsonBuilder::class))->getFileName(), 2);
$builder = new JsonBuilder(
    __DIR__ . '/..',
    'admin',
    'admin12345',
    $packageDir . '/resources/admin.html',
    __DIR__ . '/../landing'
);
echo $builder->renderAdmin();
```

2. Створіть endpoint замовлень, наприклад `order.php`:

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use Wpdew\Order\Razom\Razom;

session_start();

$razom = new Razom(__DIR__ . '/storage/razom-data');
$result = $razom->processOrder($_POST, $_SERVER, $_SESSION);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
```

3. Запуск локально:

```bash
php -S 127.0.0.1:8090
```

Відкрийте:

- `http://127.0.0.1:8090/constructor/index.php`
- `http://127.0.0.1:8090/order.php`

## Як зв’язати з `wpdew/order` в одному проекті

Рекомендований сценарій:

- `json-builder-class` — адмінка + JSON-конструктор шаблонів
- `wpdew/order` — прийом та відправка замовлень у CRM/канали

Приклад ініціалізації обох класів:

```php
use Wpdew\JsonBuilder\JsonBuilder;
use Wpdew\Order\Razom\Razom;

session_start();

$packageDir = dirname((new ReflectionClass(JsonBuilder::class))->getFileName(), 2);
$builder = new JsonBuilder(
    __DIR__,
    'admin',
    'admin12345',
    $packageDir . '/resources/admin.html',
    __DIR__ . '/landing'
);
$razom = new Razom(__DIR__ . '/storage/razom-data');
```

Типова схема роутів:

- `/constructor/index.php` -> `JsonBuilder::renderAdmin()` + `constructor/api.php`
- `/constructor/api.php` -> API конструктора (`save_json`, `upload_ftp`, `clear_landing`)
- `/order.php` -> `$razom->processOrder($_POST, $_SERVER, $_SESSION)`

Тобто конструктор керує контентом шаблонів, а `wpdew/order` обробляє замовлення окремим endpoint.

### Режим `constructor/landing` + `landing`

Для вашого сценарію:

- `constructor/landing` — прев’ю-джерело шаблонів у конструкторі
- `landing` — бойова папка, куди зберігається тільки обраний шаблон

Якщо `constructor/landing` і `landing` вказують на ту саму фізичну папку, `save_json`
працює без попереднього видалення шаблону (оновлює файли in-place).

При `save_json`:

- копіюється тільки обраний шаблон
- зберігається `landing/<template>/data.json`
- base64-фото з `priceData.img` та `reviews[].img` переносяться у `landing/<template>/uploads/*`
- у PHP-лендінги автоматично додається перевірка/підключення `$razomProducts` + вивід і обробка `upsells` (як у прикладі `wpdew/order/examples/index.php`)
- автоматично додаються `landing/<template>/order.php` та `landing/<template>/admin.php`
  (беруться з `wpdew/order/examples`, тому адмінка виглядає як у класі `wpdew/order`)
- автоматично додається локальний runtime `landing/<template>/_wpdew_order/*` (класи `wpdew/order` для роботи без Composer на хостингу)

У адмінці доступні кнопки:

- `👁️ Предпросмотр landing` — відкриває збережений `landing/<template>`
- `🗑️ Очистка landing` — очищає збережений `landing/<template>`
- FTP-вивантаження бере файли саме з `landing/<template>` (збереженої копії)

## Робоча структура (без examples)

- `constructor/index.php` — сторінка конструктора
- `constructor/api.php` — API конструктора
- `constructor/landing/*` — шаблони превʼю
- `landing/*` — збережені/готові до FTP шаблони

`constructor/index.php` і `constructor/api.php` автоматично шукають `vendor/autoload.php`
у поточній директорії `constructor` і вище по батьківських директоріях
(підходить для класичної структури і для винесеного демо-проекту).
