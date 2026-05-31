<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'dscx7887_lumintu_jaya_motor');
define('DB_USER', 'dscx7887_lumintujaya');
define('DB_PASSWORD', '6GP*l}a=#-;pKk}a');

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        $logDirectory = __DIR__ . '/../logs';
        if (!is_dir($logDirectory) && !mkdir($logDirectory, 0755, true) && !is_dir($logDirectory)) {
            error_log($e->getMessage());
            throw $e;
        }
        @file_put_contents($logDirectory . '/app-errors.log', date('Y-m-d H:i:s') . ' [db_connection] ' . $e->getMessage() . "\n", FILE_APPEND | LOCK_EX);
        error_log($e->getMessage());
        throw $e;
    }

    return $pdo;
}
