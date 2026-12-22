<?php
$root = '../';
require_once '../includes/functions.php';
need('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    set_setting('merchant', trim($_POST['nm'] ?? '') ?: 'BajuKu');
    if (!empty($_FILES['qris']['name'])) {
        [$path, $err] = simpan_gambar($_FILES['qris'], 'img', 'qris-upload');
        if ($err) { flash($err); redirect('pembayaran.php'); }
        set_setting('qris', $path);
    }
    flash('Pengaturan pembayaran disimpan');
    redirect('pembayaran.php');
}
$judul = 'Pengaturan pembayaran';
require '../includes/header.php';
?>
<h1>Pengaturan pembayaran</h1>
<div class="panel narrow">
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
    <label>Nama merchant QRIS<input name="nm" value="<?= esc(setting('merchant', 'BajuKu')) ?>"></label>
    <label>Gambar QRIS toko<input type="file" name="qris" accept="image/*" onchange="pratinjau(this,'prevq')"></label>
    <img id="prevq" class="prev" style="display:block" src="<?= esc(img_src(setting('qris', 'img/qris.jpeg'))) ?>" alt="QRIS" onerror="this.style.display='none'">
    <button class="btn block">Simpan</button>
  </form>
  <p class="warn">Unggah gambar QRIS milik toko dari aplikasi bank atau e-wallet. Pelanggan akan melihat gambar ini saat memilih QRIS.</p>
</div>
<?php require '../includes/footer.php'; ?>
