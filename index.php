<?php
$judul = 'BajuKu - Toko Baju Online';
require 'includes/header.php';
$pdo = db();
$jml = $pdo->query('SELECT COUNT(*) FROM products WHERE aktif=1')->fetchColumn();
$perKat = $pdo->query('SELECT kat, COUNT(*) n FROM products WHERE aktif=1 GROUP BY kat')->fetchAll(PDO::FETCH_KEY_PAIR);
$terbaru = $pdo->query('SELECT * FROM products WHERE aktif=1 ORDER BY id DESC LIMIT 8')->fetchAll();
?>
<section class="hero">
  <div class="hero-text">
    <span class="eyebrow">Koleksi 2026</span>
    <h1>Baju nyaman, gaya tetap rapi.</h1>
    <p><?= $jml ?> model pilihan dari kaos, batik, jaket sampai dress. Pilih ukuran, pesan, dan bayar kapan saja.</p>
    <form class="search" method="get" action="katalog.php">
      <input name="q" placeholder="Cari baju, misalnya kemeja"><button class="btn">Cari</button>
    </form>
  </div>
  <div class="hero-art" aria-hidden="true">
    <?php foreach ([21, 13, 17, 8] as $n): ?><span><img src="img/produk-<?= $n ?>.jpeg" alt=""></span><?php endforeach; ?>
  </div>
</section>
<section class="fitur">
  <div><b>Ukuran lengkap</b><span>S sampai XL, stok terlihat jelas</span></div>
  <div><b>Bayar mudah</b><span>Transfer bank atau QRIS</span></div>
  <div><b>Pesanan terlacak</b><span>Pantau status sampai nomor resi</span></div>
</section>
<h2>Belanja per kategori</h2>
<div class="kat-grid">
  <?php $fotoKat = ['Kaos' => 21, 'Kemeja' => 4, 'Batik' => 25, 'Jaket' => 13, 'Sweater' => 11, 'Celana' => 8, 'Rok' => 16, 'Dress' => 36]; ?>
  <?php foreach (KAT as $k): ?>
    <a class="kat-tile" href="katalog.php?kat=<?= urlencode($k) ?>"><span><img src="img/produk-<?= $fotoKat[$k] ?>.jpeg" alt="<?= $k ?>"></span><b><?= $k ?></b><small><?= $perKat[$k] ?? 0 ?> produk</small></a>
  <?php endforeach; ?>
</div>
<h2>Produk terbaru</h2>
<div class="grid"><?php foreach ($terbaru as $p) echo card($p); ?></div>
<p class="more"><a class="btn" href="katalog.php">Lihat semua produk</a></p>
<?php require 'includes/footer.php'; ?>
