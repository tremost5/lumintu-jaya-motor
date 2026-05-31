<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();
$pageTitle = 'Aktivasi Premium';
$license = license_status();
$domain = $license['domain'];
$deviceId = $license['device_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $activationKey = strtoupper(trim($_POST['activation_key'] ?? ''));
    $expectedKey = generate_activation_key($domain, $deviceId);

    if (!hash_equals($expectedKey, $activationKey)) {
        flash_set('error', 'Activation code tidak valid untuk domain dan device ini.');
        redirect_to('modules/license/index.php');
    }

    try {
        db()->beginTransaction();
        db()->prepare('UPDATE licenses SET is_active = 0 WHERE domain_name = ?')->execute([$domain]);
        db()->prepare('INSERT INTO licenses (domain_name, activation_key, license_type, expired_at, is_active) VALUES (?, ?, "premium", NULL, 1)')
            ->execute([$domain, $activationKey]);
        db()->commit();
    } catch (Throwable $e) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        flash_set('error', 'Aktivasi gagal: ' . $e->getMessage());
        redirect_to('modules/license/index.php');
    }

    log_activity('activate', 'licenses', current_user()['full_name'] . ' mengaktifkan Premium Version untuk ' . $domain);
    flash_set('success', 'Premium Version berhasil aktif.');
    redirect_to('modules/license/index.php');
}

require_once __DIR__ . '/../../includes/page_start.php';
?>
<section class="grid gap-5 xl:grid-cols-[1fr_.9fr]">
    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-wider text-red-200">License Activation</p>
                <h1 class="mt-2 text-2xl font-black text-white"><?= e($license['label']) ?></h1>
            </div>
            <span class="rounded-full border <?= $license['active'] ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-100' : 'border-red-400/25 bg-red-500/10 text-red-100' ?> px-4 py-2 text-sm font-bold">
                <?= $license['active'] ? 'Premium Active' : 'Lite Version' ?>
            </span>
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                <p class="text-xs text-zinc-500">Domain</p>
                <p class="mt-1 break-all font-semibold text-white"><?= e($domain) ?></p>
            </div>
            <div class="rounded-xl border border-white/10 bg-black/20 p-4">
                <p class="text-xs text-zinc-500">Device ID</p>
                <p class="mt-1 break-all font-semibold text-white"><?= e($deviceId) ?></p>
            </div>
        </div>

        <?php if (!$license['active']): ?>
            <form method="post" class="mt-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4">
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-white">Activation Code</span>
                    <input name="activation_key" required placeholder="LJM-PRO-XXXX-XXXX-XXXX" class="h-12 w-full rounded-lg border border-white/10 bg-black/40 px-3 text-sm uppercase outline-none focus:border-red-500">
                </label>
                <button class="mt-4 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500">Aktivasi Sekarang</button>
            </form>
        <?php else: ?>
            <div class="mt-6 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-4 text-sm text-emerald-100">
                Premium Version aktif. Semua fitur premium sudah terbuka untuk domain ini.
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-5">
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
            <h2 class="font-semibold text-white">Upgrade Premium</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-400">Kirim Domain dan Device ID ke developer. Anda akan menerima Activation Code yang bisa dimasukkan di halaman ini.</p>
            <a href="<?= e(premium_upgrade_url()) ?>" target="_blank" rel="noreferrer" class="mt-4 inline-flex rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500">Hubungi Developer</a>
        </div>
        <?php if (can_access(['Owner','Admin'])): ?>
            <div class="rounded-2xl border border-yellow-400/20 bg-yellow-400/5 p-5">
                <h2 class="font-semibold text-white">Admin Premium Manager</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-400">Halaman generate key untuk developer atau admin internal.</p>
                <a href="<?= url_path('modules/license/admin.php') ?>" class="mt-4 inline-flex rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-zinc-200 hover:bg-white/10">Buka Generator</a>
            </div>
        <?php endif; ?>
    </aside>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
