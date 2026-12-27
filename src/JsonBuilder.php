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

    public function __construct(
        string $baseDir,
        string $adminLogin = 'admin',
        string $adminPassword = 'admin12345',
        ?string $adminTemplatePath = null,
        ?string $landingDir = null
    ) {
        $this->baseDir = rtrim($baseDir, '/');
        $this->packageRoot = dirname(__DIR__);
        $this->adminLogin = $adminLogin;
        $this->adminPassword = $adminPassword;
        $this->adminTemplatePath = $adminTemplatePath ?? $this->resolveAdminTemplatePath();
        $this->landingDir = $landingDir ?? $this->baseDir . '/public/landing';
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
                $bytes = file_put_contents($filePath, $rawInput);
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
        $bytes = file_put_contents($file, $rawInput);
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
}
