<?php
include 'config/koneksi.php';
// 1. Ambil ID dari URL menggunakan $_GET
$id_pelaporan = $_GET['id'];
// 2. Query untuk mengambil satu data lengkap (Gunakan JOIN agar data kategori muncul)
$query = mysqli_query($koneksi, "SELECT * FROM `input-aspirasi` 
JOIN kategori ON `input-aspirasi`.id_kategori = kategori.id_kategori 
WHERE id_pelaporan = '$id_pelaporan'");
$query = mysqli_query($koneksi, "SELECT * FROM `input-aspirasi` 
JOIN kategori ON `input-aspirasi`.id_kategori = kategori.id_kategori 
WHERE id_pelaporan = '$id_pelaporan'");
// 3. Ubah hasil query menjadi array
$data = mysqli_fetch_assoc($query);
// Jika data tidak ditemukan, kembali ke halaman utama
if (!$data) {
header("location:index.php");
exit();
}
?>
<h2>Detail Pengaduan #<?= $data['id_pelaporan']; ?></h2>
<hr>
<table cellpadding="8">
<tr>
<td><strong>NIS Pelapor</strong></td>
<td>: <?= $data['nis']; ?></td>
</tr>
<tr>
<td><strong>Kategori</strong></td>
<td>: <?= $data['ket_kategori']; ?></td>
</tr>
<tr>
<td><strong>Lokasi</strong></td>
<td>: ? $data['lokasi']; ?/td>
</tr>
<tr>
<td><strong>Isi Laporan</strong></td>
<td>: ? $data['keterangan']; ?/td>
</tr>
<tr>
<td><strong>Status Saat Ini</strong></td>
<td>: <span style="color: red;"><?= strtoupper($data['status']); ?></span></td>
</tr>
<tr>
<td><strong>Tanggapan Admin</strong></td>
<td>: <i><?= $data['feedback'] ? $data['feedback'] : "Belum ada respon dari admin."; ?></i></td>
</tr>
</table>
<br>
<a href="index.php">Kembali ke Daftar</a>