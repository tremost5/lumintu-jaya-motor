# Lumintu Workshop System PHP

Versi PHP + MySQL + TailwindCSS CDN. Tidak memakai React, Vite, NodeJS, Express, npm runtime, atau build frontend.

## Login Demo

- Email: `owner@lumintu.test`
- Password: `password123`

## Install Lokal

1. Copy folder `ljm` ke web root lokal, misalnya `htdocs/ljm`.
2. Buat database MySQL `dscx7887_ljm`.
3. Import:
   - `database/001_schema.sql`
   - `database/002_seed.sql`
4. Edit `config/database.php` bila kredensial lokal berbeda.
5. Buka `http://localhost/ljm`.

## Upload Hosting cPanel

1. Upload isi folder `ljm` ke `public_html/ljm`.
2. Import SQL via phpMyAdmin.
3. Edit `config/database.php` jika diperlukan.
4. Buka `https://dscmkids.online/ljm`.

## Database Hosting

```text
DB_HOST=localhost
DB_PORT=3306
DB_NAME=dscx7887_ljm
DB_USER=dscx7887_ljm
DB_PASSWORD=U?CW=&5Veslhpd;A
```

## Fitur

- Login session PHP dan remember login
- Multi role Owner, Admin, Kasir, Teknisi
- Dashboard statistik dan grafik omzet
- Pelanggan
- Teknisi
- Stock barang
- Jenis jasa
- Supplier
- Service order
- Invoice thermal print
- Settings upload logo
- Akun kasir dan user
- Credit: Aplikasi oleh KharisNet
