<?php
require_once 'includes/functions.php';
$_SESSION = [];
session_destroy();
session_start();
flash('Anda sudah keluar');
redirect('login.php');
