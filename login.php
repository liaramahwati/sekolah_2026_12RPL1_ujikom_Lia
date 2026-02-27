<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* CSS untuk latar belakang biru muda di seluruh layar */
        body {
            background-color: #e3f2fd; /* Warna biru muda sesuai gambar pertama */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        /* Styling kotak login agar mirip dengan gambar kedua */
        .login-container {
            background-color: white;
            padding: 30px;
            border-radius: 20px; /* Membuat sudut membulat */
            border: 1px solid #333; /* Garis tepi gelap seperti sketsa */
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .btn-primary {
            background-color: #a5d6a7; /* Warna hijau pastel seperti di gambar */
            border: 1px solid #333;
            color: #333;
            font-weight: bold;
            width: 100px;
        }

        .btn-primary:hover {
            background-color: #81c784;
            color: black;
            border-color: black;
        }

        label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="login-container">
    <form action="proses-login.php" method="POST">
        <h2>LOGIN</h2>

        <?php if(isset($_GET['pesan']) && $_GET['pesan']): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['pesan']) ?></div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Username :</label>
            <input type="text" class="form-control" name="username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password :</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary mt-3">Login</button>
    </form>
</div>

</body>
</html>