<?php
include '../config/koneksi.php';

$query_text = "SELECT * FROM `user` WHERE username != 'admin'";
$query = mysqli_query($koneksi, $query_text);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        body {
            background-color: #ffffff; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
            padding: 20px;
        }

        h2 {
            color: #333;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .table-container {
            background-color: #98E4ED; 
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 95%;
            max-width: 900px;
        }

        .nav-actions {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-tambah {
            text-decoration: none;
            background-color: #B2F2BB; 
            color: #333;
            padding: 8px 15px;
            border-radius: 10px;
            border: 1px solid #333;
            font-weight: bold;
            font-size: 14px;
        }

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
    </style>
</head>
<body>

    <h3 style="color: #292929ff;">Tambah Data Siswa</h3>

    <div class="table-container">
        <div class="nav-actions">
           
            <a href="form-tambah-siswa.php" class="btn-tambah">+ Tambah Siswa</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['username']; ?></td>
                            <td style="font-family: monospace; font-weight: bold;"><?= $row['password']; ?></td>
                            <td><?= $row['nis']; ?></td>
                            <td><?= $row['kelas']; ?></td>
                            <td class="aksi">
                                <a href="edit-siswa.php?id=<?= $row['id']; ?>" class="edit">Edit</a> |
                                <a href="hapus-siswa.php?id=<?= $row['id']; ?>" 
                                   class="hapus"
                                   onclick="return confirm('Yakin mau hapus?')">
                                   Hapus
                                </a>
            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">Belum ada data siswa.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="back-link">Kembali ke halaman Admin</a>

</body>
</html>