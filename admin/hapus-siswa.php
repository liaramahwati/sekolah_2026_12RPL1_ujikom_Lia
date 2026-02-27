<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM user WHERE id='$id'");

echo "<script>
        alert('Data berhasil dihapus');
        window.location='data-siswa.php';
      </script>";
?>