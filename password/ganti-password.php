<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password</title>
    <style>
        body {
            background-color: #e3f2fd; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center; 
            min-height: 100vh;
        }

        .form-container {
            background-color: #ffffff; 
            padding: 40px;
            border-radius: 25px;
            border: 1px solid #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 380px;
        }

        .form-container h2 {
            color: #333;
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 900;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1.5px solid #333;
            border-radius: 10px;
            box-sizing: border-box; 
            background-color: #ffffff; /* Kotak isi tetap putih bersih */
            outline: none;
        }

        button {
            background-color: #B2F2BB; 
            color: #333;
            border: 1px solid #333;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.2s;
        }

        button:hover {
            background-color: #94d899;
            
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

    <div class="form-container">
<h2>Ganti Password</h2>
<form action="proses-ganti-password.php" method="POST">
    
    <label>Password Lama</label><br>
    <input type="password" name="password_lama" required>

    <label>Password Baru</label><br>
    <input type="password" name="password_baru" required>

    <label>Konfirmasi Password Baru</label><br>
    <input type="password" name="konfirmasi_password" required>

    <button type="submit" name="ganti">Simpan Password Baru</button>
</form>
    </div>

    <a href="../siswa/index.php" class="back-link">Kembali ke halaman Siswa</a>
    