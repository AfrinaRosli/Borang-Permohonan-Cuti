
<?php
session_start();

// Ambil mesej dan ralat
$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['errors'] ?? [];

// Ambil data untuk dipaparkan
$nama = $_SESSION['paparan_nama'] ?? '';
$email = $_SESSION['paparan_email'] ?? '';
$tujuan = $_SESSION['paparan_tujuan'] ?? '';
$no_matrik = $_SESSION['paparan_no_matrik'] ?? '';
$jantina = $_SESSION['paparan_jantina'] ?? '';
$hari = $_SESSION['paparan_hari'] ?? '';
$tarikh = $_SESSION['paparan_tarikh'] ?? '';

// Kosongkan data sementara
unset(
    $_SESSION['message'],
    $_SESSION['errors'],
    $_SESSION['paparan_nama'],
    $_SESSION['paparan_email'],
    $_SESSION['paparan_tujuan'],
    $_SESSION['paparan_no_matrik'],
    $_SESSION['paparan_jantina'],
    $_SESSION['paparan_hari'],
    $_SESSION['paparan_tarikh']
);

// Panggil fail paparan
require 'borang.view.php';
?>
