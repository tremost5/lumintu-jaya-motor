<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();
$pageTitle = 'Invoice';
$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare(
    'SELECT so.*, c.name customer_name, c.whatsapp, c.plate_number, c.motor_brand, c.motor_type, t.name technician_name, u.full_name cashier_name
     FROM service_orders so
     LEFT JOIN customers c ON c.id=so.customer_id
     LEFT JOIN technicians t ON t.id=so.technician_id
     LEFT JOIN users u ON u.id=so.cashier_id
     WHERE so.id=?'
);
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    redirect_to('modules/orders/index.php');
}
$itemsStmt = db()->prepare('SELECT item_type, item_name, qty, price, subtotal FROM service_order_items WHERE service_order_id=? ORDER BY id');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();
require_once __DIR__ . '/../../includes/page_start.php';
?>
<div class="no-print mb-4 flex justify-end">
    <button onclick="window.print()" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white">Print Invoice</button>
</div>
<div class="invoice-paper mx-auto max-w-sm rounded-lg border border-white/10 bg-white p-4 text-zinc-950 shadow-2xl">
    <div class="text-center text-xs">
        <img src="<?= e(app_logo()) ?>" class="mx-auto h-14 w-14 object-contain" alt="Logo">
        <h1 class="mt-2 text-base font-black"><?= e(app_name()) ?></h1>
        <p><?= e(app_setting('address', 'Alamat bengkel')) ?></p>
        <p>WA <?= e(app_setting('whatsapp', '-')) ?></p>
    </div>
    <div class="my-3 border-t border-dashed border-zinc-500"></div>
    <div class="text-xs leading-relaxed">
        <p>No: <?= e($order['invoice_number']) ?></p>
        <p>Pelanggan: <?= e($order['customer_name']) ?></p>
        <p>Motor: <?= e(trim(($order['motor_brand'] ?? '') . ' ' . ($order['motor_type'] ?? ''))) ?></p>
        <p>Plat: <?= e($order['plate_number']) ?></p>
        <p>Kasir: <?= e($order['cashier_name'] ?? '-') ?></p>
        <p>Teknisi: <?= e($order['technician_name'] ?? '-') ?></p>
    </div>
    <div class="my-3 border-t border-dashed border-zinc-500"></div>
    <div class="text-xs">
        <?php foreach ($items as $item): ?>
            <div class="mb-2">
                <p class="font-semibold"><?= e($item['item_name']) ?></p>
                <div class="flex justify-between"><span><?= e((string) $item['qty']) ?> x <?= rupiah($item['price']) ?></span><span><?= rupiah($item['subtotal']) ?></span></div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="my-3 border-t border-dashed border-zinc-500"></div>
    <div class="flex justify-between text-sm font-black"><span>Grand Total</span><span><?= rupiah($order['total_amount']) ?></span></div>
    <p class="mt-2 text-xs">Status: <?= e($order['payment_status']) ?> / <?= e($order['service_status']) ?></p>
    <div class="my-3 border-t border-dashed border-zinc-500"></div>
    <p class="text-center text-xs"><?= e(app_setting('invoiceFooter', 'Terima kasih.')) ?></p>
    <?php if (APP_SHOW_CREDIT): ?><p class="mt-2 text-center text-[10px] text-zinc-500"><?= e(APP_CREDIT_TEXT) ?></p><?php endif; ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
