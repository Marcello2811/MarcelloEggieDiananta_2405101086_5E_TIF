<?php
$root = '../';
require_once '../includes/functions.php';
need('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $q = $pdo->prepare('SELECT * FROM orders WHERE id=?'); $q->execute([(int)($_POST['id'] ?? 0)]);
    $o = $q->fetch();
    $a = $_POST['aksi'] ?? '';
    if ($o && $a === 'ok' && $o['status'] === ST[1]) {
        $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([ST[2], $o['id']]); flash('Pembayaran diterima');
    } elseif ($o && $a === 'no' && $o['status'] === ST[1]) {
        cancel_order($o, ST[4]); flash('Pembayaran ditolak, stok dikembalikan');
    } elseif ($o && $a === 'kirim' && $o['status'] === ST[2]) {
        $resi = trim($_POST['resi'] ?? '');
        if ($resi === '') flash('Nomor resi wajib diisi');
        else { $pdo->prepare('UPDATE orders SET resi=?, status=? WHERE id=?')->execute([$resi, ST[3], $o['id']]); flash('Resi disimpan, pesanan selesai'); }
    }
    redirect('transaksi.php');
}

$rows = $pdo->query('SELECT o.*, u.nama unama, p.nama pnama FROM orders o JOIN users u ON u.id=o.user_id JOIN products p ON p.id=o.product_id ORDER BY o.id DESC')->fetchAll();
$judul = 'Transaksi';
require '../includes/header.php';
?>
<h1>Transaksi &amp; verifikasi pembayaran</h1>
<div class="scroll"><table>
  <tr><th>No</th><th>Pelanggan</th><th>Produk</th><th>Total</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($rows as $o): ?>
    <tr><td><a href="../transaksi.php?id=<?= $o['id'] ?>">#<?= $o['id'] ?></a></td><td><?= esc($o['unama']) ?></td>
      <td><?= esc($o['pnama']) ?> (<?= $o['ukuran'] ?>) x<?= $o['qty'] ?></td><td><?= rp($o['total']) ?></td>
      <td><?= $o['bukti'] ? '<a href="../' . esc($o['bukti']) . '" target="_blank">lihat</a>' : '-' ?></td><td><?= badge($o['status']) ?></td>
      <td>
        <?php if ($o['status'] === ST[1]): ?>
          <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $o['id'] ?>">
            <button class="ghost" name="aksi" value="ok">Terima</button> <button class="ghost" name="aksi" value="no">Tolak</button></form>
        <?php elseif ($o['status'] === ST[2]): ?>
          <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $o['id'] ?>">
            <input name="resi" placeholder="No. resi" style="width:130px"> <button class="ghost" name="aksi" value="kirim">Isi resi</button></form>
        <?php endif; ?>
      </td></tr>
  <?php endforeach; ?>
</table></div>
<?php if (!$rows): ?><p class="empty">Belum ada transaksi masuk.</p><?php endif; ?>
<?php require '../includes/footer.php'; ?>
