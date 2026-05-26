# Lumintu Jaya Motor

Project utama ada di folder `ljm/`.

Stack:

- PHP native
- MySQL
- TailwindCSS CDN
- AlpineJS CDN
- Chart.js CDN

Tidak memakai React, Vite, NodeJS, Express, npm runtime, build frontend, atau API terpisah.

## Deploy cPanel

Upload semua isi folder `ljm/` ke:

```text
public_html/ljm/
```

Import database via phpMyAdmin:

```text
ljm/database/001_schema.sql
ljm/database/002_seed.sql
```

Database hosting sudah diset di:

```text
ljm/config/database.php
```

Login demo:

```text
Email: owner@lumintu.test
Password: password123
```

Panduan lengkap ada di:

```text
ljm/DEPLOY_CPANEL.md
```
