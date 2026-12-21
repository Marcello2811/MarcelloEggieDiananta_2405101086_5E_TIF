<?php
// Pengaturan koneksi MySQL (bawaan XAMPP: user root, tanpa password)
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'bajuku';

date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) session_start();
