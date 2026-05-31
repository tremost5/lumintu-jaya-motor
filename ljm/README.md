# Lumintu Workshop System PHP

Versi komersial Lite + Premium berbasis PHP + MySQL + TailwindCSS CDN. Tidak memakai React, Vite, NodeJS, Express, npm runtime, atau build frontend.

## Login Demo

- Email: `owner@lumintu.test`
- Password: `password123`

## Install Lokal

1. Copy folder `ljm` ke web root lokal, misalnya `htdocs/ljm`.
2. Buat database MySQL `dscx7887_lumintu_jaya_motor`.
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
DB_NAME=dscx7887_lumintu_jaya_motor
DB_USER=dscx7887_lumintujaya
DB_PASSWORD=6GP*l}a=#-;pKk}a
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
- Service order multi sparepart dan multi jasa
- Invoice thermal print dengan semua item
- Settings upload logo terpusat untuk splash, login, sidebar, invoice, favicon
- Akun kasir dan user
- Lite Version + Premium Version dengan activation key
- Admin Premium Manager untuk generate activation key
- PWA aktif: manifest, service worker, offline page
- WhatsApp Marketing ready untuk Fonnte, Wablas, dan WA Gateway
- Credit: Kharisnet Workshop System

## Aktivasi Premium

1. Owner buka menu `Aktivasi Premium`.
2. Kirim `Domain` dan `Device ID` ke developer via WhatsApp.
3. Developer buka `Aktivasi Premium > Admin Premium Manager`.
4. Generate key, lalu kirim ke owner.
5. Owner input key, Premium Version otomatis aktif.
