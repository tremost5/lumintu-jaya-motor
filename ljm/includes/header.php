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
    <link rel="icon" href="<?= e(app_logo()) ?>">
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
<?php if ($flash): ?>
    <div class="fixed right-4 top-4 z-50 rounded-lg border border-white/10 bg-zinc-950 px-4 py-3 text-sm shadow-2xl <?= $flash['type'] === 'error' ? 'text-red-200' : 'text-emerald-200' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
