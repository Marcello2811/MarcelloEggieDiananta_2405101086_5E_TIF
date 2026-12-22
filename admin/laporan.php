<?php
$root = '../';
require_once '../includes/functions.php';
need('admin');
$a = $_GET['d1'] ?? date('Y-m-01');
$b = $_GET['d2'] ?? date('Y-m-d');
$st = db()->prepare('SELECT o.*, p.nama pnama FROM orders o JOIN products p ON p.id=o.product_id WHERE o.tgl BETWEEN ? AND ? AND o.status IN (?,?) ORDER BY o.tgl, o.id');
$st->execute([$a, $b, ST[2], ST[3]]);
$r = $st->fetchAll();
$cnt = [];
foreach ($r as $o) $cnt[$o['pnama']] = ($cnt[$o['pnama']] ?? 0) + $o['qty'];
arsort($cnt);
$top = $cnt ? array_key_first($cnt) : null;
$judul = 'Laporan penjualan';
require '../includes/header.php';
?>
<h1>Laporan penjualan</h1>
<form class="bar" method="get">
  <label>Dari<input type="date" name="d1" value="<?= esc($a) ?>"></label>
  <label>Sampai<input type="date" name="d2" value="<?= esc($b) ?>"></label>
  <button class="btn">Tampilkan</button>
</form>
<div class="stats">
  <div>Total omzet<b><?= rp(omzet($r)) ?></b></div>
  <div>Jumlah transaksi<b><?= count($r) ?></b></div>
  <div>Produk terlaris<b><?= $top ? esc($top) : '-' ?></b></div>
</div>
<h2>Rincian</h2>
<div class="scroll"><table>
  <tr><th>Tanggal</th><th>Produk</th><th>Jumlah</th><th>Total</th></tr>
  <?php foreach ($r as $o): ?>
    <tr><td><?= $o['tgl'] ?></td><td><?= esc($o['pnama']) ?> (<?= $o['ukuran'] ?>)</td><td><?= $o['qty'] ?></td><td><?= rp($o['total']) ?></td></tr>
  <?php endforeach; ?>
</table></div>
<?php if (!$r): ?><p class="empty">Tidak ada penjualan pada periode ini.</p><?php endif; ?>
<?php require '../includes/footer.php'; ?>
