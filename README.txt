BajuKu (versi PHP + MySQL)
==========================
Cara menjalankan (XAMPP):
1. Salin folder ini ke C:\xampp\htdocs\bajuku-php
2. Buka XAMPP Control Panel, Start Apache dan MySQL.
3. Buka http://localhost/bajuku-php/
   Database "bajuku", semua tabel, akun admin, dan 36 produk dibuat otomatis saat pertama dibuka.
   (Alternatif manual: import includes/schema.sql lewat phpMyAdmin.)

Akun admin: admin@toko.com / admin123
Koneksi database diatur di includes/config.php (bawaan XAMPP: user root, tanpa password).
Butuh PHP 8.0 atau lebih baru.

Struktur:
- index, katalog, produk, daftar, login, logout, profil, riwayat, transaksi  -> halaman pelanggan
- admin/  -> dashboard, produk, transaksi, laporan, pembayaran, user
- includes/ -> config, fungsi, header, footer, skema SQL, data produk awal
- uploads/bukti/ -> bukti bayar pelanggan; img/ -> foto produk dan QRIS
