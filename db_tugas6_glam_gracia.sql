-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3404
-- Generation Time: Dec 14, 2026 at 03:58 PM
-- Server version: 10.4.18-MariaDB-log
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tugas6_glam_gracia`
--

-- --------------------------------------------------------

--
-- Table structure for table `koleksi_museum`
--

CREATE TABLE `koleksi_museum` (
  `id_koleksi` int(11) NOT NULL,
  `nomor_inventaris` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_objek` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_perolehan` int(11) DEFAULT NULL,
  `kategori_koleksi` enum('Arca','Prasasti','Keramik','Tekstil','Lukisan','Dokumen') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `era_sejarah` varchar(120) DEFAULT '',
  `asal_temuan` varchar(150) DEFAULT '',
  `bahan_dimensi` varchar(180) DEFAULT '',
  `kondisi_konservasi` varchar(100) DEFAULT 'Baik',
  `vitrin_ruang_pamer` varchar(120) DEFAULT '',
  `keterangan_sejarah` text DEFAULT NULL,
  `periode` varchar(50) DEFAULT NULL,
  `bahan` varchar(100) DEFAULT NULL,
  `asal` varchar(100) DEFAULT NULL,
  `dimensi` varchar(100) DEFAULT NULL,
  `status_koleksi` varchar(50) DEFAULT 'Koleksi Tetap',
  `gambar` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_masuk` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `koleksi_museum`
--

INSERT INTO `koleksi_museum` (`id_koleksi`, `nomor_inventaris`, `nama_objek`, `tahun_perolehan`, `kategori_koleksi`, `era_sejarah`, `asal_temuan`, `bahan_dimensi`, `kondisi_konservasi`, `vitrin_ruang_pamer`, `keterangan_sejarah`, `periode`, `bahan`, `asal`, `dimensi`, `status_koleksi`, `gambar`, `deskripsi`, `tanggal_masuk`) VALUES
(6, '1234/MT/2020', 'Arca Ganesha', 2020, 'Arca', '', '', '', 'Baik', '', NULL, NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-11-30 20:06:01'),
(11, '1235/MT/2020', 'Prasasti kebun kopi', 2026, 'Prasasti', 'Abad ke-5', 'Jawa Barat', 'Batu, tinggi 90cm', 'Baik', 'Ruang Tekstil', '', NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-12-02 06:56:22'),
(13, 'INV-2026-001', 'Keramik Dinasti Ming', 2026, 'Keramik', 'Masa Tarumanegara (Aabad-15)', 'tiongkok', '28cm', 'Baik', 'Vitrin C-01, Ruang Tekstil & Wastra Nusantara', '', NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-12-02 07:01:26'),
(15, '1238/MT/2020', 'Lukisan Pemandangan', 2021, 'Lukisan', 'Pada masa abad ke-19', 'Batavia', '80 x 120 cm', 'Baik', '', '', NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-12-02 07:05:04'),
(16, '1237/MT/2020', 'Kain Batik', 2026, 'Tekstil', 'Abad ke-5', 'jawa', 'Kain, 250 x 110 cm', 'Baik', '', '', NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-12-02 07:07:13'),
(17, '1239/MT/2020', 'Dokumen Sejarah', 2026, 'Dokumen', 'Awal abad ke-20', 'Batavia', 'Kertas 21 x 30 cm', 'Baik', '', '', NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-12-02 07:09:27'),
(19, '1230/Mt/2020', 'Wayang', 2026, 'Prasasti', 'Masa Tarumanegara (Abad-18)', 'Jawa Barat', '80 x 120 cm', 'Baik', 'Vitrin C-01, Ruang Tekstil & Wastra Nusantara', '', NULL, NULL, NULL, NULL, 'Koleksi Tetap', NULL, NULL, '2026-12-02 07:25:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `koleksi_museum`
--
ALTER TABLE `koleksi_museum`
  ADD PRIMARY KEY (`id_koleksi`),
  ADD UNIQUE KEY `nomor_inventaris` (`nomor_inventaris`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `koleksi_museum`
--
ALTER TABLE `koleksi_museum`
  MODIFY `id_koleksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
