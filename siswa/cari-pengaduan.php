<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cari Data Pengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="card">
    <h3>Cari Data Pengaduan</h3>
    
    <?php if(isset($_GET['id_baru'])): ?>
        <div class="msg">
            ✅ Berhasil! ID Pengaduan Anda adalah: <strong><?= $_GET['id_baru'] ?></strong><br>
            Silakan masukkan ID di bawah untuk cek detail.
        </div>
    <?php endif; ?>

    <!-- Action disesuaikan dengan nama file detail -->
    <form action="detail-pengaduan.php" method="GET">
        <input type="text" name="id" placeholder="Masukkan ID Pengaduan" required>
        <button type="submit" class="btn-blue">KIRIM</button>
    </form>
</div>

</body>
</html>