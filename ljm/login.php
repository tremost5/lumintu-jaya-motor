<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

if (is_logged_in()) {
    redirect_to('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if (login_user($email, $password, $remember)) {
        redirect_to('dashboard.php');
    }

    $error = 'Email atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?= e(app_name()) ?></title>
    <link rel="icon" href="<?= e(app_favicon()) ?>">
    <link rel="manifest" href="<?= url_path('manifest.php') ?>">
    <meta name="theme-color" content="<?= e(app_setting('primaryColor', '#dc2626')) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="<?= e(app_name()) ?>">
    <link rel="apple-touch-icon" href="<?= e(app_logo()) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="grid min-h-screen place-items-center bg-[#09090b] px-4 text-white">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_50%_20%,rgba(220,38,38,.18),transparent_32%),linear-gradient(145deg,#09090b,#18181b)]"></div>
    <form method="post" class="w-full max-w-md rounded-2xl border border-white/10 bg-zinc-900/90 p-6 shadow-2xl shadow-red-950/20">
        <div class="mb-7 text-center">
            <img src="<?= e(app_logo()) ?>" class="mx-auto h-16 w-16 object-contain" alt="Logo">
            <h1 class="mt-4 text-2xl font-bold"><?= e(app_name()) ?></h1>
            <p class="text-sm text-zinc-400">Masuk ke sistem bengkel</p>
        </div>
        <?php if ($error): ?>
            <div class="mb-4 rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-2 text-sm text-red-200"><?= e($error) ?></div>
        <?php endif; ?>
        <label class="mb-4 block">
            <span class="mb-2 block text-sm text-zinc-300">Email</span>
            <input name="email" type="email" required value="owner@lumintu.test" class="h-11 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm outline-none focus:border-red-500">
        </label>
        <label class="mb-4 block">
            <span class="mb-2 block text-sm text-zinc-300">Password</span>
            <span class="relative block">
                <input id="passwordInput" name="password" type="password" required value="password123" class="h-11 w-full rounded-lg border border-white/10 bg-black/30 px-3 pr-16 text-sm outline-none focus:border-red-500">
                <button type="button" id="togglePassword" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs font-semibold text-zinc-400 hover:bg-white/10 hover:text-white">Lihat</button>
            </span>
        </label>
        <label class="mb-6 flex items-center gap-2 text-sm text-zinc-300">
            <input type="checkbox" name="remember" class="h-4 w-4 accent-red-600">
            Remember login
        </label>
        <button class="h-11 w-full rounded-lg bg-red-600 font-semibold text-white transition hover:bg-red-500">Masuk</button>
        <p class="mt-4 text-center text-xs text-zinc-500">Demo: owner@lumintu.test / password123</p>
        <?php if (APP_SHOW_CREDIT): ?>
            <p class="mt-4 text-center text-[11px] text-zinc-500">
                <a href="<?= e(APP_CREDIT_URL) ?>" target="_blank" rel="noreferrer" class="hover:text-red-300"><?= e(APP_CREDIT_TEXT) ?></a>
            </p>
        <?php endif; ?>
    </form>
    <script>
    document.getElementById('togglePassword')?.addEventListener('click', () => {
        const input = document.getElementById('passwordInput');
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        document.getElementById('togglePassword').textContent = isPassword ? 'Tutup' : 'Lihat';
    });
    </script>
    <script src="<?= url_path('assets/js/pwa.js') ?>"></script>
</body>
</html>
