<?php
session_start();
include '../config/koneksi.php';

// 1. Cek Login
if(!isset($_SESSION['nis'])){
    header("Location: ../login.php");
    exit;
}

$nis_login = $_SESSION['nis'];

// 2. Query mengambil data pengaduan milik user yang login
$query = mysqli_query(
    $koneksi,
    "SELECT 
        `input-aspirasi`.id_pelaporan,
        `input-aspirasi`.nis,
        `input-aspirasi`.tanggal, 
        kategori.ket_kategori,
        `input-aspirasi`.status,
        `input-aspirasi`.lokasi,
        `input-aspirasi`.keterangan
     FROM `input-aspirasi`
     JOIN kategori 
        ON `input-aspirasi`.id_kategori = kategori.id_kategori
     WHERE `input-aspirasi`.nis = '$nis_login'
     ORDER BY `input-aspirasi`.id_pelaporan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan</title>
    <style>
        body {
            background-color: #ffffff; 
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Bagian ini yang membuat container ke tengah layar secara vertikal */
            justify-content: center; 
            height: 90vh; /* Mengambil tinggi penuh layar browser */
            box-sizing: border-box;
        }

        /* Container kotak biru muda */
        .table-container {
            background-color: #98E4ED; 
            padding: 40px 30px 30px 30px; 
            border-radius: 20px;
            border: 1.5px solid #000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 850px; 
            overflow-x: auto;
        }

        /* Judul di dalam kotak biru */
        .table-container h2 {
            color: #333;
            margin-top: 0; 
            margin-bottom: 25px; 
            font-weight: bold;
            font-size: 24px;
            text-align: center;
        }

        /* Tabel putih polos */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
        }

        th, td {
            border: 1px solid #000; 
            padding: 12px 8px;
            text-align: center;
            font-size: 14px;
            color: #333;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .btn-detail {
            color: #1E6091;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-detail:hover {
            text-decoration: underline;
        }

        .back-link {
            margin-top: 25px;
            display: inline-block;
            color: #1E6091;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="table-container">
        <h2>Riwayat Aspirasi</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIS</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query) > 0) { ?>
                    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= $data['id_pelaporan']; ?></td>
                            <td><?= $data['nis']; ?></td>
                            <td>
                                <?php 
                                if (!empty($data['tanggal']) && $data['tanggal'] != '0000-00-00') {
                                    echo date("d/m/Y", strtotime($data['tanggal']));
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                            <td><?= $data['ket_kategori']; ?></td>
                            <td><?= $data['lokasi']; ?></td>
                            
                            <td style="color: <?= ($data['status'] == 'menunggu') ? 'green' : ($data['status'] == 'proses' ? 'orange' : 'green'); ?>;">
                                <b><?= strtoupper($data['status']); ?></b>
                            </td>

                            <td>
                                <a href="detail-pengaduan.php?id=<?= $data['id_pelaporan']; ?>" class="btn-detail">Lihat Detail</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7">Anda belum pernah mengirim aspirasi.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="back-link">kembali ke halaman SISWA</a>

</body>
</html>