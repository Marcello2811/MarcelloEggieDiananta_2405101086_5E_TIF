# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Marcello Eggie Diananta
- NIM: 2405101086
- Kelas: 5E
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027

## Deskripsi Aplikasi

**BajuKu** adalah aplikasi web penjualan baju berbasis PHP Native dan MySQL. Pelanggan dapat melihat katalog, memesan baju sesuai ukuran, mengunggah bukti pembayaran, dan memantau status pesanan. Admin dapat mengelola produk, pengguna, pembayaran, transaksi, dan laporan penjualan.

## Teknologi yang Digunakan

- Frontend: HTML, CSS, JavaScript
- Backend: PHP Native (PHP 8.0 atau lebih baru) dengan PDO
- Database: MySQL/MariaDB
- Tools: Visual Studio Code, XAMPP

## Fitur yang Diimplementasikan

1. Daftar akun, login, logout, dan peran admin/pelanggan.
2. Katalog produk per kategori, pencarian, dan detail produk.
3. Pemesanan baju berdasarkan ukuran (S, M, L, XL) dengan pengelolaan stok.
4. Unggah bukti pembayaran dan pembatalan pesanan.
5. Pembatalan otomatis pesanan yang melewati batas bayar.
6. Riwayat dan detail transaksi.
7. Pengelolaan profil, alamat, dan kata sandi.
8. Dashboard admin serta pengelolaan produk dan pengguna.
9. Verifikasi pembayaran, pengisian nomor resi, dan pengaturan pembayaran.
10. Laporan penjualan.
11. Kata sandi di-hash dan perlindungan token CSRF.

## Struktur Folder

```
├── admin/           # Halaman admin
├── css/             # File gaya
├── database/        # File database.sql
├── img/             # Foto produk dan QRIS
├── includes/        # Konfigurasi, fungsi, header, footer, data awal
├── js/              # File JavaScript
├── screenshots/     # Screenshot hasil implementasi
├── uploads/         # Bukti pembayaran
├── index.php        # Beranda
├── katalog.php      # Katalog
├── produk.php       # Detail produk
├── daftar.php       # Pendaftaran
├── login.php        # Login
├── logout.php       # Logout
├── profil.php       # Profil
├── riwayat.php      # Riwayat transaksi
├── transaksi.php    # Detail transaksi
└── README.md
```

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository ke folder `htdocs`:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Marcello2811/MarcelloEggieDiananta_2405101086_5E_TIF.git bajuku-php
   ```
2. Buka XAMPP Control Panel, lalu Start **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, pilih menu **Import**, lalu import `database/database.sql`. Database `bajuku` dibuat otomatis oleh file tersebut.
4. Sesuaikan koneksi di `includes/config.php` jika perlu (bawaan: user `root`, tanpa password).
5. Buka `http://localhost/bajuku-php/`. Akun admin dan data produk awal dibuat otomatis.

Akun admin untuk pengujian: `admin@toko.com` / `admin123`

## Database

- DBMS: MySQL/MariaDB
- Versi Database: [isi sesuai versi di phpMyAdmin]
- Nama Database: `bajuku`
- File Database: `database/database.sql`

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `screenshots/`.
