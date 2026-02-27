<?php
// Mulai session
session_start();

// Panggil koneksi database
include 'config/koneksi.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil data user
    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM user WHERE username='$username' AND password='$password'"
    );

    $cek = mysqli_num_rows($query);

    if ($cek > 0) {

        $data = mysqli_fetch_assoc($query);

        // Simpan ke session
        $_SESSION['id_user'] = $data['id'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['role']    = $data['role'];
        $_SESSION['nis']     = $data['nis'];

        // Redirect sesuai role
        if ($data['role'] == 'admin') {
            header("Location: admin/index.php");
        } else if ($data['role'] == 'siswa') {
            header("Location: siswa/index.php"); // Path diperbaiki
        }

        exit;

    } else {
        // Jika password / username salah
        header("Location: login.php?pesan=Username atau password salah!");
        exit;
    }
}
?>