<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();
$pageTitle = 'WhatsApp Marketing';

$filters = [
    'active' => 'Pelanggan aktif',
    'inactive' => 'Lama tidak service',
    'motor' => 'Motor tertentu',
    'vip' => 'Pelanggan VIP',
];
$templates = [
    'Promo servis minggu ini: dapatkan pengecekan ringan spesial di {bengkel}.',
    'Halo {nama}, sudah waktunya cek kondisi motor Anda di {bengkel}.',
    'Selamat hari raya. Semoga perjalanan Anda selalu aman bersama {bengkel}.',
];
$customerCount = 0;
try {
    $customerCount = (int) db()->query('SELECT COUNT(*) FROM customers')->fetchColumn();
} catch (Throwable $e) {
    $customerCount = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_premium_enabled()) {
        flash_set('error', 'WhatsApp Marketing tersedia di versi Premium.');
        redirect_to('modules/whatsapp/index.php');
    }
    log_activity('create', 'whatsapp_marketing', current_user()['full_name'] . ' membuat draft broadcast WhatsApp');
    flash_set('success', 'Draft broadcast tersimpan. Hubungkan gateway untuk pengiriman otomatis.');
    redirect_to('modules/whatsapp/index.php');
}

require_once __DIR__ . '/../../includes/page_start.php';
?>
<section class="grid gap-5 xl:grid-cols-[1.2fr_.8fr]">
    <form method="post" class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] p-5 <?= is_premium_enabled() ? '' : 'premium-locked' ?>">
        <?php if (!is_premium_enabled()): ?>
            <div class="absolute inset-0 z-10 grid place-items-center bg-zinc-950/70 px-5 text-center backdrop-blur-[2px]">
                <div>
                    <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-yellow-400/10 text-xs font-black text-yellow-100">LOCK</div>
                    <h2 class="mt-4 text-xl font-black text-white">Upgrade ke Premium</h2>
                    <p class="mt-2 max-w-md text-sm leading-6 text-zinc-400">Broadcast pelanggan, promo bengkel, reminder service, dan integrasi gateway WhatsApp tersedia untuk versi Premium.</p>
                    <a href="<?= e(premium_upgrade_url()) ?>" target="_blank" rel="noreferrer" class="mt-5 inline-flex rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500">Hubungi Developer</a>
                </div>
            </div>
        <?php endif; ?>
        <div class="<?= is_premium_enabled() ? '' : 'blur-[1px]' ?>">
            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-black uppercase tracking-wider text-yellow-200">WhatsApp Marketing</p>
                    <h1 class="mt-2 text-2xl font-black text-white">Broadcast Pelanggan</h1>
                </div>
                <span class="rounded-full border border-white/10 bg-black/30 px-3 py-1 text-xs text-zinc-300"><?= e((string) $customerCount) ?> pelanggan</span>
            </div>
            <label class="mb-4 block">
                <span class="mb-2 block text-sm text-zinc-300">Filter Pelanggan</span>
                <select name="filter" class="h-11 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm">
                    <?php foreach ($filters as $key => $label): ?><option value="<?= e($key) ?>"><?= e($label) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label class="mb-4 block">
                <span class="mb-2 block text-sm text-zinc-300">Pesan Broadcast</span>
                <textarea name="message" rows="7" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-3 text-sm" placeholder="Tulis pesan promosi atau reminder..."></textarea>
            </label>
            <button class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500">Kirim Broadcast</button>
        </div>
    </form>
    <aside class="space-y-5">
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
            <h2 class="font-semibold text-white">Template Pesan</h2>
            <div class="mt-4 space-y-3">
                <?php foreach ($templates as $template): ?>
                    <button type="button" class="w-full rounded-xl border border-white/10 bg-black/20 p-3 text-left text-sm leading-6 text-zinc-300 hover:border-red-500/40" onclick="document.querySelector('[name=message]').value = this.textContent.trim()">
                        <?= e($template) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
            <h2 class="font-semibold text-white">Gateway Ready</h2>
            <div class="mt-4 grid gap-2 text-sm text-zinc-400">
                <p>Provider: <?= e(app_setting('waProvider', 'Belum diset')) ?></p>
                <p>Device ID: <?= e(app_setting('waDeviceId', '-')) ?></p>
                <p>API Key: <?= app_setting('waApiKey', '') ? 'Tersimpan' : 'Belum diset' ?></p>
                <p>Token: <?= app_setting('waToken', '') ? 'Tersimpan' : 'Belum diset' ?></p>
            </div>
        </div>
    </aside>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
