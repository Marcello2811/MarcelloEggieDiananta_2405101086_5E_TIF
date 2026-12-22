<?php
$root = '../';
require_once '../includes/functions.php';
need('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? 'simpan';
    $id = (int)($_POST['id'] ?? 0);
    if ($aksi === 'toggle') {
        $pdo->prepare('UPDATE products SET aktif = 1 - aktif WHERE id=?')->execute([$id]);
    } elseif ($aksi === 'hapus') {
        $c = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE product_id=?'); $c->execute([$id]);
        if ($c->fetchColumn() > 0) flash('Produk sudah punya pesanan. Nonaktifkan saja.');
        else { $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]); flash('Produk dihapus'); }
    } else {
        $nama = trim($_POST['nama'] ?? ''); $kat = $_POST['kat'] ?? ''; $harga = (int)($_POST['harga'] ?? 0);
        $gambar = trim($_POST['gambar'] ?? '');
        $stok = array_map(fn($z) => max(0, (int)($_POST['s' . $z] ?? 0)), SZ);
        $aktif = isset($_POST['aktif']) ? 1 : 0;
        $err = null;
        if (mb_strlen($nama) < 3 || $harga < 1000 || !in_array($kat, KAT)) $err = 'Isi nama (min 3 huruf) dan harga (min Rp1.000)';
        elseif (!empty($_FILES['file']['name'])) {
            [$path, $err] = simpan_gambar($_FILES['file'], 'img', 'upload');
            if (!$err) $gambar = $path;
        }
        if ($err) { flash($err); redirect('produk.php' . ($id ? '?edit=' . $id : '')); }
        if ($id) {
            $pdo->prepare('UPDATE products SET nama=?,kat=?,harga=?,gambar=?,stok_s=?,stok_m=?,stok_l=?,stok_xl=?,aktif=? WHERE id=?')
                ->execute([$nama, $kat, $harga, $gambar, ...$stok, $aktif, $id]);
        } else {
            $pdo->prepare('INSERT INTO products (nama,kat,harga,warna,deskripsi,gambar,stok_s,stok_m,stok_l,stok_xl,aktif) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$nama, $kat, $harga, '#9DB4CE', 'Bahan nyaman dan nyaman dipakai.', $gambar, ...$stok, $aktif]);
        }
        flash('Produk disimpan');
    }
    redirect('produk.php');
}

$edit = null;
if (isset($_GET['edit'])) { $e = $pdo->prepare('SELECT * FROM products WHERE id=?'); $e->execute([(int)$_GET['edit']]); $edit = $e->fetch() ?: null; }
$produk = $pdo->query('SELECT * FROM products ORDER BY id')->fetchAll();
$judul = 'Kelola produk';
require '../includes/header.php';
?>
<h1>Kelola produk</h1>
<form class="panel grid2" method="post" enctype="multipart/form-data"><?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <label>Nama<input name="nama" value="<?= esc($edit['nama'] ?? '') ?>"></label>
  <label>Kategori<select name="kat"><?php foreach (KAT as $k): ?><option <?= ($edit['kat'] ?? '') === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></label>
  <label>Harga (Rp)<input type="number" name="harga" min="1000" value="<?= esc($edit['harga'] ?? '') ?>"></label>
  <label>Gambar (URL atau path, opsional)<input name="gambar" placeholder="img/kaos.jpg" value="<?= esc($edit['gambar'] ?? '') ?>"></label>
  <label>Unggah foto dari komputer<input type="file" name="file" accept="image/*" onchange="pratinjau(this,'prev')"></label>
  <img id="prev" class="prev" alt="Pratinjau foto" <?= !empty($edit['gambar']) ? 'src="' . esc(img_src($edit['gambar'])) . '" style="display:block"' : '' ?>>
  <?php foreach (SZ as $z): ?>
    <label>Stok <?= $z ?><input type="number" name="s<?= $z ?>" min="0" value="<?= $edit ? stok_of($edit, $z) : 0 ?>"></label>
  <?php endforeach; ?>
  <label><input type="checkbox" name="aktif" <?= !$edit || $edit['aktif'] ? 'checked' : '' ?>> Aktif</label>
  <button class="btn">Simpan produk</button>
  <?php if ($edit): ?><a href="produk.php">Batal ubah</a><?php endif; ?>
</form>
<div class="scroll"><table>
  <tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr>
  <?php foreach ($produk as $p): ?>
    <tr><td><?= esc($p['nama']) ?><br><small><?= esc($p['kat']) ?></small></td><td><?= rp($p['harga']) ?></td>
      <td><?php foreach (SZ as $z) echo $z . ':' . stok_of($p, $z) . ' '; ?></td><td><?= $p['aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
      <td>
        <a class="ghost" href="produk.php?edit=<?= $p['id'] ?>">Ubah</a>
        <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="ghost" name="aksi" value="toggle"><?= $p['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
          <button class="ghost" name="aksi" value="hapus" onclick="return confirm('Hapus produk ini?')">Hapus</button>
        </form>
      </td></tr>
  <?php endforeach; ?>
</table></div>
<?php require '../includes/footer.php'; ?>
