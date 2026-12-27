<?php

declare(strict_types=1);

namespace Wpdew\JsonBuilder;

use RuntimeException;
use Throwable;

class JsonBuilder
{
    private const SESSION_AUTH_KEY = 'json_builder_authenticated';

    private string $baseDir;
    private string $landingDir;
    private string $adminTemplatePath;
    private string $adminLogin;
    private string $adminPassword;
    private string $packageRoot;
    private string $previewLandingDir;

    public function __construct(
        string $baseDir,
        string $adminLogin = 'admin',
        string $adminPassword = 'admin12345',
        ?string $adminTemplatePath = null,
        ?string $landingDir = null,
        ?string $previewLandingDir = null
    ) {
        $this->baseDir = rtrim($baseDir, '/');
        $this->packageRoot = dirname(__DIR__);
        $this->adminLogin = $adminLogin;
        $this->adminPassword = $adminPassword;
        $this->adminTemplatePath = $adminTemplatePath ?? $this->resolveAdminTemplatePath();
        $this->landingDir = $landingDir ?? $this->baseDir . '/public/landing';
        $this->previewLandingDir = $previewLandingDir ?? $this->landingDir;
    }

    public function renderAdmin(): string
    {
        if (!is_file($this->adminTemplatePath)) {
            throw new RuntimeException('Admin template not found: ' . $this->adminTemplatePath);
        }

        $html = file_get_contents($this->adminTemplatePath);
        if ($html === false) {
            throw new RuntimeException('Admin template not found: ' . $this->adminTemplatePath);
        }

        return $html;
    }

    public function handleApi(array $server, array $get, string $rawInput, array &$session): array
    {
        $action = isset($get['action']) ? (string) $get['action'] : '';

        if ($action === 'check_auth') {
            return ['authenticated' => $this->isAuthenticated($session)];
        }

        if ($action === 'login') {
            return $this->login($rawInput, $session);
        }

        if ($action === 'logout') {
            return $this->logout($session);
        }

        if (!$this->isAuthenticated($session)) {
            return ['success' => false, 'message' => 'Неавторизований доступ'];
        }

        if ($action === 'save_json') {
            return $this->saveJson($rawInput);
        }

        if ($action === 'upload_ftp') {
            return $this->uploadFtp($rawInput);
        }

        return ['success' => false, 'message' => 'Невідома дія'];
    }

    private function login(string $rawInput, array &$session): array
    {
        $data = json_decode($rawInput, true);
        if (!is_array($data)) {
            return ['success' => false, 'message' => 'Некоректний JSON'];
        }

        $login = isset($data['login']) ? (string) $data['login'] : '';
        $password = isset($data['password']) ? (string) $data['password'] : '';

        if (!hash_equals($this->adminLogin, $login) || !hash_equals($this->adminPassword, $password)) {
            return ['success' => false, 'message' => 'Невірний логін або пароль'];
        }

        $session[self::SESSION_AUTH_KEY] = true;
        return ['success' => true];
    }

    private function logout(array &$session): array
    {
        unset($session[self::SESSION_AUTH_KEY]);
        return ['success' => true];
    }

    private function isAuthenticated(array $session): bool
    {
        return isset($session[self::SESSION_AUTH_KEY]) && $session[self::SESSION_AUTH_KEY] === true;
    }

