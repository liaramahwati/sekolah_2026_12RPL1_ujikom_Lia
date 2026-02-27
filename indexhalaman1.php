<?php 
// Cek jika ada parameter success di URL
$success = isset($_GET['success']) && $_GET['success'] == '1'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama - SARPAS SMK MUTU</title>
    <style>
        /* Menggunakan Calibri Light sebagai font utama */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Calibri Light", "Calibri", sans-serif;
            background-color: #f3f4f6;
            color: #333;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 500px;
            background-color: #bfe3ff; /* Biru muda sesuai tema */
            border: 1.5px solid #000; /* Garis lebih tipis (1.5px) */
            border-radius: 30px;
            padding: 50px 40px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h2 {
            font-family: "Calibri Light", sans-serif;
            font-weight: 300; /* Membuat font terlihat lebih tipis/ringan */
            font-size: 28px;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .success-msg {
            background-color: rgba(230, 255, 237, 0.8);
            color: #155724;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #c3e6cb;
        }

        .btn {
            display: inline-block;
            padding: 12px 40px;
            background-color: #b7f7c2; /* Hijau muda */
            border: 1.5px solid #000; /* Garis tombol disamakan tipisnya */
            border-radius: 12px;
            text-decoration: none;
            color: #000;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #a2e8ae;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card">
            <br><h1>Selamat Datang Di <br>  <b>SARPAS SMK MUTU</b></h1><br>

            <?php if($success): ?>
                <div class="success-msg">
                    Pengaduan berhasil dikirim.
                </div>
            <?php endif; ?>

            <a href="login.php" class="btn">Login</a>
        </div>
    </div>

</body>
</html>