<?php
require_once 'koneksi.php';
$pageTitle = 'Koleksi pilihan';
$q = trim($_GET['q'] ?? '');
if ($q !== '') { $stmt=$koneksi->prepare('SELECT * FROM produk WHERE nama LIKE ? OR deskripsi LIKE ? ORDER BY dibuat_pada DESC'); $like='%'.$q.'%'; $stmt->bind_param('ss',$like,$like); }
else { $stmt=$koneksi->prepare('SELECT * FROM produk ORDER BY dibuat_pada DESC'); }
$stmt->execute(); $produk=$stmt->get_result();
require 'header.php'; ?>
<section class="container editorial-hero"><div><span class="eyebrow">Pilihan untuk hidup perlahan</span><h1>Benda sederhana,<br>rasa yang tinggal.</h1></div><p>Koleksi benda untuk rumah dan keseharian, dipilih karena material yang jujur, bentuk yang tenang, dan cerita di balik pembuatannya.</p></section>
<section class="container product-grid"><div class="section-head"><div><span class="eyebrow">Koleksi kami</span><h2><?= $q ? 'Hasil pencarian' : 'Temukan yang kamu suka' ?></h2></div><p><?= $q ? 'Untuk “'.e($q).'”' : 'Dibuat untuk dipakai, dinikmati, dan diwariskan.' ?></p></div><div class="row g-4">
<?php if ($produk->num_rows===0): ?><div class="col-12"><div class="panel text-center py-5"><h3>Belum ada yang cocok</h3><p class="lead-muted mb-0">Coba kata pencarian lain.</p></div></div><?php endif; ?>
<?php while($p=$produk->fetch_assoc()): ?><div class="col-12 col-sm-6 col-lg-4"><article class="product-card"><img class="product-image" src="<?= e($p['gambar'] ?: 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=1000&q=80') ?>" alt="<?= e($p['nama']) ?>"><div class="product-copy"><div class="product-meta"><span>Ruang &amp; keseharian</span><span class="<?= $p['stok']?'stock':'out' ?>"><?= $p['stok'] ? '● Tersedia '.$p['stok'] : '● Habis' ?></span></div><h3 class="product-title"><?= e($p['nama']) ?></h3><p class="product-desc"><?= e($p['deskripsi']) ?></p><div class="product-bottom"><span class="price"><?= rupiah($p['harga']) ?></span><?php if($p['stok']>0): ?><form action="keranjang.php" method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="aksi" value="tambah"><input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>"><button class="btn-terra">Tambah ke Keranjang</button></form><?php else: ?><button class="btn-outline-warm" disabled>Stok habis</button><?php endif; ?></div></div></article></div><?php endwhile; ?></div></section>
<?php require 'footer.php'; ?>
