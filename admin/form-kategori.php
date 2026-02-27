<?php
include '../config/koneksi.php';

// Logika Simpan Data
if (isset($_POST['simpan'])) {
    $id_kategori  = $_POST['id_kategori'];
    $ket_kategori = $_POST['ket_kategori'];

    $insert = mysqli_query($koneksi, "INSERT INTO kategori (id_kategori, ket_kategori) VALUES ('$id_kategori', '$ket_kategori')");

    if ($insert) {
        echo "<script>
                alert('Kategori berhasil ditambahkan!');
                window.location='kategori.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambah data! Periksa apakah ID sudah ada.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
    <style>
        body {
            background-color: #e3f2fd; /* Latar biru muda */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Kotak ramping konsisten dengan Tambah Siswa */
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
            text-transform: uppercase;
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
            border: 1.5px solid #333;
            border-radius: 8px;
            box-sizing: border-box; 
            background-color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        /* Tombol Simpan Hijau */
        button {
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

        button:hover {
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
        <h2>Tambah Kategori</h2>

        <form action="" method="POST">
            <label>ID Kategori</label>
            <input type="text" name="id_kategori" required>

            <label>Nama Kategori</label>
            <input type="text" name="ket_kategori" required>

            <button type="submit" name="simpan">Simpan Kategori</button>
        </form>
    </div>

    <a href="kategori.php" class="back-link">Kembali ke halaman Kategori</a>

</body>
</html>