    private function saveJson(string $rawInput): array
    {
        if (trim($rawInput) === '') {
            return ['success' => false, 'message' => 'Порожні дані'];
        }

        $decoded = json_decode($rawInput, true);
        if (!is_array($decoded)) {
            return ['success' => false, 'message' => 'Некоректний JSON'];
        }

        $selectedTemplate = trim((string) ($decoded['template'] ?? ''));
        if ($selectedTemplate !== '') {
            try {
                return $this->saveSelectedTemplate($decoded, $selectedTemplate);
            } catch (Throwable $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        $encoded = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        if ($encoded === false) {
            return ['success' => false, 'message' => 'Не вдалося серіалізувати JSON'];
        }

        if (!is_dir($this->landingDir) && !mkdir($this->landingDir, 0755, true) && !is_dir($this->landingDir)) {
            return ['success' => false, 'message' => 'Не вдалося створити директорію landing'];
        }

        $dirs = glob($this->landingDir . '/*', GLOB_ONLYDIR);
        $dirs = is_array($dirs) ? $dirs : [];

        $savedFolders = [];
        $failedFolders = [];

        if ($dirs !== []) {
            foreach ($dirs as $dir) {
                $filePath = $dir . '/data.json';
                $bytes = file_put_contents($filePath, $encoded);
                if ($bytes === false) {
                    $failedFolders[] = basename($dir);
                    continue;
                }
                $savedFolders[] = basename($dir);
            }

            if ($failedFolders !== []) {
                return [
                    'success' => false,
                    'message' => 'Не вдалося зберегти у: ' . implode(', ', $failedFolders),
                ];
            }

            return [
                'success' => true,
                'message' => 'Збережено в: ' . implode(', ', $savedFolders),
            ];
        }

        $file = $this->landingDir . '/data.json';
        $bytes = file_put_contents($file, $encoded);
        if ($bytes === false) {
            return ['success' => false, 'message' => 'Не вдалося зберегти landing/data.json'];
        }

        return ['success' => true, 'message' => 'Збережено в landing/data.json'];
    }

    private function uploadFtp(string $rawInput): array
    {
        if (!function_exists('ftp_connect')) {
            return ['success' => false, 'message' => 'PHP FTP extension is not available'];
        }

        $data = json_decode($rawInput, true);
        if (!is_array($data)) {
            return ['success' => false, 'message' => 'Некоректний JSON'];
        }

        $host = trim((string) ($data['host'] ?? ''));
        $user = trim((string) ($data['user'] ?? ''));
        $pass = (string) ($data['pass'] ?? '');
        $port = (int) ($data['port'] ?? 21);
        $remoteDir = trim((string) ($data['remote_dir'] ?? '/'));
        $template = trim((string) ($data['template'] ?? 'template1'));

        if ($host === '' || $user === '' || $pass === '') {
            return ['success' => false, 'message' => 'Не всі FTP дані вказані'];
        }

        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $template)) {
            return ['success' => false, 'message' => 'Некоректна назва шаблону'];
        }

        $localDir = $this->landingDir . '/' . $template;
        if (!is_dir($localDir)) {
            return ['success' => false, 'message' => "Папку шаблону landing/{$template} не знайдено"];
        }

        $conn = ftp_connect($host, $port, 15);
        if ($conn === false) {
            return ['success' => false, 'message' => "Не вдалося підключитися до FTP сервера {$host}"];
        }

        try {
            if (!ftp_login($conn, $user, $pass)) {
                return ['success' => false, 'message' => 'Невірний FTP логін або пароль'];
            }

            ftp_pasv($conn, true);
            $this->uploadDirRecursive($conn, $localDir, $remoteDir === '' ? '/' : $remoteDir);

            return [
                'success' => true,
                'message' => "Шаблон {$template} успішно вивантажено на FTP!",
            ];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Помилка вивантаження: ' . $e->getMessage()];
        } finally {
            ftp_close($conn);
        }
    }

