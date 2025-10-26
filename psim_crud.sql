-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2025 at 05:25 PM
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
-- Database: `psim_crud`
--

-- --------------------------------------------------------

--
-- Table structure for table `dukungan`
--

CREATE TABLE `dukungan` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `alasan` text NOT NULL,
  `tahun` varchar(50) DEFAULT NULL,
  `pemain_favorit` varchar(150) DEFAULT NULL,
  `jenis_dukung` varchar(255) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dukungan`
--

INSERT INTO `dukungan` (`id`, `nama`, `alasan`, `tahun`, `pemain_favorit`, `jenis_dukung`, `pesan`, `created_at`) VALUES
(1, 'Nova', 'Selalu bangga dengan sejarah klub', 'Sebelum 2015', 'Ahmad Subagja', 'Datang ke Stadion, Dukung di Media Sosial', 'Tetap semangat!', '2025-10-26 23:19:14'),
(2, 'Rika', 'Suasana stadion sangat mendukung', '2020-2022', 'Bayu Pratama', 'Datang ke Stadion', 'Jangan putus dukungan!', '2025-10-26 23:19:14');

-- --------------------------------------------------------

--
-- Table structure for table `pemain`
--

CREATE TABLE `pemain` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `posisi` varchar(50) DEFAULT '',
  `nomor` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemain`
--

INSERT INTO `pemain` (`id`, `nama`, `posisi`, `nomor`) VALUES
(1, 'Ahmad Subagja', 'Striker', 9),
(2, 'Bayu Pratama', 'Gelandang', 8),
(3, 'Rian Bayu', 'Bek', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dukungan`
--
ALTER TABLE `dukungan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pemain`
--
ALTER TABLE `pemain`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dukungan`
--
ALTER TABLE `dukungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pemain`
--
ALTER TABLE `pemain`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
