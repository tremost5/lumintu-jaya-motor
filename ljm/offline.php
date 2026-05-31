<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Offline - <?= e(app_name()) ?></title>
    <link rel="icon" href="<?= e(app_favicon()) ?>">
    <link rel="manifest" href="<?= url_path('manifest.php') ?>">
    <meta name="theme-color" content="<?= e(app_setting('primaryColor', '#dc2626')) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="grid min-h-screen place-items-center bg-[#09090b] px-5 text-white">
    <main class="max-w-md text-center">
        <img src="<?= e(app_logo()) ?>" class="mx-auto h-24 w-24 object-contain" alt="Logo">
        <h1 class="mt-6 text-2xl font-black"><?= e(app_name()) ?></h1>
        <p class="mt-3 text-sm leading-6 text-zinc-400">Koneksi internet sedang terputus. Beberapa halaman yang sudah dibuka masih bisa tampil dari cache PWA.</p>
        <a href="<?= url_path('/') ?>" class="mt-6 inline-flex rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white">Coba Lagi</a>
    </main>
    <script src="<?= url_path('assets/js/pwa.js') ?>"></script>
</body>
</html>
