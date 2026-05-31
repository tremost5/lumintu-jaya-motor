<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();
$pageTitle = 'Premium Features';
$feature = $_GET['feature'] ?? 'premium';
$license = license_status();
$features = [
    'whatsapp-marketing' => ['WhatsApp Marketing', 'Broadcast promo, info bengkel, pengumuman, dan ucapan hari raya.'],
    'auto-reminder' => ['Auto Reminder', 'Reminder service berkala, ganti oli, dan pajak motor.'],
    'ai-analytics' => ['AI Analytics', 'Analisa sparepart paling laku, pelanggan aktif, dan prediksi stok habis.'],
    'multi-cabang' => ['Multi Cabang', 'Kelola banyak bengkel dalam satu sistem.'],
    'cloud-backup' => ['Cloud Backup', 'Backup otomatis ke Google Drive atau storage cloud.'],
    'absensi-teknisi' => ['Absensi Teknisi', 'Checkin checkout teknisi dengan rekap harian.'],
    'customer-app' => ['Customer App', 'Pelanggan bisa cek history service sendiri.'],
];
[$title, $description] = $features[$feature] ?? ['Premium Features', 'Paket fitur komersial untuk bengkel yang ingin naik kelas.'];
require_once __DIR__ . '/../../includes/page_start.php';
?>
<section class="relative overflow-hidden rounded-2xl border border-yellow-400/20 bg-gradient-to-br from-zinc-950 via-red-950/20 to-zinc-950 p-6 shadow-2xl shadow-red-950/20">
    <div class="absolute right-6 top-6 rounded-full border <?= $license['active'] ? 'border-emerald-300/25 bg-emerald-300/10 text-emerald-100' : 'border-yellow-300/20 bg-yellow-300/10 text-yellow-100' ?> px-3 py-1 text-xs font-bold">
        <?= $license['active'] ? 'Premium Active' : 'Premium Locked' ?>
    </div>
    <div class="max-w-2xl">
        <p class="text-sm font-black uppercase tracking-wider text-yellow-200">Premium Features</p>
        <h1 class="mt-3 text-3xl font-black text-white"><?= e($title) ?></h1>
        <p class="mt-3 text-sm leading-6 text-zinc-300"><?= e($description) ?></p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <?php if ($license['active']): ?>
                <a href="<?= url_path('modules/whatsapp/index.php') ?>" class="rounded-lg bg-emerald-600 px-4 py-3 text-center text-sm font-bold text-white hover:bg-emerald-500">Buka Fitur Premium</a>
            <?php else: ?>
                <a href="<?= e(premium_upgrade_url()) ?>" target="_blank" rel="noreferrer" class="rounded-lg bg-red-600 px-4 py-3 text-center text-sm font-bold text-white hover:bg-red-500">Upgrade Premium</a>
                <a href="<?= url_path('modules/license/index.php') ?>" class="rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-zinc-200 hover:bg-white/10">Input Activation Code</a>
            <?php endif; ?>
            <a href="<?= url_path('dashboard.php') ?>" class="rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-zinc-200 hover:bg-white/10">Kembali</a>
        </div>
    </div>
    <div class="mt-8 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($features as [$name, $desc]): ?>
            <div class="rounded-xl border border-white/10 bg-white/[0.04] p-4 <?= $license['active'] ? '' : 'opacity-80 blur-[1px]' ?>">
                <div class="mb-3 flex items-center justify-between">
                    <p class="font-semibold text-white"><?= e($name) ?></p>
                    <span class="text-xs text-yellow-100"><?= $license['active'] ? 'Active' : 'Lock' ?></span>
                </div>
                <p class="text-sm leading-6 text-zinc-400"><?= e($desc) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
