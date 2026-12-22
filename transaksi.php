<?php
require_once 'includes/functions.php';
$u = need();
$pdo = db();
$sel = $pdo->prepare('SELECT o.*, p.nama pnama FROM orders o JOIN products p ON p.id=o.product_id WHERE o.id=?');
$sel->execute([(int)($_GET['id'] ?? 0)]);
$o = $sel->fetch();
if ($o && $u['role'] !== 'admin' && $o['user_id'] != $u['id']) $o = false;

if ($o && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($o['status'] !== ST[0]) flash('Status pesanan sudah berubah');
    elseif (($_POST['aksi'] ?? '') === 'batal') {
        cancel_order($o, ST[5]); flash('Pesanan dibatalkan');
    } else {
        $metode = $_POST['m'] ?? '';
        if (!in_array($metode, ['QRIS', 'Transfer BCA 123-456-7890', 'Transfer BRI 0987-65-4321'])) flash('Metode pembayaran tidak valid');
        elseif (empty($_FILES['b']['name'])) flash('Pilih file bukti bayar dulu');
        else {
            [$path, $err] = simpan_gambar($_FILES['b'], 'uploads/bukti', 'bukti-' . $o['id']);
            if ($err) flash($err);
            else {
                $pdo->prepare('UPDATE orders SET metode=?, bukti=?, status=? WHERE id=?')->execute([$metode, $path, ST[1], $o['id']]);
                flash('Bukti bayar terkirim. Menunggu verifikasi admin.');
            }
        }
    }
    redirect('transaksi.php?id=' . $o['id']);
}

$judul = $o ? 'Transaksi #' . $o['id'] : 'Transaksi';
require 'includes/header.php';
if (!$o) { echo '<p class="empty">Transaksi tidak ditemukan.</p>'; require 'includes/footer.php'; exit; }
$merchant = setting('merchant', 'BajuKu');
$qris = setting('qris', 'img/qris.jpeg');
?>
<h1>Transaksi #<?= $o['id'] ?></h1>
<div class="panel">
  <p><?= badge($o['status']) ?> &nbsp;<?= $o['tgl'] ?></p>
  <table>
    <tr><td>Produk</td><td><?= esc($o['pnama']) ?> (<?= $o['ukuran'] ?>) x <?= $o['qty'] ?></td></tr>
    <tr><td>Total</td><td><b><?= rp($o['total']) ?></b></td></tr>
    <tr><td>Penerima</td><td><?= esc($o['hp']) ?><br><?= nl2br(esc($o['alamat'])) ?></td></tr>
    <?php if ($o['metode']): ?>
      <tr><td>Pembayaran</td><td><?= esc($o['metode']) ?><br>Bukti: <a href="<?= esc($o['bukti']) ?>" target="_blank">lihat file</a></td></tr>
    <?php endif; ?>
    <?php if ($o['resi']): ?><tr><td>No. resi</td><td><?= esc($o['resi']) ?></td></tr><?php endif; ?>
  </table>

  <?php if ($o['status'] === ST[0]): ?>
    <p class="warn">Bayar sebelum <?= date('d/m/Y H:i', strtotime($o['batas'])) ?>. Pesanan batal otomatis jika lewat batas.</p>
    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
      <label>Metode pembayaran
        <select name="m" onchange="pilihBayar(this)">
          <option>QRIS</option><option>Transfer BCA 123-456-7890</option><option>Transfer BRI 0987-65-4321</option>
        </select>
      </label>
      <div class="qris" data-metode="QRIS"><b>Scan QRIS untuk membayar</b>
        <img src="<?= esc(img_src($qris)) ?>" alt="QRIS <?= esc($merchant) ?>" onerror="this.outerHTML='<p class=warn>Gambar QRIS belum dipasang. Admin: menu Pembayaran.</p>'">
        <p>Merchant: <b><?= esc($merchant) ?></b><br>Nominal: <b><?= rp($o['total']) ?></b></p>
        <ol><li>Buka aplikasi bank atau e-wallet, pilih Scan QR.</li><li>Scan kode di atas dan pastikan nominal sama dengan <?= rp($o['total']) ?>.</li><li>Simpan tangkapan layar bukti bayar, lalu unggah di bawah.</li></ol>
      </div>
      <?php foreach (['Transfer BCA 123-456-7890', 'Transfer BRI 0987-65-4321'] as $m): ?>
        <div class="qris" data-metode="<?= $m ?>" style="display:none"><b>Transfer ke rekening</b>
          <p><?= esc(str_replace('Transfer ', '', $m)) ?><br>a.n. <?= esc($merchant) ?><br>Nominal: <b><?= rp($o['total']) ?></b></p></div>
      <?php endforeach; ?>
      <label>Bukti bayar<input type="file" name="b" accept="image/*"></label>
      <button class="btn">Kirim bukti bayar</button>
      <button class="ghost" name="aksi" value="batal" onclick="return confirm('Batalkan pesanan ini?')">Batalkan pesanan</button>
    </form>
  <?php endif; ?>
</div>
<a href="<?= $u['role'] === 'admin' ? 'admin/transaksi.php' : 'riwayat.php' ?>">Kembali</a>
<?php require 'includes/footer.php'; ?>
