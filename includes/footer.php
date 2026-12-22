  </main>
  <?php if (!empty($isAdmin)): ?></div><?php endif; ?>
  <footer class="foot">
    <div class="foot-in">
      <div><b>BajuKu</b><p>Baju nyaman untuk dipakai setiap hari.</p></div>
      <div><p><a href="<?= root() ?>index.php">Beranda</a><a href="<?= root() ?>katalog.php">Katalog</a><?php if (empty($u)): ?><a href="<?= root() ?>login.php">Masuk</a><?php endif; ?></p><p>&copy; 2026 BajuKu</p></div>
    </div>
  </footer>
  <?php $msg = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); ?>
  <div id="toast" role="status" class="<?= $msg ? 'show' : '' ?>"><?= esc($msg) ?></div>
  <script src="<?= root() ?>js/script.js"></script>
</body>
</html>
