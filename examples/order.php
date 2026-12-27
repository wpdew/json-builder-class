<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Wpdew\Order\Razom\Razom;

session_start();

if (!class_exists(Razom::class)) {
    http_response_code(500);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'status' => 'error',
        'message' => 'Package wpdew/order is not installed.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['utms']) || !is_array($_SESSION['utms'])) {
    $_SESSION['utms'] = [];
}

$utmParams = ['utm_source', 'utm_medium', 'utm_term', 'utm_content', 'utm_campaign'];
foreach ($utmParams as $utm) {
    if (isset($_GET[$utm])) {
        $_SESSION['utms'][$utm] = (string) $_GET[$utm];
    }
}

$razom = new Razom(dirname(__DIR__) . '/storage/razom-data');
$result = $razom->processOrder($_POST, $_SERVER, $_SESSION);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
