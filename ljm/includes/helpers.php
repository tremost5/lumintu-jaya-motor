<?php
declare(strict_types=1);

function upload_file(string $field, string $folder, array $allowed = ['image/jpeg', 'image/png', 'image/svg+xml']): ?string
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

    $mime = mime_content_type($_FILES[$field]['tmp_name']);
    if (!in_array($mime, $allowed, true)) {
        throw new RuntimeException('Format file tidak valid.');
    }

    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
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
