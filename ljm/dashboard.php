<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'Dashboard';

$todayRevenue = 1500000;
$todayServices = 12;
$lowStockItems = 3;
$pendingServices = 2;
$recentActivities = [];
$chartLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
$chartValues = [800000, 1250000, 990000, 1800000, 1500000, 2100000, 1700000];

try {
    $todayRevenue = (float) db()->query("SELECT COALESCE(SUM(total_amount),0) FROM service_orders WHERE DATE(order_date)=CURDATE() AND payment_status='Lunas'")->fetchColumn();
    $todayServices = (int) db()->query("SELECT COUNT(*) FROM service_orders WHERE DATE(order_date)=CURDATE()")->fetchColumn();
    $lowStockItems = (int) db()->query("SELECT COUNT(*) FROM products WHERE stock <= min_stock")->fetchColumn();
    $pendingServices = (int) db()->query("SELECT COUNT(*) FROM service_orders WHERE service_status IN ('Menunggu','Dikerjakan')")->fetchColumn();
    $recentActivities = db()->query("SELECT description, created_at FROM activity_logs ORDER BY id DESC LIMIT 6")->fetchAll();
    $chartRows = db()->query("SELECT DATE(order_date) label, COALESCE(SUM(total_amount),0) total FROM service_orders WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(order_date) ORDER BY DATE(order_date)")->fetchAll();
    if ($chartRows) {
        $chartLabels = array_column($chartRows, 'label');
        $chartValues = array_map('floatval', array_column($chartRows, 'total'));
    }
} catch (Throwable $e) {
    $recentActivities = [
        ['description' => 'Demo dashboard aktif', 'created_at' => date('Y-m-d H:i:s')],
        ['description' => 'Service ringan selesai', 'created_at' => date('Y-m-d H:i:s')],
    ];
}

require_once __DIR__ . '/includes/page_start.php';
?>
<section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <?php
    $cards = [
        ['Omzet Hari Ini', rupiah($todayRevenue), 'bg-red-600/15'],
        ['Service Hari Ini', (string) $todayServices, 'bg-sky-600/15'],
        ['Stok Menipis', (string) $lowStockItems, 'bg-amber-600/15'],
        ['Service Pending', (string) $pendingServices, 'bg-emerald-600/15'],
    ];
    foreach ($cards as [$label, $value, $bg]):
    ?>
        <div class="rounded-lg border border-white/10 <?= $bg ?> p-4">
            <p class="text-sm text-zinc-400"><?= e($label) ?></p>
            <p class="mt-3 text-2xl font-bold text-white"><?= e($value) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<section class="mt-5 overflow-hidden rounded-2xl border border-yellow-400/20 bg-gradient-to-r from-yellow-500/10 via-red-600/10 to-zinc-950 p-5">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-black uppercase tracking-wider text-yellow-200">Premium Version</p>
            <h2 class="mt-1 text-xl font-black text-white">Naikkan omzet bengkel dengan reminder dan broadcast otomatis</h2>
            <p class="mt-2 text-sm text-zinc-400">WhatsApp Marketing, Auto Reminder, AI Analytics, Multi Cabang, Cloud Backup, Absensi Teknisi, dan Customer App.</p>
        </div>
        <a href="<?= e(premium_upgrade_url()) ?>" target="_blank" rel="noreferrer" class="rounded-lg bg-red-600 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-red-500">Upgrade Premium</a>
    </div>
</section>

<section class="mt-5 grid gap-5 xl:grid-cols-[1.4fr_1fr]">
    <div class="rounded-lg border border-white/10 bg-white/[0.04] p-4">
        <h2 class="mb-4 font-semibold text-white">Grafik Omzet</h2>
        <canvas id="revenueChart" height="120"></canvas>
    </div>
    <div class="rounded-lg border border-white/10 bg-white/[0.04] p-4">
        <h2 class="mb-4 font-semibold text-white">Aktivitas Terbaru</h2>
        <div class="space-y-3">
            <?php foreach ($recentActivities as $activity): ?>
                <div class="rounded-lg bg-black/20 p-3">
                    <p class="text-sm text-white"><?= e($activity['description']) ?></p>
                    <p class="mt-1 text-xs text-zinc-500"><?= e($activity['created_at']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ([['Pelanggan','modules/customers/index.php'],['Service','modules/orders/index.php'],['Sparepart','modules/products/index.php'],['Laporan','modules/invoice/index.php']] as [$label, $link]): ?>
        <a href="<?= url_path($link) ?>" class="rounded-lg border border-white/10 bg-zinc-900/70 p-4 transition hover:border-red-500/40">
            <p class="font-semibold text-white"><?= e($label) ?></p>
            <p class="mt-1 text-sm text-zinc-500">Buka modul <?= e(strtolower($label)) ?></p>
        </a>
    <?php endforeach; ?>
</section>

<script>
new Chart(document.getElementById('revenueChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($chartLabels) ?>,
    datasets: [{
      label: 'Omzet',
      data: <?= json_encode($chartValues) ?>,
      borderColor: '#ef4444',
      backgroundColor: 'rgba(239,68,68,.15)',
      fill: true,
      tension: .35
    }]
  },
  options: {
    plugins: { legend: { labels: { color: '#d4d4d8' } } },
    scales: {
      x: { ticks: { color: '#a1a1aa' }, grid: { color: '#27272a' } },
      y: { ticks: { color: '#a1a1aa' }, grid: { color: '#27272a' } }
    }
  }
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
