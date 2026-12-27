<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$builder = new JsonBuilder(dirname(__DIR__, 2));
$result = $builder->handleApi($_SERVER, $_GET, (string) file_get_contents('php://input'), $_SESSION);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
