# Jajan Nusantara (PHP + SQLite)
Tugas Pertemuan 11 – Asih Hasanah (221011450200), 08TPLE001.

## Menjalankan
Syarat: PHP 8.0+ dengan ekstensi `pdo_sqlite` (sudah aktif di XAMPP/Laragon/PHP standar).
Lewat terminal di folder ini: `php -S localhost:8000`, lalu buka http://localhost:8000
Atau salin folder ke `htdocs` (XAMPP) dan buka http://localhost/jajan-nusantara/
Database `data/jajan.sqlite` dibuat dan diisi data awal otomatis saat pertama dibuka (struktur tabel di `schema.sql`).

## Struktur
- `index.php` halaman utama, `style.css`, `app.js` tampilan dan interaksi
- `api.php` endpoint JSON: products, vouchers, sell, order, share, aff
- `db.php` koneksi PDO + seed data, `schema.sql` skema 5 tabel
- Tabel: products, vouchers, orders, order_items, aff_clicks

## Fitur
B2C, C2C (Buka lapak), B2B (grosir min. 5 karton, diskon 10% mulai 10), flash sale, voucher, affiliate (komisi 5%).
Harga dan voucher dihitung ulang di server saat pesanan dibuat.
