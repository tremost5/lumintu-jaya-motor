<?php
$role = $user['role'] ?? 'Kasir';
$menus = [
    ['Dashboard', 'dashboard.php', 'Owner,Admin,Kasir,Teknisi'],
    ['Pelanggan', 'modules/customers/index.php', 'Owner,Admin,Kasir,Teknisi'],
    ['Service Order', 'modules/orders/index.php', 'Owner,Admin,Kasir,Teknisi'],
    ['Stock Barang', 'modules/products/index.php', 'Owner,Admin,Kasir'],
    ['Jenis Jasa', 'modules/services/index.php', 'Owner,Admin,Kasir'],
    ['Teknisi', 'modules/technicians/index.php', 'Owner,Admin'],
    ['Supplier', 'modules/suppliers/index.php', 'Owner,Admin'],
    ['Akun Kasir', 'modules/users/index.php', 'Owner,Admin'],
    ['Settings', 'modules/settings/index.php', 'Owner,Admin'],
];
?>
<aside
    class="fixed inset-y-0 left-0 z-40 w-72 border-r border-white/10 bg-zinc-950/95 p-4 shadow-2xl transition lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex items-center justify-between">
        <a href="<?= url_path('dashboard.php') ?>" class="flex items-center gap-3">
            <img src="<?= e(app_logo()) ?>" class="h-11 w-11 rounded-lg bg-red-600/10 object-contain p-1" alt="Logo">
            <div>
                <p class="text-sm font-bold text-white"><?= e(app_name()) ?></p>
                <p class="text-xs text-zinc-500">Workshop System</p>
            </div>
        </a>
        <button class="rounded-lg p-2 text-zinc-400 lg:hidden" @click="sidebarOpen=false">x</button>
    </div>
    <nav class="mt-7 space-y-1">
        <?php foreach ($menus as [$label, $path, $roles]): ?>
            <?php if (in_array($role, explode(',', $roles), true)): ?>
                <a href="<?= url_path($path) ?>" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-400 transition hover:bg-white/5 hover:text-white">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                    <?= e($label) ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <div class="absolute bottom-4 left-4 right-4 rounded-lg border border-white/10 bg-white/[0.03] p-3">
        <p class="text-xs text-zinc-500">Login sebagai</p>
        <p class="text-sm font-semibold text-white"><?= e($user['full_name'] ?? '-') ?></p>
        <p class="text-xs text-red-200"><?= e($role) ?></p>
    </div>
</aside>
