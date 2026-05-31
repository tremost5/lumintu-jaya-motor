<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_login();

function run_crud(string $title, string $table, array $fields, array $columns, array $options = []): void
{
    $pageTitle = $title;
    $primary = $options['primary'] ?? 'id';
    $searchColumns = $options['search'] ?? array_keys($columns);
    $where = $options['where'] ?? '';
    $whereParams = $options['whereParams'] ?? [];
    $currentPath = ltrim(str_replace(rtrim(BASE_PATH, '/') . '/', '', $_SERVER['SCRIPT_NAME']), '/');

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? 'save';
            if ($action === 'delete') {
                $id = (int) $_POST[$primary];
                db()->prepare("DELETE FROM {$table} WHERE {$primary}=?")->execute([$id]);
                log_activity('delete', $table, "{$title} #{$id} dihapus");
                flash_set('success', 'Data berhasil dihapus.');
                redirect_to($currentPath);
            }

            $data = [];
            foreach ($fields as $name => $meta) {
                if (($meta['type'] ?? 'text') === 'file') {
                    $uploaded = upload_file($name, $meta['folder'] ?? 'customers');
                    if ($uploaded) {
                        $data[$name] = $uploaded;
                    }
                    continue;
                }
                if ($name === 'password') {
                    if (!empty($_POST[$name])) {
                        $data[$name] = password_hash((string) $_POST[$name], PASSWORD_BCRYPT);
                    }
                    continue;
                }
                $data[$name] = $_POST[$name] ?? null;
            }

            if (!empty($options['fixed'])) {
                $data = array_merge($data, $options['fixed']);
            }

            $id = (int) ($_POST[$primary] ?? 0);
            if ($id > 0) {
                if (!$data) {
                    flash_set('info', 'Tidak ada perubahan data yang disimpan.');
                    redirect_to($currentPath);
                }
                $sets = implode(',', array_map(fn($key) => "{$key}=?", array_keys($data)));
                db()->prepare("UPDATE {$table} SET {$sets} WHERE {$primary}=?")->execute([...array_values($data), $id]);
                log_activity('update', $table, "{$title} #{$id} diperbarui");
                flash_set('success', 'Data berhasil diperbarui.');
            } else {
                if (!$data) {
                    throw new RuntimeException('Tidak ada data untuk disimpan.');
                }
                $cols = implode(',', array_keys($data));
                $marks = implode(',', array_fill(0, count($data), '?'));
                db()->prepare("INSERT INTO {$table} ({$cols}) VALUES ({$marks})")->execute(array_values($data));
                log_activity('create', $table, "{$title} baru dibuat");
                flash_set('success', 'Data berhasil ditambahkan.');
            }
            redirect_to($currentPath);
        }

        $keyword = trim($_GET['q'] ?? '');
        $filters = [];
        $params = $whereParams;
        if ($where) {
            $filters[] = $where;
        }
        if ($keyword !== '' && $searchColumns) {
            $filters[] = '(' . implode(' OR ', array_map(fn($col) => "{$col} LIKE ?", $searchColumns)) . ')';
            foreach ($searchColumns as $_) {
                $params[] = "%{$keyword}%";
            }
        }
        $sqlWhere = $filters ? 'WHERE ' . implode(' AND ', $filters) : '';
        $stmt = db()->prepare("SELECT * FROM {$table} {$sqlWhere} ORDER BY {$primary} DESC LIMIT 100");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
    } catch (Throwable $e) {
        $rows = [];
        log_error($e, "CRUD: {$table}");
        flash_set('error', $e->getMessage());
    }

    require __DIR__ . '/page_start.php';
    ?>
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white"><?= e($title) ?></h1>
            <p class="text-sm text-zinc-400">Kelola data <?= e(strtolower($title)) ?>.</p>
        </div>
        <form class="flex gap-2">
            <input name="q" value="<?= e($keyword ?? '') ?>" placeholder="Cari..." class="h-10 rounded-lg border border-white/10 bg-black/30 px-3 text-sm outline-none">
            <button class="rounded-lg bg-white/10 px-4 text-sm hover:bg-white/15">Cari</button>
        </form>
    </div>
    <div class="grid gap-5 xl:grid-cols-[1fr_1.5fr]">
        <form method="post" enctype="multipart/form-data" class="rounded-lg border border-white/10 bg-white/[0.04] p-4">
            <h2 class="mb-4 font-semibold text-white">Tambah / Edit</h2>
            <input type="hidden" name="<?= e($primary) ?>" id="crud-id">
            <div class="grid gap-3">
                <?php foreach ($fields as $name => $meta): ?>
                    <label>
                        <span class="mb-1 block text-sm text-zinc-300"><?= e($meta['label']) ?></span>
                        <?php if (($meta['type'] ?? 'text') === 'textarea'): ?>
                            <textarea name="<?= e($name) ?>" id="field-<?= e($name) ?>" rows="3" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm outline-none"></textarea>
                        <?php elseif (($meta['type'] ?? 'text') === 'select'): ?>
                            <select name="<?= e($name) ?>" id="field-<?= e($name) ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm outline-none">
                                <?php foreach ($meta['options'] as $value => $label): ?>
                                    <option value="<?= e((string) $value) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input name="<?= e($name) ?>" id="field-<?= e($name) ?>" type="<?= e($meta['type'] ?? 'text') ?>" class="h-10 w-full rounded-lg border border-white/10 bg-black/30 px-3 text-sm outline-none">
                        <?php endif; ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <button class="mt-4 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Simpan</button>
        </form>
        <div class="overflow-hidden rounded-lg border border-white/10 bg-zinc-950">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-white/[0.04] text-xs uppercase text-zinc-400">
                    <tr>
                        <?php foreach ($columns as $label): ?><th class="px-4 py-3"><?= e($label) ?></th><?php endforeach; ?>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                    <?php foreach ($rows as $row): ?>
                        <tr class="text-zinc-200">
                            <?php foreach (array_keys($columns) as $col): ?>
                                <td class="whitespace-nowrap px-4 py-3"><?= e((string) ($row[$col] ?? '-')) ?></td>
                            <?php endforeach; ?>
                            <td class="px-4 py-3 text-right">
                                <button type="button" class="rounded-lg bg-white/10 px-3 py-1 text-xs" onclick='fillCrud(<?= json_encode($row, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>Edit</button>
                                <form method="post" class="inline" data-confirm="Hapus data ini?">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="<?= e($primary) ?>" value="<?= e((string) $row[$primary]) ?>">
                                    <button class="rounded-lg bg-red-950 px-3 py-1 text-xs text-red-100">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
    function fillCrud(row) {
      document.getElementById('crud-id').value = row['<?= e($primary) ?>'] || '';
      <?php foreach (array_keys($fields) as $name): ?>
      if (document.getElementById('field-<?= e($name) ?>') && row['<?= e($name) ?>'] !== undefined && document.getElementById('field-<?= e($name) ?>').type !== 'file') {
        document.getElementById('field-<?= e($name) ?>').value = row['<?= e($name) ?>'] ?? '';
      }
      <?php endforeach; ?>
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    </script>
    <?php
    require __DIR__ . '/footer.php';
}
