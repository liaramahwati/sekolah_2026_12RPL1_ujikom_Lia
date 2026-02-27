<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data berdasarkan id_kategori
    $query = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori = '$id'");

    if ($query) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='kategori.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='kategori.php';</script>";
    }
} else {
    header("Location: kategori.php");
}
?>