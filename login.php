<?php
require_once 'includes/functions.php';
if (current_user()) redirect('index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM users WHERE email=?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if (!$u || !password_verify($_POST['pass'] ?? '', $u['pass_hash'])) flash('Email atau kata sandi salah');
    elseif (!$u['aktif']) flash('Akun dinonaktifkan oleh admin');
    else {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        redirect($u['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
    redirect('login.php');
}
$judul = 'Masuk';
require 'includes/header.php';
?>
<div class="panel narrow"><h1>Masuk</h1>
  <form method="post"><?= csrf_field() ?>
    <label>Email<input name="email" type="email"></label>
    <label>Kata sandi<input name="pass" type="password"></label>
    <button class="btn">Masuk</button>
  </form>
  <p>Belum punya akun? <a href="daftar.php">Daftar</a></p>
  <small>Admin demo: admin@toko.com / admin123</small>
</div>
<?php require 'includes/footer.php'; ?>
