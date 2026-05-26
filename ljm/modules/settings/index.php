<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
$pageTitle = 'Settings';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $logo = upload_file('logo', 'logo');
        $settings = [
            'appName' => $_POST['appName'] ?? APP_NAME,
            'address' => $_POST['address'] ?? '',
            'whatsapp' => $_POST['whatsapp'] ?? '',
            'primaryColor' => $_POST['primaryColor'] ?? '#dc2626',
            'invoiceFooter' => $_POST['invoiceFooter'] ?? '',
        ];
        if ($logo) {
            $settings['logo'] = $logo;
        }
        foreach ($settings as $key => $value) {
            db()->prepare('INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, "branding") ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
                ->execute([$key, $value]);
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
        <div class="flex items-center gap-4 rounded-lg border border-dashed border-white/15 bg-black/20 p-4">
            <img src="<?= e(app_logo()) ?>" class="h-24 w-24 rounded-lg bg-zinc-950 object-contain p-2" alt="Logo">
            <input type="file" name="logo" accept="image/*" class="rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm">
        </div>
    </div>
    <label><span class="mb-1 block text-sm text-zinc-300">Nama Bengkel</span><input name="appName" value="<?= e(app_name()) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
    <label><span class="mb-1 block text-sm text-zinc-300">WhatsApp</span><input name="whatsapp" value="<?= e(app_setting('whatsapp', '')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
    <label><span class="mb-1 block text-sm text-zinc-300">Warna Tema</span><input type="color" name="primaryColor" value="<?= e(app_setting('primaryColor', '#dc2626')) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
    <label class="sm:col-span-2"><span class="mb-1 block text-sm text-zinc-300">Alamat</span><textarea name="address" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"><?= e(app_setting('address', '')) ?></textarea></label>
    <label class="sm:col-span-2"><span class="mb-1 block text-sm text-zinc-300">Footer Invoice</span><textarea name="invoiceFooter" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"><?= e(app_setting('invoiceFooter', 'Terima kasih.')) ?></textarea></label>
    <div class="sm:col-span-2"><button class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Simpan Settings</button></div>
</form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
