<header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-white/10 bg-zinc-950/90 px-4 backdrop-blur lg:ml-72 lg:px-6">
    <div class="flex items-center gap-3">
        <button class="rounded-lg border border-white/10 px-3 py-2 text-xs font-bold text-zinc-200 lg:hidden" @click="sidebarOpen=true">Menu</button>
        <div>
            <p class="text-sm font-semibold text-white"><?= e($pageTitle ?? APP_SYSTEM_NAME) ?></p>
            <p class="text-xs text-zinc-500"><?= e(app_name()) ?></p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-white"><?= e($user['full_name'] ?? '-') ?></p>
            <p class="text-xs text-zinc-500"><?= e($user['email'] ?? '-') ?></p>
        </div>
        <img src="<?= e(($user['photo'] ?? '') ?: app_logo()) ?>" class="h-10 w-10 rounded-full border border-white/10 bg-zinc-900 object-cover p-1" alt="Avatar">
        <a href="<?= url_path('logout.php') ?>" class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm text-zinc-200 hover:bg-white/10">Logout</a>
    </div>
</header>
