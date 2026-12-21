<?php
$root = '../';
require_once '../includes/functions.php';
need('admin');
$pdo = db();
$t = date('Y-m-d');
$st = $pdo->prepare('SELECT * FROM orders WHERE tgl=?'); $st->execute([$t]);
$hari = $st->fetchAll();
$verif = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='" . ST[1] . "'")->fetchColumn();
$menipis = $pdo->query('SELECT COUNT(*) FROM products WHERE aktif=1 AND (stok_s+stok_m+stok_l+stok_xl) <= 5')->fetchColumn();
$judul = 'Dashboard admin';
require '../includes/header.php';
?>
<h1>Dashboard admin</h1>
<div class="stats">
  <div>Transaksi hari ini<b><?= count($hari) ?></b></div>
  <div>Omzet hari ini<b><?= rp(omzet($hari)) ?></b></div>
  <div>Menunggu verifikasi<b><?= $verif ?></b></div>
  <div>Produk stok menipis (5 atau kurang)<b><?= $menipis ?></b></div>
</div>
<?php require '../includes/footer.php'; ?>
