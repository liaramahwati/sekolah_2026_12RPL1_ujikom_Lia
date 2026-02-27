<?php
// Mulai session di baris paling atas
session_start();

// 1. Validasi: Pastikan user sudah login dan NIS ada di session
if (!isset($_SESSION['nis']) || empty($_SESSION['nis'])) {
    echo "<script>alert('Sesi habis atau Anda belum login. Silakan login ulang!'); window.location='../login.php';</script>";
    exit;
}

// Pastikan koneksi database terpanggil
include '../config/koneksi.php'; 

if (isset($_POST['kirim'])) {

    // 1. Tangkap data dari form
     $nis = $_SESSION['nis'];
    $id_kategori = $_POST['id_kategori'];
    $tanggal = date("Y-m-d H:i:s");
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];
    $status = "menunggu";

    // Ambil NIS dari session yang sudah dicek di atas
    $nis = $_SESSION['nis'];

    // DEBUG: Hapus baris ini jika sudah berhasil (hanya untuk cek NIS apa yang dikirim)
    // echo "NIS yang dikirim: " . $nis; exit; 

    // 2. Perintah SQL untuk memasukkan data (INSERT)
    // Pastikan NIS dikirim sebagai string (ada kutip satu)
    $tanggal = date("Y-m-d");
    $query = "INSERT INTO `input-aspirasi` (nis, id_kategori, tanggal, lokasi, keterangan, status, feedback) VALUES ('$nis', '$id_kategori', '$tanggal', '$lokasi', '$keterangan', 'menunggu', '')";

    // 3. Jalankan query
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        echo "<script>
                alert('Laporan berhasil dikirim!');
                window.location='data-pengaduan.php';
              </script>";
    } else {
        // Tampilkan error spesifik dari database
        echo "Gagal mengirim laporan: ". mysqli_error($koneksi);
    }

}
?>