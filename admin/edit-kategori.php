<?php
session_start();
include '../config/koneksi.php';

/** * 1. PROTEKSI HALAMAN
 * Memastikan hanya admin yang sudah login yang bisa mengakses
 */
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

/** * 2. AMBIL DATA LAMA
 * Mengambil ID dari URL untuk menampilkan data yang ingin diedit
 */
if (isset($_GET['id'])) {
    $id_url = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query_ambil = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori = '$id_url'");
    $data = mysqli_fetch_assoc($query_ambil);

    // Jika ID tidak ditemukan di database
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='kategori.php';</script>";
        exit;
    }
} else {
    // Jika akses file tanpa parameter ID di URL
    header("Location: kategori.php");
    exit;
}

/** * 3. PROSES UPDATE DATA
 * Dijalankan saat tombol 'Update Data' diklik
 */
if (isset($_POST['update'])) {
    $id_baru = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $ket_kategori = mysqli_real_escape_string($koneksi, $_POST['ket_kategori']);

    // Menggunakan $id_url sebagai acuan WHERE agar Primary Key bisa diubah jika perlu
    $query_update = mysqli_query($koneksi, "UPDATE kategori SET 
                    id_kategori = '$id_baru', 
                    ket_kategori = '$ket_kategori' 
                    WHERE id_kategori = '$id_url'");

    if ($query_update) {
        echo "<script>alert('Data kategori berhasil diperbarui!'); window.location='kategori.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data! Periksa apakah ID sudah digunakan.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Admin</title>
    <style>
        body {
            background-color: #e3f2fd; /* Biru muda cerah */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Desain Kotak Putih Ramping */
        .form-container {
            background-color: #ffffff; 
            padding: 25px 30px;
            border-radius: 20px;
            border: 1px solid #333;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 330px; 
        }

        .form-container h2 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 900;
            font-size: 20px;
            color: #333;
           
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 4px;
            color: #333;
            font-size: 13px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #333;
            border-radius: 8px;
            box-sizing: border-box; 
            background-color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        /* Tombol Update Hijau */
        .btn-update {
            background-color: #B2F2BB; 
            color: #333;
            border: 1px solid #333;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 15px;
            margin-top: 5px;
            transition: 0.2s;
        }

        .btn-update:hover {
            background-color: #94d899;
   
        }

        .back-link {
            margin-top: 20px;
            display: inline-block;
            color: #1E6091;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Edit Kategori</h2>

        <form action="edit-kategori.php" method="POST">
            <label>ID Kategori</label>
            <input type="text" name="id_kategori" value="<?= htmlspecialchars($data['id_kategori']); ?>" required>

            <label>Nama Kategori</label>
            <input type="text" name="ket_kategori" value="<?= htmlspecialchars($data['ket_kategori']); ?>" required>

            <button type="submit" name="update" class="btn-update">Update Data</button>
        </form>
    </div>

    <a href="kategori.php" class="back-link">Kembali ke Daftar Kategori</a>

</body>
</html>