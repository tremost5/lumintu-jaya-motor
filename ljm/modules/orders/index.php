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
        $productIds = $_POST['product_id'] ?? [];
        $productQtys = $_POST['product_qty'] ?? [];
        $serviceIds = $_POST['service_id'] ?? [];
        $customerId = (int) ($_POST['customer_id'] ?? 0);
        $technicianId = (int) ($_POST['technician_id'] ?? 0);
        $paymentStatus = in_array($_POST['payment_status'] ?? 'Belum Lunas', ['Belum Lunas', 'Lunas'], true) ? $_POST['payment_status'] : 'Belum Lunas';
        $serviceStatus = in_array($_POST['service_status'] ?? 'Menunggu', ['Menunggu', 'Dikerjakan', 'Selesai', 'Sudah Diambil'], true) ? $_POST['service_status'] : 'Menunggu';
        $complaint = trim((string) ($_POST['complaint'] ?? ''));

        if ($customerId <= 0) {
            throw new RuntimeException('Pilih pelanggan terlebih dahulu.');
        }

        $items = [];
        $total = 0;

        foreach ($serviceIds as $serviceId) {
            $serviceId = (int) $serviceId;
            if ($serviceId <= 0) {
                continue;
            }
            $stmt = db()->prepare('SELECT id, name, price FROM services WHERE id=? AND is_active=1');
            $stmt->execute([$serviceId]);
            $service = $stmt->fetch();
            if (!$service) {
                continue;
            }
            $subtotal = (float) $service['price'];
            $items[] = [
                'type' => 'service',
                'name' => $service['name'],
                'qty' => 1,
                'price' => (float) $service['price'],
                'subtotal' => $subtotal,
                'product_id' => null,
            ];
            $total += $subtotal;
        }

        foreach ($productIds as $index => $productId) {
            $productId = (int) $productId;
            $qty = max(1, (int) ($productQtys[$index] ?? 1));
            if ($productId <= 0) {
                continue;
            }
            $stmt = db()->prepare('SELECT id, name, sell_price, stock FROM products WHERE id=?');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            if (!$product) {
                continue;
            }
            if ((int) $product['stock'] < $qty) {
                throw new RuntimeException('Stok ' . $product['name'] . ' tidak mencukupi.');
            }
            $subtotal = (float) $product['sell_price'] * $qty;
            $items[] = [
                'type' => 'product',
                'name' => $product['name'],
                'qty' => $qty,
                'price' => (float) $product['sell_price'],
                'subtotal' => $subtotal,
                'product_id' => (int) $product['id'],
            ];
            $total += $subtotal;
        }

        if (!$items) {
            throw new RuntimeException('Tambahkan minimal satu sparepart atau jasa.');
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
            $customerId,
            $technicianId > 0 ? $technicianId : null,
            current_user()['id'],
            $complaint,
            $total,
            $paymentStatus,
            $serviceStatus,
            $before,
            $after,
            current_user()['id'],
        ]);
        $orderId = (int) db()->lastInsertId();

        $itemStmt = db()->prepare('INSERT INTO service_order_items (service_order_id, item_type, item_name, qty, price, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($items as $item) {
            $itemStmt->execute([$orderId, $item['type'], $item['name'], $item['qty'], $item['price'], $item['subtotal']]);
            if ($item['type'] === 'product' && $item['product_id']) {
                db()->prepare('UPDATE products SET stock = stock - ? WHERE id=?')->execute([$item['qty'], $item['product_id']]);
                db()->prepare('INSERT INTO stock_movements (product_id, movement_type, quantity, notes, created_by) VALUES (?, "keluar", ?, ?, ?)')
                    ->execute([$item['product_id'], $item['qty'], 'Dipakai invoice ' . $invoice, current_user()['id']]);
            }
        }

        db()->prepare('INSERT INTO invoices (service_order_id, invoice_number, grand_total, payment_status) VALUES (?, ?, ?, ?)')
            ->execute([$orderId, $invoice, $total, $paymentStatus]);
        log_activity('create', 'service_orders', current_user()['full_name'] . " membuat invoice {$invoice}");
        db()->commit();

        flash_set('success', 'Service order berhasil dibuat.');
        redirect_to('modules/invoice/show.php?id=' . $orderId);
    }
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    log_error($e, 'service_order');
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
    <form method="post" enctype="multipart/form-data" class="rounded-xl border border-white/10 bg-white/[0.04] p-4">
        <h2 class="mb-4 font-semibold text-white">Buat Service Order</h2>
        <div class="grid gap-3">
            <label><span class="mb-1 block text-sm text-zinc-300">Pelanggan</span><select name="customer_id" required class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><?php foreach ($customers as $c): ?><option value="<?= e((string) $c['id']) ?>"><?= e($c['name'] . ' - ' . $c['plate_number']) ?></option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Teknisi</span><select name="technician_id" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option value="">- Pilih -</option><?php foreach ($technicians as $t): ?><option value="<?= e((string) $t['id']) ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></label>
            <label><span class="mb-1 block text-sm text-zinc-300">Keluhan</span><textarea name="complaint" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"></textarea></label>

            <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-white">Sparepart</p>
                    <button type="button" id="addProductRow" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-500">+ Tambah Sparepart</button>
                </div>
                <div id="productRows" class="space-y-2"></div>
            </div>

            <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-white">Jasa Service</p>
                    <button type="button" id="addServiceRow" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold text-white hover:bg-white/15">+ Tambah Jasa</button>
                </div>
                <div id="serviceRows" class="space-y-2"></div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <label><span class="mb-1 block text-sm text-zinc-300">Foto Before</span><input type="file" name="before_photo" accept="image/*" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"></label>
                <label><span class="mb-1 block text-sm text-zinc-300">Foto After</span><input type="file" name="after_photo" accept="image/*" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm"></label>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <select name="payment_status" class="h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option>Belum Lunas</option><option>Lunas</option></select>
                <select name="service_status" class="h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><option>Menunggu</option><option>Dikerjakan</option><option>Selesai</option><option>Sudah Diambil</option></select>
            </div>
            <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-3">
                <p class="text-xs text-zinc-400">Estimasi Total</p>
                <p id="orderTotal" class="mt-1 text-2xl font-black text-white">Rp 0</p>
            </div>
        </div>
        <button class="mt-4 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Buat Invoice</button>
    </form>
    <div class="overflow-hidden rounded-xl border border-white/10 bg-zinc-950">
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

