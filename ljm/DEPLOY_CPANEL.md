# Deploy cPanel Super Sederhana

Target:

```text
https://dscmkids.online/ljm
```

## 1. Upload File

Upload semua isi folder `ljm` ke:

```text
public_html/ljm/
```

Pastikan ada:

```text
public_html/ljm/index.php
public_html/ljm/login.php
public_html/ljm/config/database.php
public_html/ljm/database/001_schema.sql
public_html/ljm/database/002_seed.sql
```

## 2. Import Database

1. Buka cPanel.
2. Buka phpMyAdmin.
3. Pilih database `dscx7887_lumintu_jaya_motor`.
4. Import `database/001_schema.sql`.
5. Import `database/002_seed.sql`.

## 3. Edit Config Database

Buka:

```text
public_html/ljm/config/database.php
```

Pastikan isinya:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'dscx7887_lumintu_jaya_motor');
define('DB_USER', 'dscx7887_lumintujaya');
define('DB_PASSWORD', '6GP*l}a=#-;pKk}a');
```

## 4. Selesai

Buka:

```text
https://dscmkids.online/ljm
```

Login:

```text
Email: owner@lumintu.test
Password: password123
```

Tidak perlu terminal, npm, NodeJS, build, atau setup API.

## 5. Aktivasi Premium

1. Login sebagai owner.
2. Buka menu `Aktivasi Premium`.
3. Kirim Domain dan Device ID ke developer.
4. Developer generate key dari `Admin Premium Manager`.
5. Masukkan Activation Code di halaman owner.
