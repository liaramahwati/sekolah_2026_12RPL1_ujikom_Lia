<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman SISWA</title>
    <style>
        /* Mengatur font dan posisi kotak tetap di tengah */
        body {
            background-color: #ffffff; /* Latar belakang layar jadi putih */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Kotak utama tetap berwarna biru sesuai sketsa */
        .container {
            background-color: #98E4ED; 
            padding: 40px;
            border: 2px solid #333; 
            border-radius: 15px; /* Tambahan sedikit lengkungan biar lebih rapi */
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); /* Shadow halus agar kotak terlihat menonjol */
        }

        /* Styling Judul */
        h1 {
            margin: 0;
            color: #1a1a1a;
            font-size: 28px;
            font-weight: 900;
        }

        .welcome-text {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #333;
        }

        /* Styling Menu Link */
        .menu-box a {
            display: block;
            text-decoration: none;
            color: #1E6091; 
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .menu-box a:hover {
            color: #164469;
            padding-left: 10px;
        }

        /* Styling Logout */
        .logout-link {
            display: inline-block;
            margin-top: 20px;
            color: #2D6A4F !important; 
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
        }

        .logout-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php
session_start();
if(!isset($_SESSION['nis'])){
    header("Location: ../login.php");
    exit;
}
?>

<div class="container">
    <h1>Haloo 👋</h1>
    <div class="welcome-text">Selamat Datang, <?= $_SESSION['nama']; ?></div>

    <div class="menu-box">
        <a href="form-pengaduan.php">Isi Pengaduan</a>
        <a href="data-pengaduan.php">Lihat Riwayat Pengaduan</a>
        <a href="../password/ganti-password.php">Ganti Password</a>
    </div>

    <a href="../logout.php" class="logout-link">Logout</a>
</div>

</body>
</html>