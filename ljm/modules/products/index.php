<?php
require_once __DIR__ . '/../../includes/crud.php';

run_crud('Stock Barang', 'products', [
    'name' => ['label' => 'Nama Barang'],
    'category' => ['label' => 'Kategori'],
    'stock' => ['label' => 'Stock', 'type' => 'number'],
    'min_stock' => ['label' => 'Minimum Stock', 'type' => 'number'],
    'cost_price' => ['label' => 'Harga Modal', 'type' => 'number'],
    'sell_price' => ['label' => 'Harga Jual', 'type' => 'number'],
    'supplier' => ['label' => 'Supplier'],
], [
    'name' => 'Barang',
    'category' => 'Kategori',
    'stock' => 'Stock',
    'sell_price' => 'Harga Jual',
    'supplier' => 'Supplier',
], ['search' => ['name', 'category', 'supplier']]);
