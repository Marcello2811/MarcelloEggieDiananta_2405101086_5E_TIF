<?php
$root = '../';
require_once '../includes/functions.php';
need('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    db()->prepare("UPDATE users SET aktif = 1 - aktif WHERE id=? AND role<>'admin'")->execute([(int)($_POST['id'] ?? 0)]);
    redirect('user.php');
}
$rows = db()->query('SELECT * FROM users ORDER BY id')->fetchAll();
$judul = 'Kelola pengguna';
require '../includes/header.php';
?>
<h1>Kelola pengguna</h1>
<div class="scroll"><table>
  <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $x): ?>
    <tr><td><?= esc($x['nama']) ?><br><small><?= esc($x['alamat'] ?: '-') ?></small></td><td><?= esc($x['email']) ?></td><td><?= $x['role'] ?></td>
      <td><?= $x['aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
      <td><?php if ($x['role'] !== 'admin'): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="ghost"><?= $x['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
      <?php endif; ?></td></tr>
  <?php endforeach; ?>
</table></div>
<?php require '../includes/footer.php'; ?>
