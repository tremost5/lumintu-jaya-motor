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
3. Pilih database `dscx7887_ljm`.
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
define('DB_NAME', 'dscx7887_ljm');
define('DB_USER', 'dscx7887_ljm');
define('DB_PASSWORD', 'U?CW=&5Veslhpd;A');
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
