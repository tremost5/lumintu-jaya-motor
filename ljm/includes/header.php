<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? APP_SYSTEM_NAME;
$user = current_user();
$flash = flash_get();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - <?= e(app_name()) ?></title>
    <link rel="icon" href="<?= e(app_favicon()) ?>">
    <link rel="manifest" href="<?= url_path('manifest.php') ?>">
    <meta name="theme-color" content="<?= e(app_setting('primaryColor', '#dc2626')) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="<?= e(app_name()) ?>">
    <link rel="apple-touch-icon" href="<?= e(app_logo()) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="<?= url_path('assets/css/app.css') ?>">
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: '#dc2626',
              ink: '#09090b'
            }
          }
        }
      }
    </script>
</head>
<body class="min-h-screen bg-ink text-zinc-100">
<div id="premiumModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/75 px-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-2xl border border-red-500/30 bg-zinc-950 p-6 text-center shadow-2xl shadow-red-950/40">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-red-600/20 text-sm font-black text-red-100">PRO</div>
        <h2 class="mt-4 text-xl font-black text-white">Upgrade ke Premium</h2>
        <p class="mt-2 text-sm leading-6 text-zinc-400">Buka WhatsApp Marketing, Auto Reminder, AI Analytics, Multi Cabang, Cloud Backup, Absensi Teknisi, dan Customer App.</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            <a href="<?= url_path('modules/license/index.php') ?>" class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500">Input Activation Code</a>
            <a href="<?= e(premium_upgrade_url()) ?>" target="_blank" rel="noreferrer" class="rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-zinc-200 hover:bg-white/10">Hubungi Developer</a>
            <button type="button" data-premium-close class="rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-zinc-200 hover:bg-white/10 sm:col-span-2">Nanti</button>
        </div>
    </div>
</div>
<?php if ($flash): ?>
    <div class="fixed right-4 top-4 z-50 rounded-lg border border-white/10 bg-zinc-950 px-4 py-3 text-sm shadow-2xl <?= $flash['type'] === 'error' ? 'text-red-200' : 'text-emerald-200' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
