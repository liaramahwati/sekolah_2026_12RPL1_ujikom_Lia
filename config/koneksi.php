<?php

// 1. Definisikan identitas database
 $host = "localhost";
 $user = "root";
 $pass = "";
 $db = "sekolah_ujikom_2026_pengaduan_sarana_12rpl1_lia";

// 2. Eksekusi perintah koneksi
 $koneksi = mysqli_connect($host, $user, $pass, $db);

// 3. Cek apakah koneksi berhasil (Debugging)
if (!$koneksi) {

// Jika gagal, tampilkan pesan error dan hentikan program 
die("Koneksi ke database gagal: ". mysqli_connect_error());
}

// Jika berhasil, variabel $koneksi siap digunakan di halaman lain ?>