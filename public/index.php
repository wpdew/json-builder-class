<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$builder = new JsonBuilder(dirname(__DIR__));

header('Content-Type: text/html; charset=UTF-8');
echo $builder->renderAdmin(); 
