<?php

declare(strict_types=1);

namespace Wpdew\JsonBuilder;

use RuntimeException;
use Throwable;
use ZipArchive;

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
    private ?string $orderPackageDir;

    public function __construct(
        string $baseDir,
        string $adminLogin = 'admin',
        string $adminPassword = 'admin12345',
        ?string $adminTemplatePath = null,
        ?string $landingDir = null,
        ?string $previewLandingDir = null,
        ?string $orderPackageDir = null
    ) {
        $this->baseDir = rtrim($baseDir, '/');
        $this->packageRoot = dirname(__DIR__);
        $this->adminLogin = $adminLogin;
        $this->adminPassword = $adminPassword;
        $this->adminTemplatePath = $adminTemplatePath ?? $this->resolveAdminTemplatePath();
        $this->landingDir = $landingDir ?? $this->baseDir . '/public/landing';
        $this->previewLandingDir = $previewLandingDir ?? $this->landingDir;
        $this->orderPackageDir = $orderPackageDir !== null ? rtrim($orderPackageDir, '/') : null;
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

        if ($action === 'load_json') {
            return $this->loadJson($get);
        }

        if ($action === 'upload_ftp') {
            return $this->uploadFtp($rawInput);
        }

        if ($action === 'clear_landing') {
            try {
                return $this->clearLanding($rawInput);
            } catch (Throwable $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Невідома дія'];
    }

    public function createLandingArchive(array $get, array $session): array
    {
        if (!$this->isAuthenticated($session)) {
            return ['success' => false, 'message' => 'Неавторизований доступ'];
        }

        $template = trim((string) ($get['template'] ?? ''));
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $template)) {
            return ['success' => false, 'message' => 'Некоректна назва шаблону'];
        }

        $templateDir = $this->landingDir . '/' . $template;
        if (!is_dir($templateDir)) {
            return [
                'success' => false,
                'message' => "Папку landing/{$template} не знайдено. Спочатку натисніть «Зберегти в landing/»",
            ];
        }

        if (!class_exists(ZipArchive::class)) {
            return ['success' => false, 'message' => 'PHP ZipArchive extension is not available'];
        }

        try {
            $archivePath = $this->buildLandingArchive($template, $templateDir);
        } catch (Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        return [
            'success' => true,
            'file' => $archivePath,
            'filename' => $template . '-landing.zip',
            'mime' => 'application/zip',
        ];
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

    private function loadJson(array $get): array
    {
        $template = trim((string) ($get['template'] ?? ''));
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $template)) {
            return ['success' => false, 'message' => 'Некоректна назва шаблону'];
        }

        $file = $this->previewLandingDir . '/' . $template . '/data.json';
        if (!is_file($file)) {
            $file = $this->landingDir . '/' . $template . '/data.json';
        }

        if (!is_file($file)) {
            return ['success' => true, 'data' => []];
        }

        $decoded = json_decode((string) file_get_contents($file), true);
        if (!is_array($decoded)) {
            return ['success' => false, 'message' => 'data.json містить некоректний JSON'];
        }

        return ['success' => true, 'data' => $decoded];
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
            return [
                'success' => false,
                'message' => "Папку landing/{$template} не знайдено. Спочатку натисніть «Зберегти в landing/»",
            ];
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
        $sourceReal = realpath($sourceTemplateDir);
        $targetReal = realpath($targetTemplateDir);
        $isSameTemplateDir = $sourceReal !== false && $targetReal !== false && $sourceReal === $targetReal;

        if (!is_dir($this->landingDir) && !mkdir($this->landingDir, 0755, true) && !is_dir($this->landingDir)) {
            return ['success' => false, 'message' => 'Не вдалося створити директорію landing'];
        }

        if (is_dir($targetTemplateDir) && !$isSameTemplateDir) {
            $this->deleteDirectoryRecursive($targetTemplateDir);
        }

        if (is_dir($sourceTemplateDir)) {
            if (!$isSameTemplateDir) {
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

        $this->provisionOrderRuntime($targetTemplateDir);
        $this->injectRazomProductsIntegration($targetTemplateDir);

        return [
            'success' => true,
            'message' => "Збережено шаблон {$template} в landing/{$template} (order.php + admin.php + razom upsells додано)",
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

        if (isset($payload['blocks']) && is_array($payload['blocks'])) {
            foreach ($payload['blocks'] as $index => $block) {
                if (!is_array($block)) {
                    continue;
                }

                $content = isset($block['content']) ? (string) $block['content'] : '';
                if ($content === '') {
                    continue;
                }

                $payload['blocks'][$index]['content'] = $this->materializeHtmlInlineImages(
                    $content,
                    $uploadsDir,
                    'block-' . ($index + 1)
                );
            }
        }

        $payload = $this->materializeNestedImages($payload, $uploadsDir);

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

    private function materializeHtmlInlineImages(string $html, string $uploadsDir, string $namePrefix): string
    {
        $counter = 0;
        $replaced = preg_replace_callback(
            '/(src\s*=\s*["\'])(data:image\/[a-zA-Z0-9.+-]+;base64,[^"\']+)(["\'])/i',
            function (array $matches) use ($uploadsDir, $namePrefix, &$counter): string {
                $counter++;
                $savedPath = $this->persistDataUriImage($matches[2], $uploadsDir, $namePrefix . '-' . $counter);
                return $matches[1] . htmlspecialchars($savedPath, ENT_QUOTES, 'UTF-8') . $matches[3];
            },
            $html
        );

        return is_string($replaced) ? $replaced : $html;
    }

    private function materializeNestedImages(array $payload, string $uploadsDir): array
    {
        $counter = 0;

        $walk = function ($value) use (&$walk, $uploadsDir, &$counter) {
            if (is_array($value)) {
                foreach ($value as $key => $item) {
                    $value[$key] = $walk($item);
                }
                return $value;
            }

            if (!is_string($value) || !str_starts_with($value, 'data:image/')) {
                return $value;
            }

            $counter++;
            return $this->persistDataUriImage($value, $uploadsDir, 'template-image-' . $counter);
        };

        return $walk($payload);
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

    private function buildLandingArchive(string $template, string $templateDir): string
    {
        $archivePath = rtrim(sys_get_temp_dir(), '/') . '/landing-' . $template . '-' . bin2hex(random_bytes(6)) . '.zip';
        $zip = new ZipArchive();
        $openResult = $zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($openResult !== true) {
            throw new RuntimeException('Не вдалося створити ZIP архів');
        }

        try {
            $this->addDirectoryToZip($zip, $templateDir, $template);
        } catch (Throwable $e) {
            $zip->close();
            if (is_file($archivePath)) {
                unlink($archivePath);
            }
            throw $e;
        }

        if (!$zip->close()) {
            if (is_file($archivePath)) {
                unlink($archivePath);
            }
            throw new RuntimeException('Не вдалося завершити ZIP архів');
        }

        return $archivePath;
    }

    private function addDirectoryToZip(ZipArchive $zip, string $sourceDir, string $archiveRoot): void
    {
        $sourceDir = rtrim($sourceDir, '/');
        $archiveRoot = trim($archiveRoot, '/');

        $items = scandir($sourceDir);
        if ($items === false) {
            throw new RuntimeException('Не вдалося прочитати директорію: ' . $sourceDir);
        }

        if ($archiveRoot !== '') {
            $zip->addEmptyDir($archiveRoot);
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $absolutePath = $sourceDir . '/' . $item;
            $relativePath = $archiveRoot === '' ? $item : $archiveRoot . '/' . $item;

            if (is_dir($absolutePath)) {
                $this->addDirectoryToZip($zip, $absolutePath, $relativePath);
                continue;
            }

            if (!$zip->addFile($absolutePath, $relativePath)) {
                throw new RuntimeException('Не вдалося додати файл до архіву: ' . $relativePath);
            }
        }
    }

    private function clearLanding(string $rawInput): array
    {
        if (!is_dir($this->landingDir)) {
            return ['success' => true, 'message' => 'Папка landing вже порожня'];
        }

        $data = json_decode($rawInput, true);
        if (!is_array($data)) {
            $data = [];
        }

        $template = trim((string) ($data['template'] ?? ''));
        if ($template !== '') {
            if (!preg_match('/^[a-zA-Z0-9_-]+$/', $template)) {
                return ['success' => false, 'message' => 'Некоректна назва шаблону'];
            }

            $target = $this->landingDir . '/' . $template;
            if (!is_dir($target)) {
                return ['success' => true, 'message' => "landing/{$template} вже порожня"];
            }

            $this->deleteDirectoryRecursive($target);
            return ['success' => true, 'message' => "Очищено landing/{$template}"];
        }

        $items = scandir($this->landingDir);
        if ($items === false) {
            return ['success' => false, 'message' => 'Не вдалося прочитати папку landing'];
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $path = $this->landingDir . '/' . $item;
            if (is_dir($path)) {
                $this->deleteDirectoryRecursive($path);
                continue;
            }

            if (!unlink($path)) {
                return ['success' => false, 'message' => 'Не вдалося очистити папку landing'];
            }
        }

        return ['success' => true, 'message' => 'Папку landing очищено'];
    }

    private function deleteDirectoryRecursive(string $path): void
    {
        $items = scandir($path);
        if ($items === false) {
            throw new RuntimeException('Не вдалося прочитати директорію: ' . $path);
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $childPath = $path . '/' . $item;
            if (is_dir($childPath)) {
                $this->deleteDirectoryRecursive($childPath);
                continue;
            }

            if (!unlink($childPath)) {
                throw new RuntimeException('Не вдалося видалити файл: ' . $childPath);
            }
        }

        if (!rmdir($path)) {
            throw new RuntimeException('Не вдалося видалити папку: ' . $path);
        }
    }

    private function provisionOrderRuntime(string $templateDir): void
    {
        $orderRoot = $this->resolveOrderPackageRoot();
        $sourceSrc = $orderRoot . '/src';
        if (!is_dir($sourceSrc)) {
            throw new RuntimeException('Не знайдено src у wpdew/order: ' . $sourceSrc);
        }

        $runtimeDir = $templateDir . '/_wpdew_order';
        if (is_dir($runtimeDir)) {
            $this->deleteDirectoryRecursive($runtimeDir);
        }

        $this->copyDirectoryRecursive($sourceSrc, $runtimeDir . '/src');

        $autoload = <<<'PHP'
<?php

declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'Wpdew\\Order\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    if ($relative === false) {
        return;
    }

    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/src/aliases.php';
PHP;
        if (file_put_contents($runtimeDir . '/autoload.php', $autoload) === false) {
            throw new RuntimeException('Не вдалося створити _wpdew_order/autoload.php');
        }

        $this->writeOrderScript($orderRoot, $templateDir, 'order.php');
        $this->writeOrderScript($orderRoot, $templateDir, 'admin.php');
    }

    private function resolveOrderPackageRoot(): string
    {
        if ($this->orderPackageDir !== null && is_dir($this->orderPackageDir . '/src')) {
            return $this->orderPackageDir;
        }

        if (class_exists(\Wpdew\Order\Razom\Razom::class)) {
            $ref = new \ReflectionClass(\Wpdew\Order\Razom\Razom::class);
            $path = $ref->getFileName();
            if ($path !== false) {
                $root = dirname($path, 3);
                if (is_dir($root . '/src')) {
                    return $root;
                }
            }
        }

        $candidates = [
            $this->baseDir . '/../vendor/wpdew/order',
            $this->baseDir . '/vendor/wpdew/order',
            getcwd() . '/vendor/wpdew/order',
        ];

        foreach ($candidates as $candidate) {
            if (is_dir($candidate . '/src')) {
                return $candidate;
            }
        }

        throw new RuntimeException(
            'Пакет wpdew/order не знайдено. Встановіть його через composer require wpdew/order'
        );
    }

    private function writeOrderScript(string $orderRoot, string $templateDir, string $scriptName): void
    {
        $targetPath = $templateDir . '/' . $scriptName;
        $examplePath = $orderRoot . '/examples/' . $scriptName;

        if (is_file($examplePath)) {
            $content = file_get_contents($examplePath);
            if ($content === false) {
                throw new RuntimeException('Не вдалося прочитати ' . $examplePath);
            }

            $content = $this->rewriteAutoloadRequire($content);
            if (file_put_contents($targetPath, $content) === false) {
                throw new RuntimeException('Не вдалося створити landing шаблону ' . $scriptName);
            }
            return;
        }

        $fallback = $this->fallbackScript($scriptName);
        if (file_put_contents($targetPath, $fallback) === false) {
            throw new RuntimeException('Не вдалося створити landing шаблону ' . $scriptName);
        }
    }

    private function rewriteAutoloadRequire(string $content): string
    {
        $replacement = "require __DIR__ . '/_wpdew_order/autoload.php';";

        $replaced = preg_replace(
            '/require\s+(?:dirname\(__DIR__\)\s*\.\s*)?[\'"](?:\.\/)?vendor\/autoload\.php[\'"]\s*;/',
            $replacement,
            $content,
            1
        );

        if (is_string($replaced) && $replaced !== $content) {
            return $replaced;
        }

        return preg_replace(
            '/^\/\/\s*require\s+.*vendor\/autoload\.php.*$/m',
            $replacement,
            $content,
            1
        ) ?? $content;
    }

    private function fallbackScript(string $scriptName): string
    {
        if ($scriptName === 'admin.php') {
            return <<<'PHP'
<?php

declare(strict_types=1);

require __DIR__ . '/_wpdew_order/autoload.php';

use Wpdew\Order\Razom\Razom;

session_start();

$razom = new Razom(__DIR__ . '/razom-data');
echo $razom->renderAdmin($_SERVER, $_GET, $_POST, $_SESSION);
PHP;
        }

        return <<<'PHP'
<?php

declare(strict_types=1);

require __DIR__ . '/_wpdew_order/autoload.php';

use Wpdew\Order\Razom\Razom;

session_start();

if (!isset($_SESSION['utms']) || !is_array($_SESSION['utms'])) {
    $_SESSION['utms'] = [];
}

$utmParams = ['utm_source', 'utm_medium', 'utm_term', 'utm_content', 'utm_campaign'];
foreach ($utmParams as $utm) {
    if (isset($_GET[$utm])) {
        $_SESSION['utms'][$utm] = (string) $_GET[$utm];
    }
}

$razom = new Razom(__DIR__ . '/razom-data');
$result = $razom->processOrder($_POST, $_SERVER, $_SESSION);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
PHP;
    }

    private function injectRazomProductsIntegration(string $templateDir): void
    {
        $phpFiles = glob($templateDir . '/*.php');
        if (!is_array($phpFiles)) {
            return;
        }

        foreach ($phpFiles as $file) {
            if (!is_file($file)) {
                continue;
            }

            $content = file_get_contents($file);
            if ($content === false) {
                throw new RuntimeException('Не вдалося прочитати файл шаблону: ' . $file);
            }

            if (strpos($content, 'action="order.php"') === false && strpos($content, "action='order.php'") === false) {
                continue;
            }

            $updated = $this->injectRazomBootstrap($content);
            $updated = $this->injectUpsellMarkupIntoForms($updated);
            $updated = $this->injectUpsellScript($updated);

            if (file_put_contents($file, $updated) === false) {
                throw new RuntimeException('Не вдалося оновити файл шаблону: ' . $file);
            }
        }
    }

    private function injectRazomBootstrap(string $content): string
    {
        if (strpos($content, '__RAZOM_UPSELLS_BOOTSTRAP__') !== false) {
            return $content;
        }

        $bootstrap = <<<'PHP'
<?php
if (!defined('__RAZOM_UPSELLS_BOOTSTRAP__')) {
    define('__RAZOM_UPSELLS_BOOTSTRAP__', true);

    if (is_file(__DIR__ . '/_wpdew_order/autoload.php')) {
        require_once __DIR__ . '/_wpdew_order/autoload.php';
    }

    $razomProducts = [];
    if (class_exists(\Wpdew\Order\Razom\Storage::class)) {
        try {
            $razomStorage = new \Wpdew\Order\Razom\Storage(__DIR__ . '/razom-data');
            $razomPdo = $razomStorage->db();
            $razomStmt = $razomPdo->query(
                'SELECT id, name, old_price, new_price, image, description
                 FROM upsale_products
                 WHERE is_razom = 1
                 ORDER BY sort_order ASC, id ASC'
            );
            $razomProducts = $razomStmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $razomProducts = [];
        }
    }
}
?>

PHP;

        return $bootstrap . $content;
    }

    private function injectUpsellMarkupIntoForms(string $content): string
    {
        $marker = 'data-razom-upsells-block="1"';
        if (strpos($content, $marker) !== false) {
            return $content;
        }

        $upsellBlock = <<<'HTML'
<?php if (!empty($razomProducts)): ?>
<style>
		.frequently-bought {
			--fb-bg: #ffffff;
			--fb-surface: #f8fafc;
			--fb-border: #e2e8f0;
			--fb-text: #0f172a;
			--fb-muted: #64748b;
			--fb-accent: #16a34a;
			--fb-accent-soft: #f0fdf4;
			--fb-danger: #94a3b8;
			margin: 20px 0;padding: 16px;background: var(--fb-surface);border: 1px solid var(--fb-border);border-radius: 16px;font-family: inherit;color: var(--fb-text);
		}
		.frequently-bought h3 {margin: 0 0 12px;font-size: 16px;font-weight: 700;line-height: 1.3;text-align: center;}
		.upsell-item {display: grid;grid-template-columns: 56px 1fr auto;align-items: center;gap: 12px;padding: 10px 12px;margin-bottom: 8px;background: var(--fb-bg);border: 1px solid var(--fb-border);border-radius: 12px;cursor: pointer;transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;user-select: none;}
		.upsell-item:last-of-type {margin-bottom: 0;}
		.upsell-item:hover {border-color: #cbd5e1;}
		.upsell-item img {width: 56px;height: 56px;object-fit: cover;border-radius: 10px;border: 1px solid var(--fb-border);background: var(--fb-surface);display: block;}
		.upsell-item > span {display: flex;flex-direction: column;gap: 4px;min-width: 0;}
		.upsell-name {font-size: 14px;font-weight: 600;line-height: 1.3;color: var(--fb-text);white-space: nowrap;overflow: hidden;text-overflow: ellipsis;}
		.upsell-price {display: flex;align-items: baseline;gap: 8px;font-size: 13px;}
		.upsell-price s {color: var(--fb-danger);font-size: 12px;}
		.upsell-price b {color: var(--fb-text);font-weight: 700;}
		.upsell-checkbox {position: relative;appearance: none;-webkit-appearance: none;width: 46px;height: 26px;margin: 0;border-radius: 999px;background: #cbd5e1;cursor: pointer;flex-shrink: 0;transition: background-color 0.2s ease;}
		.upsell-checkbox::after {content: "";position: absolute;top: 2px;left: 3px;width: 20px;height: 20px;border-radius: 50%;background: #ffffff;box-shadow: 0 1px 3px rgba(15, 23, 42, 0.25);transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);}
		.upsell-checkbox:checked {background: var(--fb-accent);}
		.upsell-checkbox:checked::after {transform: translateX(20px);}
		.upsell-checkbox:focus-visible {outline: 2px solid var(--fb-accent);outline-offset: 2px;}
		.upsell-item:has(.upsell-checkbox:checked) {background: var(--fb-accent-soft);border-color: var(--fb-accent);box-shadow: 0 0 0 1px rgba(22, 163, 74, 0.15);}
		.upsell-total {margin-top: 12px;padding-top: 12px;border-top: 1px dashed var(--fb-border);display: flex;justify-content: flex-start;align-items: center;font-size: 14px;font-weight: 600;color: var(--fb-muted);}
		#upsell-total-value {color: var(--fb-text);font-size: 16px;font-weight: 700;padding: 0 10px;}
		</style>
<div class="frequently-bought" data-razom-upsells-block="1">
    <h3>З цим товаром часто замовляють</h3>
    <?php foreach ($razomProducts as $product): ?>
        <label class="upsell-item">
            <img src="<?= htmlspecialchars((string) $product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <span>
                <span class="upsell-name"><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="upsell-price">
                    <s><?= htmlspecialchars((string) $product['old_price'], ENT_QUOTES, 'UTF-8'); ?> грн</s>
                    <b><?= htmlspecialchars((string) $product['new_price'], ENT_QUOTES, 'UTF-8'); ?> грн</b>
                </span>
            </span>
            <input
                type="checkbox"
                class="upsell-checkbox"
                data-id="<?= (int) $product['id']; ?>"
                data-name="<?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                data-price="<?= htmlspecialchars((string) $product['new_price'], ENT_QUOTES, 'UTF-8'); ?>"
            >
        </label>
    <?php endforeach; ?>
    <div class="upsell-total">Допродажі: <span id="upsell-total-value">0</span> грн</div>
</div>
<?php endif; ?>
<input type="hidden" name="upsells" class="razom-upsells-field" value="[]">

HTML;

        return preg_replace_callback(
            '/<form\b[^>]*(?:action\s*=\s*"order\.php"|action\s*=\s*\'order\.php\')[^>]*>.*?<\/form>/is',
            static function (array $matches) use ($upsellBlock): string {
                $form = $matches[0];
                if (strpos($form, 'razom-upsells-field') !== false) {
                    return $form;
                }

                return preg_replace('/<\/form>/i', $upsellBlock . '</form>', $form, 1) ?? $form;
            },
            $content
        ) ?? $content;
    }

    private function injectUpsellScript(string $content): string
    {
        if (strpos($content, '__RAZOM_UPSELLS_SCRIPT__') !== false) {
            return $content;
        }

        $script = <<<'HTML'
<script>
/* __RAZOM_UPSELLS_SCRIPT__ */
(function () {
    var forms = document.querySelectorAll('form[action="order.php"]');
    if (!forms.length) return;

    forms.forEach(function (form) {
        var checkboxes = form.querySelectorAll('.upsell-checkbox');
        var upsellsField = form.querySelector('.razom-upsells-field');
        var totalNode = form.querySelector('#upsell-total-value');
        if (!checkboxes.length || !upsellsField || !totalNode) return;

        function updateUpsells() {
            var upsells = [];
            var total = 0;
            checkboxes.forEach(function (checkbox) {
                if (!checkbox.checked) return;
                var price = parseFloat(checkbox.getAttribute('data-price') || '0');
                total += price;
                upsells.push({
                    id: checkbox.getAttribute('data-id') || '',
                    name: checkbox.getAttribute('data-name') || '',
                    price: price,
                    count: 1
                });
            });
            upsellsField.value = JSON.stringify(upsells);
            totalNode.textContent = String(total);
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateUpsells);
        });
        updateUpsells();
    });
})();
</script>

HTML;

        if (stripos($content, '</body>') !== false) {
            return preg_replace('/<\/body>/i', $script . '</body>', $content, 1) ?? ($content . $script);
        }

        return $content . $script;
    }
}
