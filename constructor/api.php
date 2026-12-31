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
try {
    $autoloadPath = resolveAutoloadPath($constructorDir);
    require $autoloadPath;
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => false,
        'authenticated' => false,
        'message' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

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

$action = isset($_GET['action']) ? (string) $_GET['action'] : '';
if ($action === 'export_landing') {
    $export = $builder->createLandingArchive($_GET, $_SESSION);

    if (!($export['success'] ?? false)) {
        http_response_code(400);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($export, JSON_UNESCAPED_UNICODE);
        exit;
    }

    $filePath = (string) ($export['file'] ?? '');
    $fileName = basename((string) ($export['filename'] ?? 'landing.zip'));
    $mime = (string) ($export['mime'] ?? 'application/octet-stream');

    if (!is_file($filePath)) {
        http_response_code(500);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'message' => 'Не вдалося знайти підготовлений архів',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $size = filesize($filePath);
    if ($size === false) {
        $size = 0;
    }

    header('Content-Type: ' . $mime);
    header('Content-Disposition: attachment; filename="' . str_replace('"', '', $fileName) . '"');
    header('Content-Length: ' . $size);
    header('Cache-Control: no-store, no-cache, must-revalidate');

    readfile($filePath);
    unlink($filePath);
    exit;
}

$result = $builder->handleApi($_SERVER, $_GET, (string) file_get_contents('php://input'), $_SESSION);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
