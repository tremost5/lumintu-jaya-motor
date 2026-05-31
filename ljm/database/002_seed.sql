INSERT INTO users (full_name, email, password, phone, role, is_active) VALUES
('Owner Lumintu', 'owner@lumintu.test', '$2y$10$bq8s1SquR6OtYj5xCI7VaOb35LrtvLTJgVB6fpJO6Wr3U5GTztBhW', '+6285875155360', 'Owner', 1),
('Admin Bengkel', 'admin@lumintu.test', '$2y$10$bq8s1SquR6OtYj5xCI7VaOb35LrtvLTJgVB6fpJO6Wr3U5GTztBhW', '+628111222333', 'Admin', 1),
('Kasir Bengkel', 'kasir@lumintu.test', '$2y$10$bq8s1SquR6OtYj5xCI7VaOb35LrtvLTJgVB6fpJO6Wr3U5GTztBhW', '+628111222444', 'Kasir', 1);

INSERT INTO technicians (name, phone, address, is_active) VALUES
('Budi Santoso', '+628123450001', 'Landungsari, Malang', 1),
('Agus Prasetyo', '+628123450002', 'Dau, Malang', 1);

INSERT INTO suppliers (name, whatsapp, address, notes) VALUES
('Sinar Motor Parts', '+628123000111', 'Malang Kota', 'Supplier oli dan sparepart fast moving'),
('Jaya Abadi Sparepart', '+628123000222', 'Batu', 'Kampas rem, busi, filter');

INSERT INTO products (name, category, stock, min_stock, cost_price, sell_price, supplier) VALUES
('Oli Federal Matic 10W-30', 'Oli', 18, 5, 42000, 55000, 'Sinar Motor Parts'),
('Busi NGK CPR9EA', 'Pengapian', 12, 4, 18000, 30000, 'Jaya Abadi Sparepart'),
('Kampas Rem Belakang Vario', 'Rem', 3, 5, 35000, 55000, 'Jaya Abadi Sparepart'),
('Filter Udara Beat', 'Filter', 9, 4, 28000, 45000, 'Sinar Motor Parts');

INSERT INTO services (name, price, description, is_active) VALUES
('Service Ringan', 45000, 'Pemeriksaan dasar dan pembersihan ringan', 1),
('Ganti Oli', 15000, 'Jasa penggantian oli mesin', 1),
('Tune Up', 75000, 'Pemeriksaan performa menyeluruh', 1),
('Check Mesin', 35000, 'Diagnosa awal kondisi mesin', 1);

INSERT INTO customers (name, whatsapp, plate_number, motor_brand, motor_type, motor_color, kilometer) VALUES
('Andi Wijaya', '+628575000111', 'N 1234 AB', 'Honda', 'Beat 2021', 'Hitam', 18200),
('Siti Aminah', '+628575000222', 'N 5678 CD', 'Yamaha', 'Mio M3', 'Merah', 24550);

INSERT INTO service_orders (invoice_number, customer_id, technician_id, cashier_id, complaint, total_amount, payment_status, service_status, created_by) VALUES
('INV-20260527-0001', 1, 1, 3, 'Tarikan berat, busi brebet, dan oli perlu diganti', 260000, 'Lunas', 'Selesai', 3);

INSERT INTO service_order_items (service_order_id, item_type, item_name, qty, price, subtotal) VALUES
(1, 'service', 'Service Ringan', 1, 45000, 45000),
(1, 'service', 'Tune Up', 1, 75000, 75000),
(1, 'product', 'Oli Federal Matic 10W-30', 1, 55000, 55000),
(1, 'product', 'Busi NGK CPR9EA', 1, 30000, 30000),
(1, 'product', 'Kampas Rem Belakang Vario', 1, 55000, 55000);

INSERT INTO invoices (service_order_id, invoice_number, grand_total, payment_status) VALUES
(1, 'INV-20260527-0001', 260000, 'Lunas');

INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('appName', 'Lumintu Jaya Motor', 'branding'),
('logo', '/ljm/assets/img/logo.svg', 'branding'),
('address', 'Jl. Tirto Rahayu Gg. 5 No.18, Landungsari, Kec. Dau, Kabupaten Malang, Jawa Timur', 'branding'),
('whatsapp', '+62 858-7515-5360', 'branding'),
('primaryColor', '#dc2626', 'branding'),
('invoiceFooter', 'Terima kasih sudah mempercayakan kendaraan Anda kepada kami.', 'invoice'),
('deviceId', 'LJM-DEMO-2026', 'license'),
('waProvider', '', 'whatsapp'),
('waApiKey', '', 'whatsapp'),
('waDeviceId', '', 'whatsapp'),
('waToken', '', 'whatsapp');

INSERT INTO licenses (domain_name, activation_key, license_type, expired_at, is_active) VALUES
('localhost', 'LITE', 'lite', NULL, 1);

INSERT INTO activity_logs (user_id, action, module, description) VALUES
(3, 'create', 'service_orders', 'Kasir Bengkel membuat invoice INV-20260527-0001');
