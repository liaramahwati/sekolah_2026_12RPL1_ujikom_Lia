<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nis      = $_POST['nis'];
    $kelas    = $_POST['kelas'];

    // Kita sebutkan nama kolomnya secara spesifik agar tidak tertukar
    $query = "INSERT INTO user (nama, username, password, nis, kelas) 
              VALUES ('$nama', '$username', '$password', '$nis', '$kelas')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Berhasil Disimpan'); window.location='data-siswa.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>