    /**
     * @param resource $conn
     */
    private function uploadDirRecursive($conn, string $localPath, string $remotePath): void
    {
        if ($remotePath === '') {
            $remotePath = '/';
        }

        ftp_mkdir($conn, $remotePath);

        $files = scandir($localPath);
        if ($files === false) {
            throw new RuntimeException('Не вдалося прочитати локальну директорію: ' . $localPath);
        }

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $localFilePath = $localPath . '/' . $file;
            $remoteFilePath = rtrim($remotePath, '/') . '/' . $file;

            if (is_dir($localFilePath)) {
                $this->uploadDirRecursive($conn, $localFilePath, $remoteFilePath);
                continue;
            }

            $ok = ftp_put($conn, $remoteFilePath, $localFilePath, FTP_BINARY);
            if ($ok === false) {
                throw new RuntimeException('Помилка завантаження файлу: ' . $localFilePath);
            }
        }
    }

    private function resolveAdminTemplatePath(): string
    {
        $baseTemplate = $this->baseDir . '/resources/admin.html';
        if (is_file($baseTemplate)) {
            return $baseTemplate;
        }

        return $this->packageRoot . '/resources/admin.html';
    }

    private function saveSelectedTemplate(array $payload, string $template): array
    {
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $template)) {
            return ['success' => false, 'message' => 'Некоректна назва шаблону'];
        }

        $targetTemplateDir = $this->landingDir . '/' . $template;
        $sourceTemplateDir = $this->previewLandingDir . '/' . $template;

        if (!is_dir($this->landingDir) && !mkdir($this->landingDir, 0755, true) && !is_dir($this->landingDir)) {
            return ['success' => false, 'message' => 'Не вдалося створити директорію landing'];
        }

        if (is_dir($sourceTemplateDir)) {
            $sourceReal = realpath($sourceTemplateDir);
            $targetReal = is_dir($targetTemplateDir) ? realpath($targetTemplateDir) : false;
            if ($sourceReal !== false && $sourceReal !== $targetReal) {
                $this->copyDirectoryRecursive($sourceTemplateDir, $targetTemplateDir);
            }
        } elseif (!is_dir($targetTemplateDir)) {
            return ['success' => false, 'message' => "Шаблон {$template} не знайдено в constructor/landing"];
        }

        unset($payload['template']);
        $payload = $this->materializeImages($payload, $targetTemplateDir . '/uploads');

        $encoded = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        if ($encoded === false) {
            return ['success' => false, 'message' => 'Не вдалося серіалізувати JSON'];
        }

        $bytes = file_put_contents($targetTemplateDir . '/data.json', $encoded);
        if ($bytes === false) {
            return ['success' => false, 'message' => "Не вдалося зберегти landing/{$template}/data.json"];
        }

        return [
            'success' => true,
            'message' => "Збережено шаблон {$template} в landing/{$template}",
        ];
    }

    private function copyDirectoryRecursive(string $source, string $destination): void
    {
        if (!is_dir($destination) && !mkdir($destination, 0755, true) && !is_dir($destination)) {
            throw new RuntimeException('Не вдалося створити директорію: ' . $destination);
        }

        $items = scandir($source);
        if ($items === false) {
            throw new RuntimeException('Не вдалося прочитати директорію: ' . $source);
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $sourcePath = $source . '/' . $item;
            $destinationPath = $destination . '/' . $item;

            if (is_dir($sourcePath)) {
                $this->copyDirectoryRecursive($sourcePath, $destinationPath);
                continue;
            }

            if (!copy($sourcePath, $destinationPath)) {
                throw new RuntimeException('Не вдалося скопіювати файл: ' . $sourcePath);
            }
        }
    }

    private function materializeImages(array $payload, string $uploadsDir): array
    {
        if (!is_dir($uploadsDir) && !mkdir($uploadsDir, 0755, true) && !is_dir($uploadsDir)) {
            throw new RuntimeException('Не вдалося створити директорію uploads');
        }

        if (isset($payload['priceData']) && is_array($payload['priceData'])) {
            $img = isset($payload['priceData']['img']) ? (string) $payload['priceData']['img'] : '';
            $payload['priceData']['img'] = $this->persistDataUriImage($img, $uploadsDir, 'product');
        }

        if (isset($payload['reviews']) && is_array($payload['reviews'])) {
            foreach ($payload['reviews'] as $index => $review) {
                if (!is_array($review)) {
                    continue;
                }

                $img = isset($review['img']) ? (string) $review['img'] : '';
                $payload['reviews'][$index]['img'] = $this->persistDataUriImage($img, $uploadsDir, 'review-' . ($index + 1));
            }
        }

        return $payload;
    }

    private function persistDataUriImage(string $value, string $uploadsDir, string $namePrefix): string
    {
        if (!str_starts_with($value, 'data:image/')) {
            return $value;
        }

        if (!preg_match('#^data:image/([a-zA-Z0-9.+-]+);base64,(.+)$#', $value, $matches)) {
            return $value;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false) {
            return $value;
        }

        $extension = $this->resolveImageExtension($matches[1]);
        $fileName = $namePrefix . '-' . substr(sha1($binary), 0, 12) . '.' . $extension;
        $path = $uploadsDir . '/' . $fileName;

        if (file_put_contents($path, $binary) === false) {
            throw new RuntimeException('Не вдалося зберегти фото: ' . $fileName);
        }

        return 'uploads/' . $fileName;
    }

    private function resolveImageExtension(string $mimeTail): string
    {
        $normalized = strtolower($mimeTail);

        if ($normalized === 'jpeg' || $normalized === 'jpg' || $normalized === 'pjpeg') {
            return 'jpg';
        }
        if ($normalized === 'png') {
            return 'png';
        }
        if ($normalized === 'webp') {
            return 'webp';
        }
        if ($normalized === 'gif') {
            return 'gif';
        }
        if ($normalized === 'svg+xml') {
            return 'svg';
        }

        return 'bin';
    }
}
