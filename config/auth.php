<?php
// 1. Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// 2. Cek apakah user sudah login (apakah ada ID User di session?)
if (!isset($_SESSION['id_user'])) {
// Jika tidak ada, tendang kembali ke halaman login utama
header("location:../index.php?pesan=belum_login");
exit();
}
?>