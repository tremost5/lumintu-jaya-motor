<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('LJMSESSID');
    session_start();
}

function current_user(): ?array
{
    if (!isset($_SESSION['user']) && isset($_COOKIE['ljm_remember'])) {
        $userId = (int) $_COOKIE['ljm_remember'];
        if ($userId > 0) {
            try {
                $stmt = db()->prepare('SELECT id, full_name, email, phone, role, photo FROM users WHERE id = ? AND is_active = 1 LIMIT 1');
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
                if ($user) {
                    $_SESSION['user'] = [
                        'id' => (int) $user['id'],
                        'full_name' => $user['full_name'],
                        'email' => $user['email'],
                        'phone' => $user['phone'] ?? '',
                        'role' => $user['role'],
                        'photo' => $user['photo'] ?? '',
                    ];
                }
            } catch (Throwable $e) {
                log_error($e, 'auth_current_user');
                return null;
            }
        }
    }

    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect_to('login.php');
    }
}

function login_user(string $email, string $password, bool $remember = false): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'phone' => $user['phone'] ?? '',
        'role' => $user['role'],
        'photo' => $user['photo'] ?? '',
    ];

    db()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);

    if ($remember) {
        setcookie('ljm_remember', (string) $user['id'], time() + (86400 * 30), BASE_PATH . '/', '', false, true);
    }

    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }
    setcookie('ljm_remember', '', time() - 3600, BASE_PATH . '/', '', false, true);
    session_destroy();
}

function can_access(array $roles): bool
{
    $user = current_user();
    return $user && in_array($user['role'], $roles, true);
}

function log_activity(string $action, string $module, string $description): void
{
    try {
        $user = current_user();
        $stmt = db()->prepare('INSERT INTO activity_logs (user_id, action, module, description) VALUES (?, ?, ?, ?)');
        $stmt->execute([$user['id'] ?? null, $action, $module, $description]);
    } catch (Throwable $e) {
        // Activity log must never break daily operations.
    }
}
