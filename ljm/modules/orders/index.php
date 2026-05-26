<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
$pageTitle = 'Service Order';

function next_invoice_number(): string
{
    $prefix = 'INV-' . date('Ymd');
    $stmt = db()->prepare("SELECT COUNT(*) FROM service_orders WHERE invoice_number LIKE ?");
    $stmt->execute([$prefix . '%']);
    return $prefix . '-' . str_pad((string) (((int) $stmt->fetchColumn()) + 1), 4, '0', STR_PAD_LEFT);
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $invoice = next_invoice_number();
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $total = 0;

        $service = null;
        if ($serviceId) {
            $stmt = db()->prepare('SELECT * FROM services WHERE id=?');
            $stmt->execute([$serviceId]);
            $service = $stmt->fetch();
            $total += (float) ($service['price'] ?? 0);
        }

        $product = null;
        if ($productId) {
            $stmt = db()->prepare('SELECT * FROM products WHERE id=?');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            $total += ((float) ($product['sell_price'] ?? 0)) * $qty;
        }

        $before = upload_file('before_photo', 'service');
        $after = upload_file('after_photo', 'service');

        db()->beginTransaction();
        $stmt = db()->prepare(
            'INSERT INTO service_orders (invoice_number, order_date, customer_id, technician_id, cashier_id, complaint, total_amount, payment_status, service_status, before_photo, after_photo, created_by)
             VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $invoice,
            $_POST['customer_id'],
            $_POST['technician_id'] ?: null,
            current_user()['id'],
            $_POST['complaint'] ?? '',
            $total,
            $_POST['payment_status'] ?? 'Belum Lunas',
            $_POST['service_status'] ?? 'Menunggu',
            $before,
            $after,
            current_user()['id'],
        ]);
        $orderId = (int) db()->lastInsertId();

        if ($service) {
            db()->prepare('INSERT INTO service_order_items (service_order_id, item_type, reference_id, name, quantity, price, subtotal) VALUES (?, "service", ?, ?, 1, ?, ?)')
                ->execute([$orderId, $service['id'], $service['name'], $service['price'], $service['price']]);
        }
        if ($product) {
            $subtotal = (float) $product['sell_price'] * $qty;
            db()->prepare('INSERT INTO service_order_items (service_order_id, item_type, reference_id, name, quantity, price, subtotal) VALUES (?, "product", ?, ?, ?, ?, ?)')
                ->execute([$orderId, $product['id'], $product['name'], $qty, $product['sell_price'], $subtotal]);
            db()->prepare('UPDATE products SET stock = stock - ? WHERE id=?')->execute([$qty, $product['id']]);
        }

        db()->prepare('INSERT INTO invoices (service_order_id, invoice_number, grand_total, payment_status) VALUES (?, ?, ?, ?)')
            ->execute([$orderId, $invoice, $total, $_POST['payment_status'] ?? 'Belum Lunas']);
        log_activity('create', 'service_orders', current_user()['full_name'] . " membuat invoice {$invoice}");
        db()->commit();

        flash_set('success', 'Service order berhasil dibuat.');
        redirect_to('modules/invoice/show.php?id=' . $orderId);
    }
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    flash_set('error', $e->getMessage());
}

$customers = db()->query('SELECT id, name, plate_number FROM customers ORDER BY name')->fetchAll();
$technicians = db()->query('SELECT id, name FROM technicians WHERE is_active=1 ORDER BY name')->fetchAll();
$services = db()->query('SELECT id, name, price FROM services WHERE is_active=1 ORDER BY name')->fetchAll();
$products = db()->query('SELECT id, name, sell_price, stock FROM products ORDER BY name')->fetchAll();
$orders = db()->query(
    'SELECT so.*, c.name customer_name, t.name technician_name, u.full_name cashier_name
     FROM service_orders so
     LEFT JOIN customers c ON c.id=so.customer_id
     LEFT JOIN technicians t ON t.id=so.technician_id
     LEFT JOIN users u ON u.id=so.cashier_id
     ORDER BY so.id DESC LIMIT 50'
)->fetchAll();

require_once __DIR__ . '/../../includes/page_start.php';
?>
<div class="grid gap-5 xl:grid-cols-[1fr_1.4fr]">
    <form method="post" enctype="multipart/form-data" class="rounded-lg border border-white/10 bg-white/[0.04] p-4">
        <h2 class="mb-4 font-semibold text-white">Buat Service Order</h2>
        <div class="grid gap-3">
            <label><span class="mb-1 block text-sm text-zinc-300">Pelanggan</span><select name="customer_id" required class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><?php foreach ($customers as $c): ?><option value="<?= e((string) $c['id']) ?>"><?= e($c['name'] . ' - ' . $c['plate_number']) ?></option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Teknisi</span><select name="technician_id" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option value="">- Pilih -</option><?php foreach ($technicians as $t): ?><option value="<?= e((string) $t['id']) ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Keluhan</span><textarea name="complaint" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"></textarea></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Jasa</span><select name="service_id" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option value="">- Pilih jasa -</option><?php foreach ($services as $s): ?><option value="<?= e((string) $s['id']) ?>"><?= e($s['name']) ?> - <?= rupiah($s['price']) ?></option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Sparepart</span><select name="product_id" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option value="">- Pilih sparepart -</option><?php foreach ($products as $p): ?><option value="<?= e((string) $p['id']) ?>"><?= e($p['name']) ?> - <?= rupiah($p['sell_price']) ?> (<?= e((string) $p['stock']) ?>)</option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Qty Sparepart</span><input type="number" name="quantity" value="1" min="1" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"></label>
            <div class="grid gap-3 sm:grid-cols-2">
                <label><span class="mb-1 block text-sm text-zinc-300">Foto Before</span><input type="file" name="before_photo" accept="image/*" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"></label>
                <label><span class="mb-1 block text-sm text-zinc-300">Foto After</span><input type="file" name="after_photo" accept="image/*" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"></label>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <select name="payment_status" class="h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option>Belum Lunas</option><option>Lunas</option></select>
                <select name="service_status" class="h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option>Menunggu</option><option>Dikerjakan</option><option>Selesai</option><option>Sudah Diambil</option></select>
            </div>
        </div>
        <button class="mt-4 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Buat Invoice</button>
    </form>
    <div class="overflow-hidden rounded-lg border border-white/10 bg-zinc-950">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-white/[0.04] text-xs uppercase text-zinc-400"><tr><th class="px-4 py-3">Invoice</th><th class="px-4 py-3">Pelanggan</th><th class="px-4 py-3">Kasir</th><th class="px-4 py-3">Teknisi</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-white/10">
                <?php foreach ($orders as $o): ?>
                    <tr><td class="px-4 py-3"><?= e($o['invoice_number']) ?></td><td class="px-4 py-3"><?= e($o['customer_name']) ?></td><td class="px-4 py-3"><?= e($o['cashier_name']) ?></td><td class="px-4 py-3"><?= e($o['technician_name']) ?></td><td class="px-4 py-3"><?= rupiah($o['total_amount']) ?></td><td class="px-4 py-3"><a class="rounded-lg bg-white/10 px-3 py-1 text-xs" href="<?= url_path('modules/invoice/show.php?id=' . $o['id']) ?>">Invoice</a></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
