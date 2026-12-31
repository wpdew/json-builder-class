<?php

declare(strict_types=1);

function resolveAutoloadPath(string $constructorDir): string
{
    $currentDir = rtrim($constructorDir, '/');

    for ($i = 0; $i < 8; $i++) {
        $autoloadPath = $currentDir . '/vendor/autoload.php';
        if (is_file($autoloadPath)) {
            return $autoloadPath;
        }

        $parentDir = dirname($currentDir);
        if ($parentDir === $currentDir) {
            break;
        }

        $currentDir = $parentDir;
    }

    throw new RuntimeException('Cannot find vendor/autoload.php near constructor directory');
}

$constructorDir = __DIR__;
$autoloadPath = resolveAutoloadPath($constructorDir);
require $autoloadPath;

use Wpdew\JsonBuilder\JsonBuilder;

session_start();

$projectRoot = dirname(dirname($autoloadPath));
$workspaceRoot = dirname($constructorDir);
$landingDir = $workspaceRoot . '/landing';
$orderPackageDir = is_dir($projectRoot . '/vendor/wpdew/order')
    ? $projectRoot . '/vendor/wpdew/order'
    : $workspaceRoot . '/vendor/wpdew/order';

$packageDir = dirname((new ReflectionClass(JsonBuilder::class))->getFileName(), 2);
$builder = new JsonBuilder(
    $projectRoot,
    'admin',
    'admin12345',
    $packageDir . '/resources/admin.html', 
    $landingDir,
    $constructorDir . '/landing',
    $orderPackageDir
);

header('Content-Type: text/html; charset=UTF-8');
echo $builder->renderAdmin();
