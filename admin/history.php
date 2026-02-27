<?php
session_start();
include '../config/koneksi.php';

// 1. KEAMANAN
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// 2. LOGIKA FILTER
$where = "WHERE `input-aspirasi`.status IN ('selesai', 'ditolak')"; 

if (!empty($_GET['tgl'])) {
    $where .= " AND DATE(`input-aspirasi`.tanggal) = '" . mysqli_real_escape_string($koneksi, $_GET['tgl']) . "'";
}
if (!empty($_GET['kategori'])) {
    $where .= " AND `input-aspirasi`.id_kategori = '" . mysqli_real_escape_string($koneksi, $_GET['kategori']) . "'";
}
if (!empty($_GET['status'])) {
    $where .= " AND `input-aspirasi`.status = '" . mysqli_real_escape_string($koneksi, $_GET['status']) . "'";
}
if (!empty($_GET['id'])) {
    $where .= " AND `input-aspirasi`.id_pelaporan = '" . mysqli_real_escape_string($koneksi, $_GET['id']) . "'";
}

// 3. QUERY UTAMA
$sql = "SELECT `input-aspirasi`.*, kategori.ket_kategori 
        FROM `input-aspirasi` 
        JOIN kategori ON `input-aspirasi`.id_kategori = kategori.id_kategori 
        $where ORDER BY tanggal DESC";

$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>History Aspirasi - Admin</title>
    <style>
        /* Desain Konsisten dengan halaman lain */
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
            box-sizing: border-box;
        }

        .table-container {
            background-color: #98E4ED; /* Warna biru muda konsisten */
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #333; /* Border 1px sesuai permintaan */
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 1000px;
        }

        .table-container h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: 900;
            text-transform: uppercase;
            color: #333;
        }

        /* Form Filter Rapi */
        .filter-section {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            font-size: 14px;
            font-weight: bold;
        }

        .filter-section input, .filter-section select {
            padding: 6px 10px;
            border: 1px solid #333;
            border-radius: 8px;
            outline: none;
        }

        /* Tabel Standar */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff; 
            border: 1px solid #333;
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

        /* Warna Status */
        .status-selesai { color: green; font-weight: bold; }
        .status-ditolak { color: red; font-weight: bold; }

        .btn-detail {
            color: #1E6091;
            text-decoration: none;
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

        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="table-container">
        <h2>History Aspirasi</h2>

        <form method="GET" class="filter-section">
            Tgl: <input type="date" name="tgl" value="<?= $_GET['tgl'] ?? ''; ?>" onchange="this.form.submit()">
            
            Kat: <select name="kategori" onchange="this.form.submit()">
                <option value="">Semua</option>
                <?php
                $kats = mysqli_query($koneksi, "SELECT * FROM kategori");
                while($k = mysqli_fetch_assoc($kats)){
                    $selected = (isset($_GET['kategori']) && $_GET['kategori'] == $k['id_kategori']) ? 'selected' : '';
                    echo "<option value='$k[id_kategori]' $selected>$k[ket_kategori]</option>";
                }
                ?>
            </select>

            Status: <select name="status" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="selesai" <?= (isset($_GET['status']) && $_GET['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                <option value="ditolak" <?= (isset($_GET['status']) && $_GET['status'] == 'ditolak') ? 'selected' : ''; ?>>Ditolak</option>
            </select>

            ID: <input type="text" name="id" placeholder="..." value="<?= $_GET['id'] ?? ''; ?>" style="width: 60px;" onchange="this.form.submit()">
            
            <a href="history.php" style="color:red; font-size:12px; text-decoration:none;">[Reset]</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIS</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $row['id_pelaporan']; ?></td>
                        <td><?= $row['nis']; ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><?= $row['ket_kategori']; ?></td>
                        <td class="<?= ($row['status'] == 'selesai') ? 'status-selesai' : 'status-ditolak'; ?>">
                            <?= strtoupper($row['status']); ?>
                        </td>
                        <td>
                            <a href="tanggapi.php?id=<?= $row['id_pelaporan']; ?>" class="btn-detail">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">Data tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="back-link">Kembali ke Halaman Admin</a>

</body>
</html>