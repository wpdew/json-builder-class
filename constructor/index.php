<?php

declare(strict_types=1);

function resolveAutoloadPath(string $constructorDir): string
{
    $paths = [
        dirname($constructorDir) . '/vendor/autoload.php',
        $constructorDir . '/vendor/autoload.php',
    ];

    foreach ($paths as $path) {
        if (is_file($path)) {
            return $path;
        }
    }

    throw new RuntimeException('Cannot find vendor/autoload.php near constructor directory');
}

$constructorDir = __DIR__;
require resolveAutoloadPath($constructorDir);

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$projectRoot = is_dir(dirname($constructorDir) . '/vendor') ? dirname($constructorDir) : $constructorDir;
$landingDir = is_dir($projectRoot . '/landing') ? $projectRoot . '/landing' : $constructorDir . '/landing';

$packageDir = dirname((new ReflectionClass(JsonBuilder::class))->getFileName(), 2);
$builder = new JsonBuilder(
    $projectRoot,
    'admin',
    'admin12345',
    $packageDir . '/resources/admin.html',
    $landingDir,
    $constructorDir . '/landing',
    $projectRoot . '/vendor/wpdew/order'
);

header('Content-Type: text/html; charset=UTF-8');
echo $builder->renderAdmin();
