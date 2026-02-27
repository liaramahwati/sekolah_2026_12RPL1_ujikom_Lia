<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Kotak Container Biru Muda sesuai desain halaman Siswa */
        .admin-container {
            background-color: #98E4ED; 
            padding: 40px;
            border-radius: 20px;
            border: 2px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 500px;
        }

        h2 {
            margin: 0;
            color: #333;
            font-weight: 900;
            font-size: 24px;
        }

        h3 {
            margin: 5px 0 30px 0;
            color: #333;
            font-weight: 800;
            font-size: 20px;
        }

        /* Styling Menu Link */
        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .menu-link {
            text-decoration: none;
            color: #1E6091;
            font-weight: bold;
            font-size: 18px;
            transition: 0.2s;
        }

        .menu-link:hover {
            text-decoration: underline;
        }

        /* Logout dengan warna hijau sesuai desain */
        .logout-link {
            margin-top: 20px;
            text-decoration: none;
            color: #2D6A4F;
            font-weight: bold;
            font-size: 18px;
        }

        .logout-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="admin-container">
        <h2>Haii 👋</h2>
        <h3>Selamat Datang, mimin</h3>

        <div class="menu-list">
            <a href="data-pengaduan.php" class="menu-link">Data Aspirasi</a>
            <a href="data-siswa.php" class="menu-link">Data Siswa</a>
            <a href="kategori.php" class="menu-link">Kategori</a>
            <a href="laporan.php" class="menu-link">Laporan</a>
            <a href="history.php" class="menu-link">History</a>


            <a href="../logout.php" class="logout-link">Logout</a>
        </div>
    </div>

</body>
</html>