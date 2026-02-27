<?php
include '../config/koneksi.php';

// 1. Logika Filter (Ambil data dari URL/GET)
$tgl      = $_GET['tgl'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$status   = $_GET['status'] ?? '';
$id_cari  = $_GET['id'] ?? '';

// 2. Query SQL Dinamis
$sql = "SELECT `input-aspirasi`.*, kategori.ket_kategori 
        FROM `input-aspirasi` 
        JOIN kategori ON `input-aspirasi`.id_kategori = kategori.id_kategori 
        WHERE 1=1"; 

if (!empty($kategori)) {
    $sql .= " AND `input-aspirasi`.id_kategori = '$kategori'";
}
if (!empty($status)) {
    $sql .= " AND `input-aspirasi`.status = '$status'";
}
if (!empty($id_cari)) {
    $sql .= " AND `input-aspirasi`.id_pelaporan = '$id_cari'";
}
if (!empty($tgl)) {
    $sql .= " AND DATE(`input-aspirasi`.tanggal) = '$tgl'";
}

$sql .= " ORDER BY `input-aspirasi`.tanggal DESC";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengaduan Aspirasi</title>
    <style>
        body {
            background-color: #ffffff; 
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center; /* Membuat konten ke tengah vertikal */
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Container Biru Muda */
        .table-container {
            background-color: #98E4ED; 
            padding: 40px 30px 30px 30px; 
            border-radius: 20px;
            border: 1.5px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            width: 95%;
            max-width: 900px;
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
            text-transform: uppercase;
        }

        /* Styling Filter */
        .filter-section {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 14px;
        }

        .filter-section input, .filter-section select {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #333;
            outline: none;
        }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff; 
            border: 1px solid #333;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
            padding: 12px;
            border: 1px solid #333;
            text-transform: uppercase;
            font-size: 14px;
        }

        td {
            padding: 10px;
            border: 1px solid #333;
            text-align: center;
            font-size: 14px;
        }

        .btn-tanggapi {
            text-decoration: none;
            color: #1E6091;
            font-weight: bold;
        }

        .btn-tanggapi:hover {
            text-decoration: underline;
        }

        .reset-link {
            text-decoration: none;
            color: #d9534f;
            font-weight: bold;
        }

        .back-link {
            margin-top: 25px;
            display: inline-block;
            color: #1E6091;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="table-container">
        <h2>Data Aspirasi</h2>

        <form action="" method="GET" class="filter-section">
            Tanggal: 
            <input type="date" name="tgl" value="<?= $tgl; ?>" onchange="this.form.submit()">
            
            Kategori: 
            <select name="kategori" onchange="this.form.submit()">
                <option value="">-- Semua --</option>
                <option value="1" <?= $kategori == '1' ? 'selected' : ''; ?>>Sarana Kelas</option>
                <option value="2" <?= $kategori == '2' ? 'selected' : ''; ?>>Sarana Eskul</option>
                <option value="3" <?= $kategori == '3' ? 'selected' : ''; ?>>Sarana Kejuruan</option>
                <option value="4" <?= $kategori == '4' ? 'selected' : ''; ?>>Lingkungan</option>
            </select>

            Status:
            <select name="status" onchange="this.form.submit()">
                <option value="">-- Semua --</option>
                <option value="menunggu" <?= $status == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="proses" <?= $status == 'proses' ? 'selected' : ''; ?>>Proses</option>
                <option value="selesai" <?= $status == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
            </select>

            ID: <input type="text" name="id" value="<?= $id_cari; ?>" style="width: 50px;" onchange="this.form.submit()">
            
            <a href="data-pengaduan.php" class="reset-link">Reset</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query) > 0) { ?>
                    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>
                            <td><?= $data['id_pelaporan']; ?></td>
                            <td><?= $data['ket_kategori']; ?></td>
                            
                            <td style="color: <?= ($data['status'] == 'menunggu') ? 'green' : ($data['status'] == 'proses' ? 'orange' : 'green'); ?>; font-weight: bold;">
                                <?= strtoupper($data['status']); ?>
                            </td>

                            <td>
                                <a href="tanggapi.php?id=<?= $data['id_pelaporan']; ?>" class="btn-tanggapi">Lihat Detail</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">Data tidak ditemukan.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="back-link">Kembali ke halaman Admin</a>

</body>
</html>