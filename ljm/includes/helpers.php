<?php
declare(strict_types=1);

function upload_file(string $field, string $folder, array $allowed = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/svg']): ?string
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload file gagal.');
    }

    if ($_FILES[$field]['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran file maksimal 2MB.');
    }

    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($_FILES[$field]['tmp_name']);
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'svg'];
    $isValidSvg = $ext === 'svg' && in_array($mime, ['image/svg+xml', 'image/svg', 'text/plain', 'application/octet-stream'], true);
    if ((!in_array($mime, $allowed, true) && !$isValidSvg) || !in_array($ext, $allowedExtensions, true)) {
        throw new RuntimeException('Format file tidak valid.');
    }
    if ($ext === 'svg') {
        $svgContent = strtolower((string) file_get_contents($_FILES[$field]['tmp_name']));
        if (strpos($svgContent, '<script') !== false || strpos($svgContent, 'onload=') !== false) {
            throw new RuntimeException('SVG tidak aman.');
        }
    }

    $name = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $relative = 'uploads/' . trim($folder, '/') . '/' . $name;
    $target = __DIR__ . '/../' . $relative;

    if (!is_dir(dirname($target))) {
        mkdir(dirname($target), 0755, true);
    }

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        throw new RuntimeException('Gagal menyimpan file.');
    }

    return BASE_PATH . '/' . $relative;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function log_error(Throwable $e, ?string $context = null): void
{
    $contextLabel = $context ? "[{$context}] " : '';
    $message = sprintf(
        "%s%s in %s:%d\nStack trace:\n%s\n",
        $contextLabel,
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    );

    $logDirectory = __DIR__ . '/../logs';
    if (!is_dir($logDirectory) && !mkdir($logDirectory, 0755, true) && !is_dir($logDirectory)) {
        error_log($message);
        return;
    }

    @file_put_contents($logDirectory . '/app-errors.log', date('Y-m-d H:i:s') . ' ' . $message . "\n", FILE_APPEND | LOCK_EX);
    error_log($message);
}