<script>
const products = <?= json_encode($products, JSON_UNESCAPED_UNICODE) ?>;
const services = <?= json_encode($services, JSON_UNESCAPED_UNICODE) ?>;
const rupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);

function optionList(items, labelKey, priceKey, stockKey = null) {
    return '<option value="">- Pilih -</option>' + items.map((item) => {
        const stock = stockKey ? ` (stok ${item[stockKey]})` : '';
        return `<option value="${item.id}" data-price="${item[priceKey]}">${item[labelKey]} - ${rupiah(Number(item[priceKey]))}${stock}</option>`;
    }).join('');
}

function addProductRow() {
    const row = document.createElement('div');
    row.className = 'grid gap-2 rounded-lg border border-white/10 bg-zinc-950/80 p-2 sm:grid-cols-[1fr_80px_40px]';
    row.innerHTML = `<select name="product_id[]" class="item-select h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm">${optionList(products, 'name', 'sell_price', 'stock')}</select><input type="number" name="product_qty[]" value="1" min="1" class="item-qty h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm"><button type="button" class="remove-row rounded-lg bg-white/10 text-sm text-white">x</button>`;
    document.getElementById('productRows').appendChild(row);
    bindRow(row);
}

function addServiceRow() {
    const row = document.createElement('div');
    row.className = 'grid gap-2 rounded-lg border border-white/10 bg-zinc-950/80 p-2 sm:grid-cols-[1fr_40px]';
    row.innerHTML = `<select name="service_id[]" class="item-select h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm">${optionList(services, 'name', 'price')}</select><button type="button" class="remove-row rounded-lg bg-white/10 text-sm text-white">x</button>`;
    document.getElementById('serviceRows').appendChild(row);
    bindRow(row);
}

function bindRow(row) {
    row.querySelectorAll('select,input').forEach((input) => input.addEventListener('change', updateTotal));
    row.querySelector('.remove-row').addEventListener('click', () => {
        row.remove();
        updateTotal();
    });
    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('#productRows > div').forEach((row) => {
        const select = row.querySelector('select');
        const qty = Number(row.querySelector('input').value || 1);
        total += Number(select.selectedOptions[0]?.dataset.price || 0) * qty;
    });
    document.querySelectorAll('#serviceRows > div').forEach((row) => {
        const select = row.querySelector('select');
        total += Number(select.selectedOptions[0]?.dataset.price || 0);
    });
    document.getElementById('orderTotal').textContent = rupiah(total);
}

document.getElementById('addProductRow').addEventListener('click', addProductRow);
document.getElementById('addServiceRow').addEventListener('click', addServiceRow);
addServiceRow();
addProductRow();
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
