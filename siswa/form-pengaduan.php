<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pengaduan</title>
    <style>
        /* Latar belakang halaman biru sangat muda seperti di screenshot browser */
        body {
            background-color: #e3f2fd; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        /* Kotak container dibuat lebih ramping (max-width: 400px) */
        .container {
            background-color: #ffffff; /* Kotak utama putih agar bersih */
            padding: 30px;
            border: 1px solid #333; 
            border-radius: 20px;
            width: 100%;
            max-width: 400px; /* Ukuran kotak diperkecil */
            box-shadow: 1px 1px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #333;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: 500;
            font-size: 16px;
            margin-bottom: 5px;
            color: #333;
        }

        /* Input dengan style yang lebih soft tapi tetap tegas */
        input[type="text"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            background-color: #f9f9f9;
        }

        textarea {
            height: 80px;
            resize: none;
        }

        /* Tombol Kirim warna hijau pastel sesuai sketsa */
        .btn-submit {
            background-color: #A5D6A7; 
            color: #333;
            border: 1px solid #333;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            display: block;
        }

        .btn-submit:hover {
            background-color: #81C784;
         
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Aspirasi</h2> <form action="proses-aspirasi.php" method="POST">
        <div class="form-group">
            <label>Username :</label>
            <input type="text" name="nis" required>
        </div>

        <div class="form-group">
            <label>Kategori :</label>
            <select name="id_kategori" required>
                <option value="" disabled selected>Pilih Kategori</option>
                <option value="1">Sarana Kelas</option>
                <option value="2">Sarana Eskul</option>
                <option value="3">Sarana Kejuruan</option>
                <option value="4">Sarana Lingkungan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal :</label>
            <input type="date" name="tanggal" required>
        </div>

        <div class="form-group">
            <label>Lokasi :</label>
            <input type="text" name="lokasi" required>
        </div>

        <div class="form-group">
            <label>Keterangan :</label>
            <textarea name="keterangan" required></textarea>
        </div>

        <button type="submit" name="kirim" class="btn-submit">Kirim Aspirasi</button>
    </form>
</div>

</body>
</html>