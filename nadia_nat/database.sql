CREATE DATABASE IF NOT EXISTS db_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ecommerce;

CREATE TABLE IF NOT EXISTS produk (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(160) NOT NULL,
  deskripsi TEXT NULL,
  harga DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  stok INT UNSIGNED NOT NULL DEFAULT 0,
  gambar VARCHAR(500) NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pesanan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  telepon VARCHAR(40) NOT NULL,
  alamat TEXT NOT NULL,
  total DECIMAL(12,2) UNSIGNED NOT NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_pesanan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT UNSIGNED NOT NULL,
  produk_id INT UNSIGNED NULL,
  nama_produk VARCHAR(160) NOT NULL,
  harga DECIMAL(12,2) UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  subtotal DECIMAL(12,2) UNSIGNED NOT NULL,
  CONSTRAINT fk_detail_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO produk (nama, deskripsi, harga, stok, gambar) VALUES
('Vas Terra', 'Vas keramik buatan tangan dengan siluet organik dan glasir hangat.', 285000, 12, 'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=1000&q=85'),
('Linen Table Runner', 'Kain meja linen alami, ditenun untuk menemani ritual sehari-hari.', 390000, 8, 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=85'),
('Mangkuk Sora', 'Set mangkuk stoneware dengan bentuk sederhana dan sentuhan artisan.', 175000, 20, 'https://images.unsplash.com/photo-1493106641515-6b5631de4bb9?auto=format&fit=crop&w=1000&q=85'),
('Lampu Senja', 'Lampu meja berpendar lembut, menghadirkan suasana tenang di ruang.', 690000, 5, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=1000&q=85'),
('Kursi Rona', 'Kursi aksen kayu solid dengan anyaman natural yang nyaman.', 1450000, 3, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1000&q=85'),
('Lilin Pagi', 'Lilin aromatik berbahan soy wax dengan aroma cedar dan citrus.', 145000, 16, 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=1000&q=85')
ON DUPLICATE KEY UPDATE nama=VALUES(nama);
