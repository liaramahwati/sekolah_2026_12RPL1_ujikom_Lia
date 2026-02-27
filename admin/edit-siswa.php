<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $nis   = $_POST['nis'];
    $kelas = $_POST['kelas'];

    mysqli_query($koneksi, "
        UPDATE user 
        SET nama='$nama', nis='$nis', kelas='$kelas'
        WHERE id='$id'
    ");

    echo "<script>
            alert('Data berhasil diupdate');
            window.location='data-siswa.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>

    <style>
        /* Reset & Font Utama */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Calibri Light", "Calibri", sans-serif;
            background-color: #ffffff; /* Background putih bersih */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background-color: #bfe3ff; /* Biru muda tema kamu */
            padding: 40px;
            border-radius: 25px; 
            border: 1px solid #000; /* Garis tipis 1px */
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: left;
        }

        h2 {
            font-family: "Calibri Light", sans-serif;
            font-weight: 300;
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
            margin-left: 5px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 12px;
            border: 1.5px solid #000;
            font-family: Arial, sans-serif;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            background-color: #f0f9ff;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #b7f7c2; /* Hijau muda tema kamu */
            border: 1px solid #000;
            color: #000;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;

            margin-top: 10px;
        }

        button:hover {
            background-color: #a2e8ae;
           
        }

        /* Styling link agar di bawah dan rapi */
        .kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #1E6091;
            font-weight: bold;
            font-size: 15px;
        }

        .kembali:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Siswa</h2>

    <form method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

        <label>NIS</label>
        <input type="text" name="nis" value="<?= $data['nis']; ?>" required>

        <label>Kelas</label>
        <input type="text" name="kelas" value="<?= $data['kelas']; ?>" required>

        <button type="submit" name="update">Update Data</button>
    </form>

   <br><a href="data-siswa.php" class="kembali">Kembali ke Data Siswa</a><br>
</div>




</body>
</html>