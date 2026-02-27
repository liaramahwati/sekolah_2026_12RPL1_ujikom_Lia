<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
    <style>
        body {
            background-color: #e3f2fd; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
            padding: 20px;
        }

        /* Ukuran kotak diperkecil */
        .form-container {
            background-color: #ffffff; 
            padding: 25px 30px; /* Padding dikurangi agar lebih compact */
            border-radius: 20px;
            border: 1px solid #333;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 330px; /* Diperkecil dari 400px ke 330px */
        }

        .form-container h2 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 900;
            font-size: 20px; /* Ukuran font judul dikecilkan sedikit */
            color: #333;
            text-transform: uppercase;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 4px;
            color: #333;
            font-size: 13px; /* Font label lebih kecil */
        }

        input[type="text"], 
        input[type="password"], 
        select {
            width: 100%;
            padding: 10px; /* Padding input lebih tipis */
            margin-bottom: 15px;
            border: 1.5px solid #333;
            border-radius: 8px;
            box-sizing: border-box; 
            background-color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        button {
            background-color: #B2F2BB; 
            color: #333;
            border: 1px solid #333;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 15px;
            margin-top: 5px;
            transition: 0.2s;
        }

        button:hover {
            background-color: #94d899;
        }

        .back-link {
            margin-top: 20px;
            display: inline-block;
            color: #1E6091;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Tambah Siswa</h2>

    <form action="proses-tambah-siswa.php" method="POST">
        
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>NIS</label>
        <input type="text" name="nis" required>

        <label>Kelas</label>
        <select name="kelas" required>
            <option value="" disabled selected>-- Pilih Kelas --</option>
            <option value="12 RPL 1">12 RPL 1</option>
            <option value="12 RPL 2">12 RPL 2</option>
            <option value="12 MPLB 1">12 MPLB 1</option>
            <option value="12 MPLB 2">12 MPLB 2</option>
            <option value="12 MPLB 3">12 MPLB 3</option>
            <option value="12 TKJ 1">12 TKJ 1</option>
            <option value="12 TKJ 2">12 TKJ 2</option>
            <option value="12 TKJ 3">12 TKJ 3</option>
            <option value="12 TKJ Samsung">12 TKJ Samsung</option>
        </select>

        <button type="submit" name="simpan">Simpan Data</button>
    </form>
</div>

<a href="data-siswa.php" class="back-link">Kembali ke + siswa</a>

</body>
</html>