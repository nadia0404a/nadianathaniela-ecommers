# natnat — PHP Native E-Commerce

Toko katalog sederhana menggunakan PHP Native, MySQLi, MySQL, dan Bootstrap 5.

## Menjalankan

1. Buat database dan tabel dengan mengimpor `database.sql` melalui phpMyAdmin atau `mysql -u root -p < database.sql`.
2. Atur kredensial MySQL melalui environment `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, atau ubah nilai default di `koneksi.php`.
3. Letakkan folder ini di document root Apache (misalnya `htdocs/natnat`) lalu buka `http://localhost/natnat/`.

PHP 8+, ekstensi `mysqli`, MySQL 5.7+/MariaDB, dan koneksi internet untuk Bootstrap serta font/image CDN diperlukan. Panel admin pada contoh ini belum memakai autentikasi; tambahkan login dan otorisasi sebelum dipakai di internet.

## Fitur

- Katalog dan pencarian produk, keranjang berbasis session, pemeriksaan stok saat ubah jumlah.
- Checkout memakai transaksi dan row lock, stok berkurang otomatis, pesanan dan detail tersimpan.
- Nota yang bisa dicetak, CRUD produk, serta daftar pesanan masuk pada halaman admin.
