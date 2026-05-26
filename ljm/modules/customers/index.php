<?php
require_once __DIR__ . '/../../includes/crud.php';

run_crud('Data Pelanggan', 'customers', [
    'name' => ['label' => 'Nama'],
    'whatsapp' => ['label' => 'WhatsApp'],
    'plate_number' => ['label' => 'Plat Nomor'],
    'motor_brand' => ['label' => 'Merk Motor'],
    'motor_type' => ['label' => 'Tipe Motor'],
    'motor_color' => ['label' => 'Warna Motor'],
    'kilometer' => ['label' => 'Kilometer', 'type' => 'number'],
    'vehicle_photo' => ['label' => 'Foto Kendaraan', 'type' => 'file', 'folder' => 'customers'],
], [
    'name' => 'Nama',
    'whatsapp' => 'WhatsApp',
    'plate_number' => 'Plat',
    'motor_type' => 'Motor',
    'kilometer' => 'KM',
], ['search' => ['name', 'whatsapp', 'plate_number', 'motor_brand', 'motor_type']]);
