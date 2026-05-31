<?php
declare(strict_types=1);

define('BASE_PATH', '/ljm');
define('APP_NAME', 'Lumintu Jaya Motor');
define('APP_SYSTEM_NAME', 'Lumintu Workshop System');
define('APP_CREDIT_TEXT', 'Kharisnet Workshop System');
define('APP_CREDIT_URL', 'https://kharisnet.my.id');
define('APP_SHOW_CREDIT', true);
define('DEFAULT_LOGO', BASE_PATH . '/assets/img/logo.svg');
define('PREMIUM_WHATSAPP', '6281232944843');
define('LICENSE_SECRET', 'ljm-commercial-license-2026-kharisnet');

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

function app_favicon(): string
{
    return app_logo();
}

function app_name(): string
{
    return app_setting('appName', APP_NAME) ?: APP_NAME;
}

function app_domain(): string
{
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return strtolower(preg_replace('/:\d+$/', '', $host));
}

function app_device_id(): string
{
    $deviceId = app_setting('deviceId', '');
    if ($deviceId) {
        return $deviceId;
    }

    $deviceId = 'LJM-' . strtoupper(bin2hex(random_bytes(6)));
    try {
        db()->prepare('INSERT INTO settings (setting_key, setting_value, setting_group) VALUES ("deviceId", ?, "license") ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
            ->execute([$deviceId]);
    } catch (Throwable $e) {
        return 'LJM-DEMO-DEVICE';
    }

    return $deviceId;
}

function normalize_license_domain(string $domain): string
{
    $domain = strtolower(trim($domain));
    $domain = preg_replace('#^https?://#', '', $domain);
    $domain = preg_replace('#/.*$#', '', $domain);
    return preg_replace('/:\d+$/', '', $domain);
}

function generate_activation_key(string $domain, string $deviceId): string
{
    $payload = normalize_license_domain($domain) . '|' . strtoupper(trim($deviceId)) . '|premium';
    $hash = strtoupper(hash_hmac('sha256', $payload, LICENSE_SECRET));
    return 'LJM-PRO-' . substr($hash, 0, 4) . '-' . substr($hash, 4, 4) . '-' . substr($hash, 8, 4);
}

function license_status(): array
{
    $status = [
        'type' => 'lite',
        'label' => 'Lite Version',
        'active' => false,
        'domain' => app_domain(),
        'device_id' => app_device_id(),
        'expired_at' => null,
    ];

    try {
        $stmt = db()->prepare('SELECT * FROM licenses WHERE domain_name = ? AND is_active = 1 ORDER BY id DESC LIMIT 1');
        $stmt->execute([$status['domain']]);
        $license = $stmt->fetch();
        if ($license && $license['license_type'] === 'premium') {
            $notExpired = empty($license['expired_at']) || strtotime($license['expired_at']) >= time();
            $validKey = hash_equals(generate_activation_key($status['domain'], $status['device_id']), $license['activation_key']);
            if ($notExpired && $validKey) {
                $status['type'] = 'premium';
                $status['label'] = 'Premium Active';
                $status['active'] = true;
                $status['expired_at'] = $license['expired_at'];
            }
        }
    } catch (Throwable $e) {
        return $status;
    }

    return $status;
}

function is_premium_enabled(): bool
{
    return license_status()['active'];
}

function premium_upgrade_url(): string
{
    return 'https://wa.me/' . PREMIUM_WHATSAPP;
}

function rupiah($value): string
{
    return 'Rp ' . number_format((float) ($value ?? 0), 0, ',', '.');
}

function url_path(string $path = ''): string
{
    return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/');
}

function redirect_to(string $path): void
{
    header('Location: ' . url_path($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
