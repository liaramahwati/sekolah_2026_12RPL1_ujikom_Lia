<?php
include '../config/koneksi.php';

$query_text = "SELECT * FROM `kategori`";
$query = mysqli_query($koneksi, $query_text);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>
    <style>
        body {
            background-color: #ffffff; /* Latar belakang putih */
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
        }

        /* Container Biru Muda khas desain admin kamu */
        .table-container {
            background-color: #98E4ED; 
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 95%;
            max-width: 700px; /* Sedikit dilebarkan untuk aksi */
        }

        .nav-actions {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-tambah {
            text-decoration: none;
            background-color: #B2F2BB; /* Hijau muda */
            color: #333;
            padding: 8px 15px;
            border-radius: 10px;
            border: 1px solid #333;
            font-weight: bold;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-tambah:hover {
            background-color: #94d899;
        }

        /* Tabel Rapi Putih Polos */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff; 
            border: 1px solid #333;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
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
            color: #333;
        }

        /* Style untuk tombol Edit dan Hapus */
        .btn-edit {
            text-decoration: none;
            background-color: #98E4ED;
            color: #333;
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #333;
            font-size: 12px;
            font-weight: bold;
            margin-right: 5px;
        }

        .btn-hapus {
            text-decoration: none;
            background-color: #ff8787;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #333;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-edit:hover { background-color: #7bcbd4; }
        .btn-hapus:hover { background-color: #e06666; }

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

    <h2> + Kategori Aspirasi</h2>

    <div class="table-container">
        <div class="nav-actions">
            <span style="font-weight: bold; color: #333;"></span>
            <a href="form-kategori.php" class="btn-tambah">+ Tambah Kategori</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="20%">Id Kategori</th>
                    <th>Keterangan Kategori</th>
                    <th width="25%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= $row['id_kategori']; ?></td>
                            <td><?= $row['ket_kategori']; ?></td>
                            <td>
                                <a href="edit-kategori.php?id=<?= $row['id_kategori']; ?>" class="btn-edit">Edit</a>
                                <a href="hapus-kategori.php?id=<?= $row['id_kategori']; ?>" 
                                   class="btn-hapus" 
                                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="3">Belum ada kategori.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="back-link">Kembali ke halaman admin</a>

</body>
</html>