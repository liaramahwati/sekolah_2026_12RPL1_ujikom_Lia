<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $id_kategori  = $_POST['id_kategori'];
    $ket_kategori = $_POST['ket_kategori'];

    $query = "INSERT INTO kategori (id_kategori, ket_kategori)
              VALUES ('$id_kategori', '$ket_kategori')";

    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        echo "<script>
                alert('Kategori berhasil ditambahkan!');
                window.location='kategori.php';
              </script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
?>