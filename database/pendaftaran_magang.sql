-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 22, 2026 at 09:31 AM
-- Server version: 8.0.30
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pendaftaran_magang`
--

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `nim` varchar(9) NOT NULL,
  `nama_lengkap` varchar(60) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(30) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `prodi` varchar(30) NOT NULL,
  `semester` int NOT NULL,
  `no_hp` varchar(16) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `user_id`, `nim`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `prodi`, `semester`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
(21, 3, '243307065', 'Fahma Putri', 'Laki-laki', 'Madiun', '2026-06-03', 'Teknologi Informasi', 5, '085738654', 'Kedungrejo, Pilangkenceng', '2026-06-07 16:06:02', '2026-06-07 16:06:02'),
(40, 20, '243307060', 'Amanda Fahma Putri', 'Laki-laki', 'Depok', '2026-07-22', 'Teknologi Informasi', 5, '085730435430', 'Kedungrejo, Pilangkenceng, Madiun', '2026-07-21 03:41:49', '2026-07-21 03:41:49');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int NOT NULL,
  `pendaftar_id` int NOT NULL,
  `posisi_id` int NOT NULL,
  `tanggal_daftar` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Diproses','Diterima','Ditolak') DEFAULT 'Diproses',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `tanggal_mulai_magang` date NOT NULL,
  `tanggal_selesai_magang` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `pendaftar_id`, `posisi_id`, `tanggal_daftar`, `status`, `created_at`, `updated_at`, `tanggal_mulai_magang`, `tanggal_selesai_magang`) VALUES
(16, 21, 3, '2026-06-07 23:06:02', 'Diterima', '2026-06-07 09:06:02', '2026-06-16 20:00:09', '2026-06-10', '2026-07-31'),
(35, 40, 3, '2026-07-21 10:41:49', 'Diproses', '2026-07-20 20:41:49', '2026-07-20 20:41:49', '2026-07-22', '2026-07-31');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int NOT NULL,
  `captcha_site_key` varchar(255) DEFAULT NULL,
  `captcha_secret_key` varchar(255) DEFAULT NULL,
  `wablas_token` text,
  `wablas_secret` text,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `captcha_status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `wablas_status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `captcha_site_key`, `captcha_secret_key`, `wablas_token`, `wablas_secret`, `created_at`, `updated_at`, `captcha_status`, `wablas_status`) VALUES
(1, '0x4AAAAAADnfdF96TIbbiybG', 'QH262kj9SB5onGgqQPsst3hFSkRKVGs4eDFXTDFlb2VZaGJLN2NpaCtQWjNzRTJVbnJCalRqZllha0tESWJHamZxSEkzK3RYV2cxV1pKZTY=', 'vJ4iCA14mUUma3ci1fUY+mRNTlZobmg5OU5NQi9MbEdET1dFSGFlUEliK3JUanVOUEZ3dU9IVzNXTWVjck5Obm1JMVJoMXd1SnRBZXlTaXpYbkVNbnpLWlY4eVhTck1nSXptaitRPT0=', 'Zw4IAEjvlx92aln+o5Mvynp2ZWNSKzRsUm9heWtXdzhaaFN3TVE9PQ==', NULL, NULL, 'Aktif', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `posisi_magang`
--

CREATE TABLE `posisi_magang` (
  `id` int NOT NULL,
  `nama_posisi` varchar(50) NOT NULL,
  `status` enum('Aktif','Tutup') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `posisi_magang`
--

INSERT INTO `posisi_magang` (`id`, `nama_posisi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Web Developer', 'Aktif', '2026-06-05 04:08:21', '2026-06-24 20:23:53'),
(2, 'UI/UX Designer', 'Aktif', '2026-06-05 04:08:54', '2026-06-06 04:08:54'),
(3, 'Network Engineer', 'Aktif', '2026-06-05 04:09:27', '2026-06-06 04:09:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pendaftar') NOT NULL DEFAULT 'pendaftar',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'amandafahma6@gmail.com', '$2y$10$fzWDQ0DpPHCMKmqKIRAUUOa.4NIljR1OdlMwAVv3WD0gIqJ3Y1Yia', 'admin', '2026-06-03 13:12:51', '2026-06-04 13:12:51'),
(3, 'Fahma', 'mandaputrilagi@gmail.com', '$2y$12$2iOKTq674iILAcj02Dn2.eP0stG4ONM.FJtEW0w1Do2GoQuawvdq6', 'pendaftar', '2026-06-07 16:04:17', '2026-06-07 16:04:17'),
(20, 'Amanda Fahma Putri', 'amandaputriapap395@gmail.com', '$2y$12$ID1g17iH04vyZ/f4l71/fel0l7jIdDE8NdyErj5gnqxWmdrxjgJim', 'pendaftar', '2026-07-21 03:41:49', '2026-07-21 03:41:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pendaftar_id` (`pendaftar_id`),
  ADD KEY `posisi_id` (`posisi_id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posisi_magang`
--
ALTER TABLE `posisi_magang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pendaftar`
--
ALTER TABLE `pendaftar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posisi_magang`
--
ALTER TABLE `posisi_magang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD CONSTRAINT `pendaftar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`pendaftar_id`) REFERENCES `pendaftar` (`id`),
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`posisi_id`) REFERENCES `posisi_magang` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
