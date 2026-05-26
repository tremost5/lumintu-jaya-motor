<?php
declare(strict_types=1);

define('BASE_PATH', '/ljm');
define('APP_NAME', 'Lumintu Jaya Motor');
define('APP_SYSTEM_NAME', 'Lumintu Workshop System');
define('APP_CREDIT_TEXT', 'Aplikasi oleh KharisNet');
define('APP_CREDIT_URL', 'https://kharisnet.my.id');
define('APP_SHOW_CREDIT', true);
define('DEFAULT_LOGO', BASE_PATH . '/assets/img/logo.svg');

function app_setting(string $key, ?string $default = null): ?string
{
    try {
        $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        return $value !== false ? (string) $value : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

function app_logo(): string
{
    return app_setting('logo', DEFAULT_LOGO) ?: DEFAULT_LOGO;
}

function app_name(): string
{
    return app_setting('appName', APP_NAME) ?: APP_NAME;
}

function rupiah(float|int|string|null $value): string
{
    return 'Rp ' . number_format((float) ($value ?? 0), 0, ',', '.');
}

function url_path(string $path = ''): string
{
    return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/');
}

function redirect_to(string $path): never
{
    header('Location: ' . url_path($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
