<?php
require_once __DIR__ . '/config.php';

const SZ  = ['S', 'M', 'L', 'XL'];
const KAT = ['Kaos', 'Kemeja', 'Batik', 'Jaket', 'Sweater', 'Celana', 'Rok', 'Dress'];
const EMO = ['Kaos' => '👕', 'Kemeja' => '👔', 'Batik' => '👘', 'Jaket' => '🧥', 'Sweater' => '🧶', 'Celana' => '👖', 'Rok' => '👗', 'Dress' => '👗'];
const ST  = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Selesai', 'Ditolak', 'Dibatalkan'];

/* ---------- Database ---------- */
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, $opt);
        $pdo->query('SELECT 1 FROM settings LIMIT 1'); // pastikan tabel sudah ada
    } catch (PDOException $e) {
        // Pertama kali dijalankan: buat database + tabel otomatis
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, $opt);
            $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
        } catch (PDOException $e2) {
            http_response_code(500);
            exit('<h3>Gagal terhubung ke MySQL.</h3><p>Pastikan MySQL di XAMPP sudah Start, lalu cek includes/config.php.</p><pre>' . htmlspecialchars($e2->getMessage()) . '</pre>');
        }
    }
    seed($pdo);
    return $pdo;
}

function seed(PDO $pdo): void {
    if ($pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() == 0) {
        $pdo->prepare('INSERT INTO users (nama,email,hp,pass_hash,role) VALUES (?,?,?,?,?)')
            ->execute(['Admin Toko', 'admin@toko.com', '081200000000', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
    }
    if ($pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() == 0) {
        $st = $pdo->prepare('INSERT INTO products (nama,kat,harga,warna,deskripsi,gambar,stok_s,stok_m,stok_l,stok_xl) VALUES (?,?,?,?,?,?,?,?,?,?)');
        foreach (require __DIR__ . '/seed_data.php' as $i => $p) {
            $st->execute([$p[0], $p[1], $p[2], $p[3], $p[4], 'img/produk-' . ($i + 1) . '.jpeg',
                3 + ($i % 4) * 2, 6 + ($i % 3) * 2, 6 + ($i % 4), 2 + ($i % 3)]);
        }
    }
}

/* ---------- Bantu tampilan ---------- */
function esc($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n): string { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function root(): string { return $GLOBALS['root'] ?? ''; }
function badge(string $s): string { return '<span class="tag s' . array_search($s, ST) . '">' . esc($s) . '</span>'; }
function stok_total(array $p): int { return $p['stok_s'] + $p['stok_m'] + $p['stok_l'] + $p['stok_xl']; }
function stok_of(array $p, string $z): int { return (int)$p['stok_' . strtolower($z)]; }
function img_src(?string $g): string { return preg_match('#^(https?:|data:)#', (string)$g) ? $g : root() . $g; }

function thumb(array $p, bool $big = false): string {
    $img = $p['gambar'] ? '<img src="' . esc(img_src($p['gambar'])) . '" alt="' . esc($p['nama']) . '" onerror="this.remove()">' : '';
    return '<div class="thumb' . ($big ? ' big' : '') . '" style="background:' . esc($p['warna']) . '">' . $img . (EMO[$p['kat']] ?? '') . '</div>';
}
function card(array $p): string {
    return '<a class="card" href="' . root() . 'produk.php?id=' . $p['id'] . '">' . thumb($p) .
        '<h3>' . esc($p['nama']) . '</h3><small>' . esc($p['kat']) . '</small><b>' . rp($p['harga']) . '</b>' .
        (stok_total($p) ? '' : '<em>Stok habis</em>') . '</a>';
}

/* ---------- Sesi, flash, CSRF ---------- */
function flash(string $m): void { $_SESSION['flash'] = $m; }
function redirect(string $url): void { header('Location: ' . $url); exit; }
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check(): void {
    if (!isset($_POST['csrf'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(400); exit('Permintaan tidak valid (token CSRF). Muat ulang halaman.');
    }
}
function current_user(): ?array {
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) {
            $st = db()->prepare('SELECT * FROM users WHERE id=? AND aktif=1');
            $st->execute([$_SESSION['uid']]);
            $u = $st->fetch() ?: null;
            if (!$u) unset($_SESSION['uid']);
        }
    }
    return $u;
}
function need(?string $role = null): array {
    $u = current_user();
    if (!$u) redirect(root() . 'login.php');
    if ($role && $u['role'] !== $role) redirect(root() . 'index.php');
    return $u;
}

/* ---------- Logika toko ---------- */
function expire_orders(): void { // pesanan lewat batas bayar dibatalkan otomatis, stok dikembalikan
    $pdo = db();
    $st = $pdo->prepare('SELECT * FROM orders WHERE status=? AND batas < ?');
    $st->execute([ST[0], date('Y-m-d H:i:s')]);
    foreach ($st->fetchAll() as $o) cancel_order($o, ST[5]);
}
function cancel_order(array $o, string $status): void {
    $pdo = db(); $col = 'stok_' . strtolower($o['ukuran']);
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE products SET $col = $col + ? WHERE id=?")->execute([$o['qty'], $o['product_id']]);
    $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$status, $o['id']]);
    $pdo->commit();
}
function setting(string $k, string $default = ''): string {
    $st = db()->prepare('SELECT v FROM settings WHERE k=?'); $st->execute([$k]);
    $v = $st->fetchColumn();
    return $v === false || $v === null || $v === '' ? $default : $v;
}
function set_setting(string $k, string $v): void {
    db()->prepare('INSERT INTO settings (k,v) VALUES (?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute([$k, $v]);
}
/** Simpan gambar upload (maks 2 MB) ke $dir, kembalikan path relatif atau pesan galat */
function simpan_gambar(array $f, string $dir, string $prefix): array {
    if ($f['error'] !== UPLOAD_ERR_OK) return [null, 'Upload gagal. Coba lagi.'];
    if ($f['size'] > 2 * 1024 * 1024) return [null, 'Ukuran gambar maksimal 2 MB.'];
    $info = @getimagesize($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$info['mime'] ?? ''] ?? null;
    if (!$ext) return [null, 'File harus berupa gambar (JPG, PNG, WEBP, GIF).'];
    if (!is_dir(__DIR__ . '/../' . $dir)) mkdir(__DIR__ . '/../' . $dir, 0775, true);
    $nama = $prefix . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $dir . '/' . $nama)) return [null, 'Gagal menyimpan file.'];
    return [$dir . '/' . $nama, null];
}
function omzet(array $orders): int {
    return array_sum(array_map(fn($o) => in_array($o['status'], [ST[2], ST[3]]) ? $o['total'] : 0, $orders));
}
