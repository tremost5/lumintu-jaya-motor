<?php
require_once __DIR__ . '/../../includes/crud.php';

run_crud('Teknisi', 'technicians', [
    'name' => ['label' => 'Nama'],
    'phone' => ['label' => 'No HP'],
    'address' => ['label' => 'Alamat', 'type' => 'textarea'],
    'photo' => ['label' => 'Foto', 'type' => 'file', 'folder' => 'customers'],
    'is_active' => ['label' => 'Status', 'type' => 'select', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']],
], [
    'name' => 'Nama',
    'phone' => 'No HP',
    'is_active' => 'Status',
], ['search' => ['name', 'phone']]);
