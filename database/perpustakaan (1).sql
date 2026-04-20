-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 10, 2026 at 12:59 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id` int NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `alamat` text,
  `telepon` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id`, `nis`, `nama`, `kelas`, `alamat`, `telepon`, `created_at`, `updated_at`) VALUES
(8, '232323', 'Elann', 'XII TIK', 'Cikaret', '32355344', '2026-02-02 15:03:21', '2026-02-02 15:03:21'),
(9, '260430', 'Fazlan', 'XII PPLG', 'Cibinong', '0888999777', '2026-03-31 13:49:06', '2026-03-31 13:49:06'),
(11, '12345', 'siswa', '10 tkj', '', '', '2026-04-01 14:39:41', '2026-04-01 14:39:41'),
(12, '54321', 'hiban', '12 tkj', 'cilodong', '088112233', '2026-04-08 14:01:52', '2026-04-08 14:01:52'),
(14, '23240112', 'ahmad rifai', '10 PPLG', 'Cilodong, Depok', '089877660102', '2026-04-08 14:14:32', '2026-04-08 14:14:32');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int NOT NULL,
  `kode_buku` varchar(20) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '1',
  `deskripsi` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `kode_buku`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `kategori`, `stok`, `deskripsi`, `created_at`, `updated_at`) VALUES
(7, '#1234', 'Si Kancil Miliknya', 'Budi Di awan', 'Budiawan', 2020, 'Novel', 4, 'Kancil yang merasa sedih karna makanan miliknya di ambil oleh raja hutan, Ia berjuang mencari makanan dengan penuh usaha dengan hasil yg nihil', '2026-04-08 10:24:20', '2026-04-09 15:11:46');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int NOT NULL,
  `id_anggota` int NOT NULL,
  `id_buku` int NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam',
  `denda` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `id_anggota`, `id_buku`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_dikembalikan`, `status`, `denda`, `created_at`, `updated_at`) VALUES
(19, 11, 7, '2026-04-08', '2026-04-16', '2026-04-08', 'dikembalikan', 0, '2026-04-08 10:31:39', '2026-04-08 12:06:32'),
(20, 11, 7, '2026-03-29', '2026-01-08', '2026-04-08', 'dikembalikan', 46142000, '2026-04-08 12:07:22', '2026-04-08 13:06:21'),
(21, 11, 7, '2026-04-08', '2026-04-07', NULL, 'dipinjam', 0, '2026-04-08 13:14:22', '2026-04-08 13:14:51'),
(22, 12, 7, '2026-04-08', '2026-04-07', '2026-04-09', 'dikembalikan', 2000, '2026-04-08 14:02:24', '2026-04-09 14:56:18'),
(23, 11, 7, '2026-04-09', '2026-04-16', NULL, 'dipinjam', 0, '2026-04-09 15:11:46', '2026-04-09 15:11:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') NOT NULL DEFAULT 'siswa',
  `id_anggota` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `id_anggota`, `created_at`, `updated_at`) VALUES
(7, 'admin', '$2y$10$eAnYIo1LSYKU9G890MXQaO2I0gKQ1aHatIr7vHrMVeeNa.wBie6aO', 'admin', NULL, '2026-01-29 10:52:39', '2026-01-29 10:56:00'),
(11, '232323', '123', 'siswa', 8, '2026-02-02 15:03:22', '2026-04-01 14:37:37'),
(14, '12345', '$2y$10$lSuCQsqcaT0uokUA9NsSz.no8o2RgPV4dU2pxD1AK7wn1JJA9RCsO', 'siswa', 11, '2026-04-01 14:39:41', '2026-04-01 14:39:41'),
(15, '54321', '$2y$10$U5WknPwi3GdSr5rl1kwuSujTMnGX1HserFK7o44ZDdGllloS0DNB.', 'siswa', 12, '2026-04-08 14:01:52', '2026-04-08 14:01:52'),
(17, '23240112', '$2y$10$4VvGfW/APnGO0iSkzNim..qF5vGZ9V1MDTtwquKF6R3s5t3ZJ2pH.', 'siswa', 14, '2026-04-08 14:14:32', '2026-04-08 14:14:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_buku` (`kode_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_anggota` (`id_anggota`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
