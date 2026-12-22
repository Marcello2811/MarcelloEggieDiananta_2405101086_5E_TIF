<?php
require_once 'includes/functions.php';
if (current_user()) redirect('index.php');
$f = ['nama' => '', 'email' => '', 'hp' => '', 'alamat' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($f as $k => $_) $f[$k] = trim($_POST[$k] ?? '');
    $pass = $_POST['pass'] ?? '';
    $cek = db()->prepare('SELECT 1 FROM users WHERE email=?'); $cek->execute([$f['email']]);
    if (mb_strlen($f['nama']) < 3)                              $err = 'Nama minimal 3 karakter';
    elseif (!filter_var($f['email'], FILTER_VALIDATE_EMAIL))    $err = 'Format email tidak valid';
    elseif (!preg_match('/^08\d{8,11}$/', $f['hp']))            $err = 'Nomor HP tidak valid. Contoh: 081234567890';
    elseif (mb_strlen($f['alamat']) < 10)                       $err = 'Alamat minimal 10 karakter';
    elseif (strlen($pass) < 6)                                  $err = 'Kata sandi minimal 6 karakter';
    elseif ($cek->fetchColumn())                                $err = 'Email sudah terdaftar';
    else {
        db()->prepare('INSERT INTO users (nama,email,hp,alamat,pass_hash,role) VALUES (?,?,?,?,?,?)')
            ->execute([$f['nama'], $f['email'], $f['hp'], $f['alamat'], password_hash($pass, PASSWORD_DEFAULT), 'pelanggan']);
        flash('Akun dibuat. Silakan masuk.'); redirect('login.php');
    }
    flash($err);
}
$judul = 'Daftar';
require 'includes/header.php';
?>
<div class="panel narrow"><h1>Daftar akun</h1>
  <form method="post"><?= csrf_field() ?>
    <label>Nama<input name="nama" value="<?= esc($f['nama']) ?>"></label>
    <label>Email<input name="email" type="email" value="<?= esc($f['email']) ?>"></label>
    <label>Nomor HP<input name="hp" placeholder="08xxxxxxxxxx" value="<?= esc($f['hp']) ?>"></label>
    <label>Alamat pembeli<textarea name="alamat" rows="3" placeholder="Jalan, nomor rumah, kecamatan, kota"><?= esc($f['alamat']) ?></textarea></label>
    <label>Kata sandi<input name="pass" type="password"></label>
    <button class="btn">Buat akun</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
</div>
<?php require 'includes/footer.php'; ?>
