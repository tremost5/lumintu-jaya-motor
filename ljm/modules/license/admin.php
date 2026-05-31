<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();
if (!can_access(['Owner', 'Admin'])) {
    redirect_to('dashboard.php');
}
$pageTitle = 'Admin Premium Manager';
$generatedKey = '';
$inputDomain = $_POST['domain_name'] ?? app_domain();
$inputDevice = $_POST['device_id'] ?? app_device_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputDomain = normalize_license_domain($inputDomain);
    $inputDevice = strtoupper(trim($inputDevice));
    $generatedKey = generate_activation_key($inputDomain, $inputDevice);
    log_activity('generate', 'licenses', current_user()['full_name'] . ' generate activation key untuk ' . $inputDomain);
}

$licenses = [];
try {
    $licenses = db()->query('SELECT * FROM licenses ORDER BY id DESC LIMIT 20')->fetchAll();
} catch (Throwable $e) {
    $licenses = [];
}

require_once __DIR__ . '/../../includes/page_start.php';
?>
<section class="grid gap-5 xl:grid-cols-[.9fr_1.1fr]">
    <form method="post" class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
        <p class="text-sm font-black uppercase tracking-wider text-yellow-200">Premium Manager</p>
        <h1 class="mt-2 text-2xl font-black text-white">Generate Activation Key</h1>
        <p class="mt-2 text-sm leading-6 text-zinc-400">Masukkan domain dan Device ID client, lalu kirim key yang muncul ke owner bengkel.</p>

        <label class="mt-5 block">
            <span class="mb-2 block text-sm text-zinc-300">Domain Client</span>
            <input name="domain_name" value="<?= e($inputDomain) ?>" required class="h-11 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm">
        </label>
        <label class="mt-4 block">
            <span class="mb-2 block text-sm text-zinc-300">Device ID Client</span>
            <input name="device_id" value="<?= e($inputDevice) ?>" required class="h-11 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm uppercase">
        </label>
        <button class="mt-5 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500">Generate Key</button>

        <?php if ($generatedKey): ?>
            <div class="mt-5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-4">
                <p class="text-xs text-emerald-200">Activation Code</p>
                <p class="mt-2 break-all text-xl font-black text-white"><?= e($generatedKey) ?></p>
                <a href="https://wa.me/6281232944843" target="_blank" rel="noreferrer" class="mt-4 inline-flex rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-500">Kirim via WhatsApp</a>
            </div>
        <?php endif; ?>
    </form>

    <div class="overflow-hidden rounded-2xl border border-white/10 bg-zinc-950">
        <div class="border-b border-white/10 p-4">
            <h2 class="font-semibold text-white">License Log</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-white/[0.04] text-xs uppercase text-zinc-400">
                    <tr><th class="px-4 py-3">Domain</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Dibuat</th></tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    <?php foreach ($licenses as $license): ?>
                        <tr>
                            <td class="px-4 py-3"><?= e($license['domain_name']) ?></td>
                            <td class="px-4 py-3"><?= e(ucfirst($license['license_type'])) ?></td>
                            <td class="px-4 py-3"><?= ((int) $license['is_active'] === 1) ? 'Aktif' : 'Nonaktif' ?></td>
                            <td class="px-4 py-3"><?= e($license['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
