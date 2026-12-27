<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$packageDir = dirname((new ReflectionClass(JsonBuilder::class))->getFileName(), 2);
$builder = new JsonBuilder(
    dirname(__DIR__),
    'admin',
    'admin12345',
    $packageDir . '/resources/admin.html',
    dirname(__DIR__) . '/landing',
    __DIR__ . '/landing',
    dirname(__DIR__) . '/vendor/wpdew/order'
);

header('Content-Type: text/html; charset=UTF-8');
echo $builder->renderAdmin();
