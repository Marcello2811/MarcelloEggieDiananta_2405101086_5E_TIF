<?php
require_once 'includes/functions.php';
$u = need();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['aksi'] ?? '') === 'profil') {
        $nama = trim($_POST['nama'] ?? ''); $hp = trim($_POST['hp'] ?? ''); $alamat = trim($_POST['alamat'] ?? '');
        if (mb_strlen($nama) < 3)                   flash('Nama minimal 3 karakter');
        elseif (!preg_match('/^08\d{8,11}$/', $hp)) flash('Nomor HP tidak valid');
        elseif (mb_strlen($alamat) < 10)            flash('Alamat minimal 10 karakter');
        else {
            db()->prepare('UPDATE users SET nama=?, hp=?, alamat=? WHERE id=?')->execute([$nama, $hp, $alamat, $u['id']]);
            flash('Profil disimpan');
        }
    } else {
        if (!password_verify($_POST['lama'] ?? '', $u['pass_hash'])) flash('Kata sandi lama salah');
        elseif (strlen($_POST['baru'] ?? '') < 6)                    flash('Kata sandi baru minimal 6 karakter');
        else {
            db()->prepare('UPDATE users SET pass_hash=? WHERE id=?')->execute([password_hash($_POST['baru'], PASSWORD_DEFAULT), $u['id']]);
            flash('Kata sandi diganti');
        }
    }
    redirect('profil.php');
}
$judul = 'Profil';
require 'includes/header.php';
?>
<h1>Profil</h1>
<div class="panel narrow">
  <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="profil">
    <label>Nama<input name="nama" value="<?= esc($u['nama']) ?>"></label>
    <label>Email<input value="<?= esc($u['email']) ?>" disabled></label>
    <label>Nomor HP<input name="hp" value="<?= esc($u['hp']) ?>"></label>
    <label>Alamat pembeli<textarea name="alamat" rows="3"><?= esc($u['alamat'] ?? '') ?></textarea></label>
    <button class="btn">Simpan profil</button>
  </form>
</div>
<div class="panel narrow"><h2>Ganti kata sandi</h2>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="pass">
    <label>Kata sandi lama<input name="lama" type="password"></label>
    <label>Kata sandi baru<input name="baru" type="password"></label>
    <button class="btn">Ganti kata sandi</button>
  </form>
</div>
<?php require 'includes/footer.php'; ?>
