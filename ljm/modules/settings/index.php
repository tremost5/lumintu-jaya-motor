<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
$pageTitle = 'Settings';

try {
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $oldLogo = app_logo();
        $logo = upload_file('logo', 'logo');
        $settings = [
            'appName' => $_POST['appName'] ?? APP_NAME,
            'address' => $_POST['address'] ?? '',
            'whatsapp' => $_POST['whatsapp'] ?? '',
            'primaryColor' => $_POST['primaryColor'] ?? '#dc2626',
            'invoiceFooter' => $_POST['invoiceFooter'] ?? '',
            'waProvider' => $_POST['waProvider'] ?? '',
            'waApiKey' => $_POST['waApiKey'] ?? '',
            'waDeviceId' => $_POST['waDeviceId'] ?? '',
            'waToken' => $_POST['waToken'] ?? '',
        ];
        if ($logo) {
            $settings['logo'] = $logo;
            $oldPath = str_replace(BASE_PATH . '/', '', $oldLogo);
            $oldFile = __DIR__ . '/../../' . $oldPath;
            if ($oldLogo !== DEFAULT_LOGO && is_file($oldFile)) {
                @unlink($oldFile);
            }
        }
        foreach ($settings as $key => $value) {
            $group = in_array($key, ['waProvider', 'waApiKey', 'waDeviceId', 'waToken'], true) ? 'whatsapp' : (strpos($key, 'premium') === 0 ? 'premium' : 'branding');
            db()->prepare('INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value), setting_group=VALUES(setting_group)')
                ->execute([$key, $value, $group]);
        }
        log_activity('update', 'settings', current_user()['full_name'] . ' mengubah settings');
        flash_set('success', 'Settings berhasil disimpan.');
        redirect_to('modules/settings/index.php');
    }
} catch (Throwable $e) {
    flash_set('error', $e->getMessage());
}

require_once __DIR__ . '/../../includes/page_start.php';
?>
<form method="post" enctype="multipart/form-data" class="grid gap-4 rounded-lg border border-white/10 bg-white/[0.04] p-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <p class="mb-2 text-sm text-zinc-300">Logo Bengkel</p>
        <div id="logoDrop" class="flex items-center gap-4 rounded-lg border border-dashed border-white/15 bg-black/20 p-4 transition hover:border-red-500/40">
            <label class="cursor-pointer">
                <img id="logoPreview" src="<?= e(app_logo()) ?>" class="h-24 w-24 rounded-lg bg-zinc-950 object-contain p-2 transition hover:ring-2 hover:ring-red-500" alt="Logo">
                <input id="logoInput" type="file" name="logo" accept="image/png,image/jpeg,image/svg+xml" class="hidden">
            </label>
            <div>
                <p class="text-sm font-semibold text-white">Klik logo untuk ganti</p>
                <p class="mt-1 text-xs text-zinc-500">PNG, JPG, atau SVG. Maksimal 2MB. Bisa klik atau drag & drop.</p>
            </div>
        </div>
    </div>
    <label><span class="mb-1 block text-sm text-zinc-300">Nama Bengkel</span><input name="appName" value="<?= e(app_name()) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
    <label><span class="mb-1 block text-sm text-zinc-300">WhatsApp</span><input name="whatsapp" value="<?= e(app_setting('whatsapp', '')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
    <label><span class="mb-1 block text-sm text-zinc-300">Warna Tema</span><input type="color" name="primaryColor" value="<?= e(app_setting('primaryColor', '#dc2626')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
    <label class="sm:col-span-2"><span class="mb-1 block text-sm text-zinc-300">Alamat</span><textarea name="address" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"><?= e(app_setting('address', '')) ?></textarea></label>
    <label class="sm:col-span-2"><span class="mb-1 block text-sm text-zinc-300">Footer Invoice</span><textarea name="invoiceFooter" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"><?= e(app_setting('invoiceFooter', 'Terima kasih.')) ?></textarea></label>
    <div class="sm:col-span-2 rounded-xl border border-yellow-400/20 bg-yellow-400/5 p-4">
        <p class="text-sm font-semibold text-yellow-100">Status Lisensi: <?= e(license_status()['label']) ?></p>
        <p class="mt-1 text-xs text-zinc-500">Premium diaktifkan dari menu Aktivasi Premium, bukan dari database manual.</p>
    </div>
    <div class="sm:col-span-2">
        <h2 class="mb-3 font-semibold text-white">WhatsApp API Gateway</h2>
        <div class="grid gap-3 sm:grid-cols-2">
            <label><span class="mb-1 block text-sm text-zinc-300">Provider</span><select name="waProvider" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option value="">Belum dipilih</option><?php foreach (['Fonnte','Wablas','WA Gateway'] as $provider): ?><option <?= app_setting('waProvider', '') === $provider ? 'selected' : '' ?>><?= e($provider) ?></option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Device ID</span><input name="waDeviceId" value="<?= e(app_setting('waDeviceId', '')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
            <label><span class="mb-1 block text-sm text-zinc-300">API Key</span><input name="waApiKey" value="<?= e(app_setting('waApiKey', '')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Token</span><input name="waToken" value="<?= e(app_setting('waToken', '')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
        </div>
    </div>
    <div class="sm:col-span-2"><button class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Simpan Settings</button></div>
</form>
<script>
const logoInput = document.getElementById('logoInput');
const logoPreview = document.getElementById('logoPreview');
const logoDrop = document.getElementById('logoDrop');
function previewLogo(file) {
    if (!file) return;
    logoPreview.src = URL.createObjectURL(file);
}
logoInput?.addEventListener('change', (event) => previewLogo(event.target.files?.[0]));
logoDrop?.addEventListener('dragover', (event) => {
    event.preventDefault();
    logoDrop.classList.add('border-red-500');
});
logoDrop?.addEventListener('dragleave', () => logoDrop.classList.remove('border-red-500'));
logoDrop?.addEventListener('drop', (event) => {
    event.preventDefault();
    logoDrop.classList.remove('border-red-500');
    const file = event.dataTransfer.files?.[0];
    if (!file) return;
    const transfer = new DataTransfer();
    transfer.items.add(file);
    logoInput.files = transfer.files;
    previewLogo(file);
});
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
