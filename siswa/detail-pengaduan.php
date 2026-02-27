<?php
session_start();
// Cek apakah user sudah login
if(!isset($_SESSION['nis'])){
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$nis_login = $_SESSION['nis']; 
$id = $_GET['id']; 

// Query untuk mengambil data detail
$query = mysqli_query($koneksi, "SELECT 
    `input-aspirasi`.*,
    `user`.`nama`,
    `kategori`.`ket_kategori`
    FROM `input-aspirasi`
    JOIN `user` ON `input-aspirasi`.`nis` = `user`.`nis`
    JOIN `kategori` ON `input-aspirasi`.`id_kategori` = `kategori`.`id_kategori`
    WHERE `input-aspirasi`.`id_pelaporan`='$id' 
    AND `input-aspirasi`.`nis` = '$nis_login'");

if(mysqli_num_rows($query) == 0){
    echo "<script>alert('Data tidak ditemukan!'); window.location='data-pengaduan.php';</script>";
    exit;
}

$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan Saya</title>
    <style>
        body {
            background-color: #e3f2fd; /* Latar belakang biru muda sesuai permintaan */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Kotak Putih Rapi */
        .detail-container {
            background-color: #ffffff; 
            padding: 30px;
            border-radius: 25px;
            border: 1px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 95%;
            max-width: 450px; /* Dibuat ramping agar tidak terlalu lebar */
        }

        .detail-container h2 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 900;
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .info-row {
            margin-bottom: 12px;
            line-height: 1.6;
            color: #444;
        }

        .info-row strong {
            color: #000;
            display: inline-block;
            width: 120px; /* Agar label kiri sejajar */
        }

        .status-box {
            font-weight: bold;
            color: green;
            text-transform: uppercase;
        }

        /* Styling Feedback Admin */
        h3 {
            font-size: 18px;
            margin-top: 25px;
            margin-bottom: 10px;
            font-style: italic;
            color: #333;
        }

        .feedback-box {
            width: 100%;
            padding: 15px;
            border: 1.5px solid #333;
            border-radius: 12px;
            background-color: #f9f9f9;
            box-sizing: border-box;
            min-height: 80px;
            font-size: 15px;
            color: #000000ff;
        }

        .back-link {
            margin-top: 25px;
            display: inline-block;
            color: #1E6091;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="detail-container">
        <h2>Detail Pengaduan</h2>
        
        <div class="info-row"><strong>ID Laporan:</strong> <?= $data['id_pelaporan'] ?></div>
        <div class="info-row"><strong>NIS:</strong> <?= $data['nis'] ?></div>
        <div class="info-row"><strong>Nama Pelapor:</strong> <?= $data['nama'] ?></div>
        <div class="info-row"><strong>Kategori:</strong> <?= $data['ket_kategori'] ?></div>
        <div class="info-row"><strong>Lokasi:</strong> <?= $data['lokasi'] ?></div>
        <div class="info-row"><strong>Keterangan:</strong> <?= $data['keterangan'] ?></div>
        <div class="info-row"><strong>Status:</strong> 
            <span class="status-box"><?= $data['status']; ?></span>
        </div>

        <h3 style="color: #b32121ff;">Feedback Admin</h3>
        <div class="feedback-box">
            <?= $data['feedback'] ? $data['feedback'] : "Belum ada feedback dari admin."; ?>
        </div>
    </div>

    <a href="data-pengaduan.php" class="back-link">Kembali ke Riwayat</a>

</body>
</html>