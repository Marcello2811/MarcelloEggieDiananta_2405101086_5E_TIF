<?php
require_once 'includes/functions.php';
$pdo = db();
$st = $pdo->prepare('SELECT * FROM products WHERE id=? AND aktif=1');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
$u = current_user();

if ($p && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!$u) { flash('Masuk dulu untuk memesan'); redirect('login.php'); }
    $uk = $_POST['uk'] ?? ''; $q = (int)($_POST['qty'] ?? 0);
    $hp = trim($_POST['hp'] ?? ''); $alamat = trim($_POST['alamat'] ?? '');
    if (!in_array($uk, SZ))                         $err = 'Ukuran tidak valid';
    elseif (!preg_match('/^08\d{8,11}$/', $hp))     $err = 'Nomor HP tidak valid. Contoh: 081234567890';
    elseif (mb_strlen($alamat) < 10)                $err = 'Alamat minimal 10 karakter';
    elseif ($q < 1)                                 $err = 'Jumlah minimal 1';
    else {
        $col = 'stok_' . strtolower($uk);
        $pdo->beginTransaction();
        $ok = $pdo->prepare("UPDATE products SET $col = $col - ? WHERE id=? AND $col >= ?");
        $ok->execute([$q, $p['id'], $q]);
        if ($ok->rowCount() === 0) { $pdo->rollBack(); $err = 'Jumlah melebihi stok ukuran ' . $uk; }
        else {
            $pdo->prepare('INSERT INTO orders (user_id,product_id,ukuran,qty,total,hp,alamat,status,tgl,batas) VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([$u['id'], $p['id'], $uk, $q, $q * $p['harga'], $hp, $alamat, ST[0], date('Y-m-d'), date('Y-m-d H:i:s', time() + 86400)]);
            $id = $pdo->lastInsertId();
            $pdo->commit();
            redirect('transaksi.php?id=' . $id);
        }
    }
    flash($err);
    redirect('produk.php?id=' . $p['id']);
}

$judul = $p ? $p['nama'] : 'Produk';
require 'includes/header.php';
if (!$p) { echo '<p class="empty">Produk tidak ditemukan.</p>'; require 'includes/footer.php'; exit; }
$rel = $pdo->prepare('SELECT * FROM products WHERE aktif=1 AND kat=? AND id<>? ORDER BY id LIMIT 4');
$rel->execute([$p['kat'], $p['id']]);
$rel = $rel->fetchAll();
?>
<p class="crumb"><a href="index.php">Beranda</a> / <a href="katalog.php?kat=<?= urlencode($p['kat']) ?>"><?= esc($p['kat']) ?></a> / <?= esc($p['nama']) ?></p>
<div class="detail"><?= thumb($p, true) ?>
  <div class="panel">
    <span class="tag"><?= esc($p['kat']) ?></span>
    <h1><?= esc($p['nama']) ?></h1>
    <p class="price"><?= rp($p['harga']) ?></p>
    <p class="desk"><?= esc($p['deskripsi']) ?></p>
    <form method="post"><?= csrf_field() ?>
      <div class="row2">
        <label>Ukuran
          <select name="uk"><?php foreach (SZ as $z): ?>
            <option value="<?= $z ?>" <?= stok_of($p, $z) ? '' : 'disabled' ?>><?= $z ?> (stok <?= stok_of($p, $z) ?>)</option>
          <?php endforeach; ?></select>
        </label>
        <label>Jumlah<input type="number" name="qty" value="1" min="1"></label>
      </div>
      <label>Nomor HP penerima<input name="hp" placeholder="08xxxxxxxxxx" value="<?= esc($u['hp'] ?? '') ?>"></label>
      <label>Alamat pengiriman<textarea name="alamat" rows="3" placeholder="Jalan, nomor rumah, kecamatan, kota"><?= esc($u['alamat'] ?? '') ?></textarea></label>
      <button class="btn block" <?= stok_total($p) ? '' : 'disabled' ?>><?= stok_total($p) ? 'Buat pesanan' : 'Stok habis' ?></button>
    </form>
  </div>
</div>
<?php if ($rel): ?><h2>Produk terkait</h2><div class="grid"><?php foreach ($rel as $r) echo card($r); ?></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
