<?php
require_once __DIR__ . '/../../includes/crud.php';

run_crud('Supplier', 'suppliers', [
    'name' => ['label' => 'Nama Supplier'],
    'whatsapp' => ['label' => 'WhatsApp'],
    'address' => ['label' => 'Alamat', 'type' => 'textarea'],
    'notes' => ['label' => 'Catatan', 'type' => 'textarea'],
], [
    'name' => 'Supplier',
    'whatsapp' => 'WhatsApp',
    'address' => 'Alamat',
], ['search' => ['name', 'whatsapp', 'address']]);
