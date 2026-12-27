<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$builder = new JsonBuilder(dirname(__DIR__, 2));

header('Content-Type: text/html; charset=UTF-8');
echo $builder->renderAdmin();
