<?php
$role = $user['role'] ?? 'Kasir';
$license = license_status();
$menus = [
    ['Dashboard', 'dashboard.php', 'Owner,Admin,Kasir,Teknisi'],
    ['Pelanggan', 'modules/customers/index.php', 'Owner,Admin,Kasir,Teknisi'],
    ['Service Order', 'modules/orders/index.php', 'Owner,Admin,Kasir,Teknisi'],
    ['Stock Barang', 'modules/products/index.php', 'Owner,Admin,Kasir'],
    ['Jenis Jasa', 'modules/services/index.php', 'Owner,Admin,Kasir'],
    ['Teknisi', 'modules/technicians/index.php', 'Owner,Admin'],
    ['Supplier', 'modules/suppliers/index.php', 'Owner,Admin'],
    ['Akun Kasir', 'modules/users/index.php', 'Owner,Admin'],
    ['Aktivasi Premium', 'modules/license/index.php', 'Owner,Admin'],
    ['Settings', 'modules/settings/index.php', 'Owner,Admin'],
];
$premiumMenus = [
    ['WhatsApp Marketing', 'modules/whatsapp/index.php'],
    ['Auto Reminder', 'modules/premium/index.php?feature=auto-reminder'],
    ['AI Analytics', 'modules/premium/index.php?feature=ai-analytics'],
    ['Multi Cabang', 'modules/premium/index.php?feature=multi-cabang'],
    ['Cloud Backup', 'modules/premium/index.php?feature=cloud-backup'],
    ['Absensi Teknisi', 'modules/premium/index.php?feature=absensi-teknisi'],
    ['Customer App', 'modules/premium/index.php?feature=customer-app'],
];
?>
<aside
    class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col border-r border-white/10 bg-zinc-950/95 p-4 shadow-2xl transition lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex items-center justify-between">
        <a href="<?= url_path('dashboard.php') ?>" class="flex min-w-0 items-center gap-3">
            <img src="<?= e(app_logo()) ?>" class="h-11 w-11 shrink-0 rounded-lg bg-red-600/10 object-contain p-1" alt="Logo">
            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-white"><?= e(app_name()) ?></p>
                <p class="text-xs text-zinc-500">Workshop System</p>
            </div>
        </a>
        <button class="rounded-lg p-2 text-zinc-400 lg:hidden" @click="sidebarOpen=false">x</button>
    </div>

    <div class="mt-4 rounded-xl border <?= $license['active'] ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-100' : 'border-red-400/20 bg-red-500/10 text-red-100' ?> px-3 py-2 text-xs font-bold">
        <?= e($license['label']) ?>
    </div>

    <div class="mt-5 flex-1 overflow-y-auto pr-1">
        <nav class="space-y-1">
            <?php foreach ($menus as [$label, $path, $roles]): ?>
                <?php if (in_array($role, explode(',', $roles), true)): ?>
                    <a href="<?= url_path($path) ?>" @click="sidebarOpen=false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-400 transition hover:bg-white/5 hover:text-white">
                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                        <?= e($label) ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="mt-6 rounded-2xl border border-yellow-400/20 bg-gradient-to-br from-yellow-500/10 via-red-600/10 to-zinc-950 p-3 shadow-lg shadow-red-950/20">
            <p class="mb-3 flex items-center gap-2 text-xs font-black uppercase tracking-wide text-yellow-200">
                <span>Premium</span> Features
            </p>
            <div class="space-y-1">
                <?php foreach ($premiumMenus as [$label, $path]): ?>
                    <a href="<?= url_path($path) ?>" <?= $license['active'] ? 'data-premium-open="1"' : '' ?> @click="sidebarOpen=false" class="premium-link flex items-center justify-between rounded-lg px-3 py-2 text-xs font-semibold text-zinc-300 transition hover:bg-white/10 hover:text-white">
                        <span><?= e($label) ?></span>
                        <?php if (!$license['active']): ?><span class="text-yellow-200">Lock</span><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="mt-4 rounded-lg border border-white/10 bg-white/[0.03] p-3">
        <p class="text-xs text-zinc-500">Login sebagai</p>
        <p class="truncate text-sm font-semibold text-white"><?= e($user['full_name'] ?? '-') ?></p>
        <p class="text-xs text-red-200"><?= e($role) ?></p>
    </div>
</aside>
