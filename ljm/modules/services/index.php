<?php
require_once __DIR__ . '/../../includes/crud.php';

run_crud('Jenis Jasa', 'services', [
    'name' => ['label' => 'Nama Jasa'],
    'price' => ['label' => 'Harga', 'type' => 'number'],
    'description' => ['label' => 'Deskripsi', 'type' => 'textarea'],
    'is_active' => ['label' => 'Status', 'type' => 'select', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']],
], [
    'name' => 'Jasa',
    'price' => 'Harga',
    'is_active' => 'Status',
], ['search' => ['name', 'description']]);
