<?php
include '../config/koneksi.php';

// 1. Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // 2. Query diperbarui: Mengambil data aspirasi, Nama Kategori, dan Nama Pelapor (JOIN ke tabel user)
    // Menggunakan backtick (`) pada input-aspirasi karena mengandung karakter khusus (-)
    $query = mysqli_query($koneksi, "SELECT `input-aspirasi`.*, kategori.ket_kategori, user.nama 
                                     FROM `input-aspirasi` 
                                     JOIN kategori ON `input-aspirasi`.id_kategori = kategori.id_kategori 
                                     JOIN user ON `input-aspirasi`.nis = user.nis 
                                     WHERE id_pelaporan = '$id'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='data-pengaduan.php';</script>";
        exit;
    }
}

// 3. Proses Update Tanggapan (Status & Feedback)
if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $feedback = mysqli_real_escape_string($koneksi, $_POST['feedback']);

    $update = mysqli_query($koneksi, "UPDATE `input-aspirasi` SET 
                status='$status', 
                feedback='$feedback' 
                WHERE id_pelaporan='$id'");

    if ($update) {
        echo "<script>
                alert('Tanggapan berhasil dikirim!');
                window.location='data-pengaduan.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanggapan Aspirasi</title>
    <style>
        body {
            background-color: #e3f2fd;
            font-family: Arial, Helvetica, sans-serif; /* Menggunakan font standar */
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 20px;
            border: 1.5px solid #333; /* Border tipis 1.5px sesuai tema */
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .card h2 {
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            font-size: 22px;
        }

        .detail-box {
            border: 1px dashed #333;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.8;
        }

        .detail-box b { display: inline-block; width: 110px; }

        .form-group { margin-bottom: 15px; }
        
        label { font-weight: bold; font-size: 14px; display: block; margin-bottom: 5px; }

        select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #333;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        textarea { resize: none; }

        button {
            width: 100%;
            padding: 12px;
            background-color: #B2F2BB; /* Hijau muda pastel */
            border: 1.5px solid #333;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover { background-color: #94d899; }
        
        .back { 
            display: block; 
            text-align: center; 
            margin-top: 15px; 
            text-decoration: none; 
            color: #1E6091; 
            font-size: 13px; 
            font-weight: bold; 
        }

        .back:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <h2>Detail & Tanggapi</h2>

    <div class="detail-box">
        <div><b>ID Laporan</b> : <?= $data['id_pelaporan']; ?></div>
        <div><b>NIS</b> : <?= $data['nis']; ?></div>
        <div><b>Nama Pelapor</b> : <?= $data['nama']; ?></div> <div><b>Kategori</b> : <?= $data['ket_kategori']; ?></div>
        <div><b>Lokasi</b> : <?= $data['lokasi']; ?></div>
        <div><b>Keterangan</b> : <?= $data['keterangan']; ?></div>
    </div>

    <form action="" method="POST" autocomplete="off">
        <div class="form-group">
            <label>Ubah Status</label>
            <select name="status">
                <option value="menunggu" <?= $data['status'] == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="proses" <?= $data['status'] == 'proses' ? 'selected' : ''; ?>>Proses</option>
                <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                       
            </select>
        </div>

        <div class="form-group">
            <label>Feedback Admin</label>
            <textarea name="feedback" rows="4" placeholder="Tulis feedback di sini..."><?= $data['feedback']; ?></textarea>
        </div>

        <button type="submit" name="update">Kirim Respon</button>
    </form>

    <a href="data-pengaduan.php" class="back">← Kembali ke Data</a>
</div>

</body>
</html>