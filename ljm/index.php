<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_to('dashboard.php');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(app_name()) ?> - Splash</title>
    <link rel="icon" href="<?= e(app_favicon()) ?>">
    <link rel="manifest" href="<?= url_path('manifest.php') ?>">
    <meta name="theme-color" content="<?= e(app_setting('primaryColor', '#dc2626')) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="<?= e(app_name()) ?>">
    <link rel="apple-touch-icon" href="<?= e(app_logo()) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes splashFade {
            from { opacity: 0; transform: translateY(12px) scale(.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .splash-logo { animation: splashFade .9s ease both; }
    </style>
</head>
<body class="min-h-screen overflow-hidden bg-[#09090b] text-white">
    <main class="relative grid min-h-screen place-items-center px-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_35%,rgba(220,38,38,.22),transparent_34%),linear-gradient(145deg,#09090b,#18181b_55%,#0a0a0a)]"></div>
        <a href="<?= url_path('login.php') ?>" class="splash-logo relative flex flex-col items-center gap-5 text-center transition hover:scale-[1.03]" aria-label="Masuk ke login">
            <span class="grid h-36 w-36 place-items-center rounded-3xl border border-red-500/30 bg-zinc-950/70 p-5 shadow-2xl shadow-red-950/30 sm:h-44 sm:w-44">
                <img src="<?= e(app_logo()) ?>" class="h-full w-full object-contain" alt="Logo <?= e(app_name()) ?>">
            </span>
            <span>
                <span class="block text-2xl font-black tracking-wide sm:text-3xl"><?= e(app_name()) ?></span>
                <span class="mt-2 block text-sm text-zinc-400">Klik logo untuk masuk</span>
            </span>
        </a>
        <?php if (APP_SHOW_CREDIT): ?>
            <a href="<?= e(APP_CREDIT_URL) ?>" target="_blank" rel="noreferrer" class="absolute bottom-5 text-[11px] text-zinc-500 transition hover:text-red-300">
                <?= e(APP_CREDIT_TEXT) ?>
            </a>
        <?php endif; ?>
    </main>
    <script src="<?= url_path('assets/js/pwa.js') ?>"></script>
</body>
</html>
