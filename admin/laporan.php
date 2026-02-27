<?php
include '../config/koneksi.php';

// Ambil data filter
$kategori_pilih = $_GET['kategori'] ?? '';
$nis_cari = $_GET['nis'] ?? '';

// Perbaikan nama tabel menggunakan backtick
$query_text = "SELECT `input-aspirasi`.*, kategori.ket_kategori 
FROM `input-aspirasi`
JOIN kategori ON `input-aspirasi`.id_kategori = kategori.id_kategori
WHERE 1=1";

if (!empty($kategori_pilih)) {
    $query_text .= " AND `input-aspirasi`.id_kategori = '$kategori_pilih'";
}

if (!empty($nis_cari)) {
    $query_text .= " AND `input-aspirasi`.nis = '$nis_cari'";
}

$query_text .= " ORDER BY `input-aspirasi`.id_pelaporan DESC";
$query = mysqli_query($koneksi, $query_text);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Aspirasi</title>
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        h2 {
            color: #333;
            font-weight: 900;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Container Biru Muda Utama */
        .report-container {
            background-color: #98E4ED; 
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 95%;
            max-width: 900px;
        }

        /* Styling Form Filter */
        .filter-section {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
            font-weight: bold;
        }

        .filter-section select, 
        .filter-section input {
            padding: 8px;
            border-radius: 8px;
            border: 1.5px solid #333;
            outline: none;
        }

        .btn-filter {
            background-color: #B2F2BB;
            color: #333;
            border: 1px solid #333;
            padding: 8px 15px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-filter:hover {
            background-color: #94d899;
        }

        .btn-reset {
            text-decoration: none;
            color: #d9534f;
            font-size: 14px;
        }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border: 1.5px solid #333;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #f2f2f2;
            padding: 12px;
            border: 1px solid #333;
            text-transform: uppercase;
            font-size: 13px;
        }

        td {
            padding: 10px;
            border: 1px solid #333;
            text-align: center;
            font-size: 14px;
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

    <h2>Laporan Aspirasi</h2>

    <div class="report-container">
        <form action="" method="GET" class="filter-section">
            <div>
                <label>Kategori:</label>
                <select name="kategori">
                    <option value="">-- Semua --</option>
                    <option value="1" <?= $kategori_pilih == '1' ? 'selected' : '' ?>>Sarana Kelas</option>
                    <option value="2" <?= $kategori_pilih == '2' ? 'selected' : '' ?>>Sarana Eskul</option>
                    <option value="3" <?= $kategori_pilih == '3' ? 'selected' : '' ?>>Sarana Kejuruan</option>
                    <option value="4" <?= $kategori_pilih == '4' ? 'selected' : '' ?>>Sarana Lingkungan</option>
                </select>
            </div>

            <div>
                <label>NIS:</label>
                <input type="text" name="nis" placeholder="Cari NIS..." value="<?= $nis_cari ?>">
            </div>

            <button type="submit" class="btn-filter">Filter Data</button>
            <a href="laporan.php" class="btn-reset">Reset</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIS</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= $row['id_pelaporan']; ?></td>
                            <td><?= $row['nis']; ?></td>
                            <td><?= $row['ket_kategori']; ?></td>
                            <td><?= $row['lokasi']; ?></td>
                            <td style="font-weight: bold; text-transform: uppercase; color: #2D6A4F;">
                                <?= $row['status']; ?>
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

    <a href="index.php" class="back-link">Kembali ke halaman admin</a>

</body>
</html>