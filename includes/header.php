<?php
require_once __DIR__ . '/functions.php';
expire_orders();
$u = current_user();
$root = $GLOBALS['root'] = $root ?? '';
$isAdmin = $u && $u['role'] === 'admin';
$hal = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc(($judul ?? 'BajuKu - Toko Baju Online')) ?> | NIM 2405101086</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
  <link rel="stylesheet" href="<?= $root ?>css/style.css">
</head>
<body>
  <header class="top">
    <div class="top-in">
      <a class="brand" href="<?= $root ?>index.php">Baju<span>Ku</span></a>
      <nav id="menu">
        <a href="<?= $root ?>index.php">Beranda</a><a href="<?= $root ?>katalog.php">Katalog</a>
        <?php if (!$u): ?>
          <a href="<?= $root ?>login.php">Masuk</a><a class="btn" href="<?= $root ?>daftar.php">Daftar</a>
        <?php else: ?>
          <?php if ($u['role'] !== 'admin'): ?>
            <a href="<?= $root ?>riwayat.php">Riwayat</a>
          <?php endif; ?>
          <a href="<?= $root ?>profil.php">Profil</a><a href="<?= $root ?>logout.php">Keluar</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <?php if ($isAdmin): ?>
  <div class="admin-layout">
    <aside class="side">
      <p class="side-title">Menu Admin</p>
      <?php foreach (['index.php' => 'Dashboard', 'produk.php' => 'Produk', 'transaksi.php' => 'Transaksi', 'laporan.php' => 'Laporan', 'pembayaran.php' => 'Pembayaran', 'user.php' => 'Pengguna'] as $f => $t): ?>
        <a href="<?= $root ?>admin/<?= $f ?>" class="<?= $root === '../' && $hal === $f ? 'on' : '' ?>"><?= $t ?></a>
      <?php endforeach; ?>
    </aside>
  <?php endif; ?>
  <main id="app">
