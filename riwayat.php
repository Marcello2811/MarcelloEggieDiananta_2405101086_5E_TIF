<?php
require_once 'includes/functions.php';
$u = need('pelanggan');
$st_f = in_array($_GET['st'] ?? '', ST) ? $_GET['st'] : '';
$sql = 'SELECT o.*, p.nama pnama FROM orders o JOIN products p ON p.id=o.product_id WHERE o.user_id=?';
$par = [$u['id']];
if ($st_f !== '') { $sql .= ' AND o.status=?'; $par[] = $st_f; }
$q = db()->prepare($sql . ' ORDER BY o.id DESC'); $q->execute($par);
$rows = $q->fetchAll();
$judul = 'Riwayat transaksi';
require 'includes/header.php';
?>
<h1>Riwayat transaksi</h1>
<form class="bar" method="get">
  <select name="st" onchange="this.form.submit()">
    <option value="">Semua status</option>
    <?php foreach (ST as $s): ?><option <?= $st_f === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select>
</form>
<div class="scroll"><table>
  <tr><th>No</th><th>Tanggal</th><th>Produk</th><th>Total</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $o): ?>
    <tr><td>#<?= $o['id'] ?></td><td><?= $o['tgl'] ?></td><td><?= esc($o['pnama']) ?> (<?= $o['ukuran'] ?>) x<?= $o['qty'] ?></td>
        <td><?= rp($o['total']) ?></td><td><?= badge($o['status']) ?></td><td><a href="transaksi.php?id=<?= $o['id'] ?>">Detail</a></td></tr>
  <?php endforeach; ?>
</table></div>
<?php if (!$rows): ?><p class="empty">Belum ada transaksi. <a href="katalog.php">Lihat katalog</a></p><?php endif; ?>
<?php require 'includes/footer.php'; ?>
