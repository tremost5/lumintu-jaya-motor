<?php
require_once __DIR__ . '/../../includes/crud.php';

run_crud('Akun Kasir & User', 'users', [
    'full_name' => ['label' => 'Nama Lengkap'],
    'email' => ['label' => 'Email', 'type' => 'email'],
    'password' => ['label' => 'Password', 'type' => 'password'],
    'phone' => ['label' => 'No HP'],
    'role' => ['label' => 'Role', 'type' => 'select', 'options' => ['Owner' => 'Owner', 'Admin' => 'Admin', 'Kasir' => 'Kasir', 'Teknisi' => 'Teknisi']],
    'photo' => ['label' => 'Foto Profile', 'type' => 'file', 'folder' => 'customers'],
    'is_active' => ['label' => 'Status', 'type' => 'select', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']],
], [
    'full_name' => 'Nama',
    'email' => 'Email',
    'phone' => 'No HP',
    'role' => 'Role',
    'is_active' => 'Status',
], ['search' => ['full_name', 'email', 'phone', 'role']]);
