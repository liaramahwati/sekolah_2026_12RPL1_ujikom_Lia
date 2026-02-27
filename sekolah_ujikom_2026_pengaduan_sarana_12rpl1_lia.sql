-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 26, 2026 at 06:41 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sekolah_ujikom_2026_pengaduan_sarana_12rpl1_rahmi`
--

-- --------------------------------------------------------

--
-- Hapus tabel jika ada agar saat import tidak error duplikat
--

DROP TABLE IF EXISTS `input-aspirasi`;
DROP TABLE IF EXISTS `user`;
DROP TABLE IF EXISTS `kategori`;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `ket_kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `ket_kategori`) VALUES
(1, 'Sarana Kelas'),
(2, 'Sarana Eskul'),
(3, 'Sarana Kejuruan'),
(4, 'Lingkungan');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` enum('admin','siswa') NOT NULL,
  `nis` varchar(20) NOT NULL,
  `kelas` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--
-- Admin memiliki ID 0 dan NIS 000 secara manual.
-- Karena ada NO_AUTO_VALUE_ON_ZERO, ini diperbolehkan.
INSERT INTO `user` (`id`, `nama`, `username`, `password`, `role`, `nis`, `kelas`) VALUES
(0, 'administrator', 'admin', 'password', 'admin', '000', '-');

-- --------------------------------------------------------

--
-- Table structure for table `input-aspirasi`
--

CREATE TABLE `input-aspirasi` (
  `id_pelaporan` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `status` enum('menunggu','proses','selesai') NOT NULL DEFAULT 'menunggu',
  `feedback` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `input-aspirasi`
--
ALTER TABLE `input-aspirasi`
  ADD PRIMARY KEY (`id_pelaporan`),
  ADD KEY `fk_kategori` (`id_kategori`),
  ADD KEY `fk_user` (`nis`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis_unique` (`nis`),
  ADD UNIQUE KEY `username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `input-aspirasi`
--
-- Perbaikan: Pisahkan perintah MODIFY dan AUTO_INCREMENT
ALTER TABLE `input-aspirasi`
  MODIFY `id_pelaporan` int(11) NOT NULL AUTO_INCREMENT;

-- Set agar mulai dari 1 setiap kali tabel dibuat ulang
ALTER TABLE `input-aspirasi` AUTO_INCREMENT = 1;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
-- User ID Admin adalah 0, maka Auto Increment siswa akan mulai dari 1

--
-- Constraints untuk relasi tabel
--

--
-- Relasi antara input-aspirasi dan kategori
--
ALTER TABLE `input-aspirasi`
  ADD CONSTRAINT `fk_kategori_relasi`
  FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
  ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Relasi antara input-aspirasi dan user
--
ALTER TABLE `input-aspirasi`
  ADD CONSTRAINT `fk_user_relasi`
  FOREIGN KEY (`nis`) REFERENCES `user` (`nis`)
  ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;