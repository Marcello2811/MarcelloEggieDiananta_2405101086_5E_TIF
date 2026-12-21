<?php
$judul = 'Katalog';
require 'includes/header.php';
$kat  = in_array($_GET['kat'] ?? '', KAT) ? $_GET['kat'] : '';
$q    = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'baru';
$order = ['murah' => 'harga ASC', 'mahal' => 'harga DESC'][$sort] ?? 'id DESC';

$sql = 'SELECT * FROM products WHERE aktif=1';
$par = [];
if ($kat !== '') { $sql .= ' AND kat=?'; $par[] = $kat; }
if ($q !== '')   { $sql .= ' AND nama LIKE ?'; $par[] = '%' . $q . '%'; }
$st = db()->prepare("$sql ORDER BY $order");
$st->execute($par);
$rows = $st->fetchAll();
$qs = fn($k) => 'katalog.php?' . http_build_query(array_filter(['kat' => $k, 'q' => $q, 'sort' => $sort]));
?>
<div class="page-head"><h1>Katalog</h1><p><?= count($rows) ?> produk<?= $kat ? ' di kategori ' . esc($kat) : '' ?></p></div>
<div class="chips">
  <?php foreach (['', ...KAT] as $k): ?>
    <a class="chip <?= $kat === $k ? 'on' : '' ?>" href="<?= esc($qs($k)) ?>"><?= $k ?: 'Semua' ?></a>
  <?php endforeach; ?>
</div>
<form class="bar" method="get">
  <input type="hidden" name="kat" value="<?= esc($kat) ?>">
  <input name="q" placeholder="Cari nama baju" value="<?= esc($q) ?>">
  <select name="sort" onchange="this.form.submit()">
    <option value="baru" <?= $sort === 'baru' ? 'selected' : '' ?>>Terbaru</option>
    <option value="murah" <?= $sort === 'murah' ? 'selected' : '' ?>>Harga terendah</option>
    <option value="mahal" <?= $sort === 'mahal' ? 'selected' : '' ?>>Harga tertinggi</option>
  </select>
</form>
<div class="grid">
  <?php foreach ($rows as $p) echo card($p); ?>
</div>
<?php if (!$rows): ?><p class="empty">Tidak ada baju yang cocok. Coba kata kunci lain.</p><?php endif; ?>
<?php require 'includes/footer.php'; ?>
