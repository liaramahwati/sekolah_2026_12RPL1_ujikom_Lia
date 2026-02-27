<?php
session_start();
include '../config/koneksi.php';
include '../auth.php';

if (isset($_POST['ganti'])) {

    if (!isset($_SESSION['id_user'])) {
        echo "<script>alert('Session login tidak ditemukan!'); 
        window.location='../login.php';</script>";
        exit;
    }

    $id_user    = $_SESSION['id_user'];
    $pass_lama  = $_POST['password_lama'];
    $pass_baru  = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    $query = mysqli_query($koneksi, "SELECT password FROM user WHERE id='$id_user'");
    $data  = mysqli_fetch_assoc($query);

    if ($data && $pass_lama == $data['password']) {

        if ($pass_baru === $konfirmasi) {

            $hash_baru = $pass_baru;

            $update = mysqli_query($koneksi, 
                "UPDATE user SET password='$hash_baru' WHERE id='$id_user'"
            );

            if ($update) {
                echo "<script>alert('Password berhasil diganti!');</script>";
                header("Location: ../siswa/index.php");
                exit;
            } else {
                echo "<script>alert('Gagal update password!'); window.history.back();</script>";
            }

        } else {
            echo "<script>alert('Konfirmasi password baru tidak cocok!'); window.history.back();</script>";
        }

    } else {
        echo "<script>alert('Password lama Anda salah!'); window.history.back();</script>";
    }

} // <- ini penutup if(isset($_POST['ganti']))
?>