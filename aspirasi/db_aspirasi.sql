-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2026 at 05:05 AM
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
-- Database: `db_aspirasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(15) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Table structure for table `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id_aspirasi` int(15) NOT NULL,
  `status` enum('Menunggu','Proses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `id_pelaporan` int(5) NOT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aspirasi`
--

INSERT INTO `aspirasi` (`id_aspirasi`, `status`, `id_pelaporan`, `feedback`) VALUES
(1, 'Menunggu', 1, NULL),
(2, 'Proses', 2, 'Petugas kebersihan sudah dijadwalkan'),
(3, 'Selesai', 3, 'Satpam sudah diberi pengarahan'),
(4, 'Proses', 4, 'Koordinasi dengan pihak kantin sedang berlangsung'),
(5, 'Menunggu', 5, NULL),
(6, 'Selesai', 6, 'Area parkir sudah diperluas'),
(7, 'Proses', 7, 'Perbaikan saluran air sedang dikerjakan'),
(8, 'Menunggu', 8, NULL),
(9, 'Selesai', 9, 'Akan dibuat agenda kegiatan rutin'),
(10, 'Proses', 10, 'Program penghijauan akan segera dilaksanakan'),
(21, 'Menunggu', 61, '-'),
(22, 'Menunggu', 62, '-'),
(23, 'Menunggu', 63, '-'),
(24, 'Menunggu', 65, '-aku'),
(25, 'Proses', 66, '-'),
(27, 'Selesai', 68, '-sudah selesai'),
(28, 'Menunggu', 69, '-');

-- --------------------------------------------------------

--
-- Table structure for table `input_aspirasi`
--

CREATE TABLE `input_aspirasi` (
  `id_pelaporan` int(5) NOT NULL,
  `nis` int(10) NOT NULL,
  `id_kategori` int(5) NOT NULL,
  `lokasi` varchar(50) NOT NULL,
  `ket` varchar(50) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `input_aspirasi`
--

INSERT INTO `input_aspirasi` (`id_pelaporan`, `nis`, `id_kategori`, `lokasi`, `ket`, `tanggal`) VALUES
(1, 1001001, 1, 'Ruang Kelas X-RPL', 'AC tidak berfungsi', '2026-03-05'),
(2, 1001002, 2, 'Halaman Sekolah', 'Banyak sampah berserakan', '2026-03-05'),
(3, 1001003, 3, 'Gerbang Sekolah', 'Satpam kurang siaga', '2026-03-05'),
(4, 1001004, 4, 'Kantin', 'Harga makanan terlalu mahal', '2026-03-05'),
(5, 1001005, 5, 'Perpustakaan', 'Buku kurang lengkap', '2026-03-05'),
(6, 1001006, 6, 'Area Parkir', 'Parkiran sempit', '2026-03-05'),
(7, 1001007, 7, 'Toilet Lantai 1', 'Air tidak mengalir', '2026-03-05'),
(8, 1001008, 8, 'Lab Komputer', 'Komputer sering error', '2026-03-05'),
(9, 1001009, 9, 'Lapangan', 'Jarang ada kegiatan', '2026-03-05'),
(10, 1001010, 10, 'Sekolah', 'Perlu lebih banyak tanaman', '2026-03-05'),
(61, 1001010, 6, '', 'parkiran nya jelek buatlah yng bagus sikit', '2026-03-05'),
(62, 1001010, 3, 'kamar', 'sekolah', '2026-03-05'),
(63, 1001010, 4, '', 'wc kotor', '2026-03-05'),
(65, 1001010, 5, '', 'sssss', '2026-03-05'),
(66, 1001001, 3, '', 'akuu', '2026-03-05'),
(67, 1001006, 2, '', 'akuu', '2026-03-05'),
(68, 1001003, 3, '', 'aku', '2026-03-05'),
(69, 1001004, 8, 'deket meja guru', 'bau tidak wajar', '2026-03-26');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(5) NOT NULL,
  `ket_kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `ket_kategori`) VALUES
(1, 'Fasilitas'),
(2, 'Kebersihan'),
(3, 'Keamanan'),
(4, 'Kantin'),
(5, 'Perpustakaan'),
(6, 'Parkiran'),
(7, 'Toilet'),
(8, 'Laboratorium'),
(9, 'Kegiatan Sekolah'),
(10, 'Lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `nis` int(10) NOT NULL,
  `kelas` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `kelas`) VALUES
(1001001, 'X-RPL'),
(1001002, 'X-TKJ'),
(1001003, 'XI-RPL'),
(1001004, 'XI-TKJ'),
(1001005, 'XII-RPL'),
(1001006, 'XII-TKJ'),
(1001007, 'X-RPL'),
(1001008, 'XI-RPL'),
(1001009, 'XII-TKJ'),
(1001010, 'X-TKJ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id_aspirasi`),
  ADD KEY `id_pelaporan` (`id_pelaporan`);

--
-- Indexes for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  ADD PRIMARY KEY (`id_pelaporan`),
  ADD KEY `nis` (`nis`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id_aspirasi` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  MODIFY `id_pelaporan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD CONSTRAINT `aspirasi_ibfk_1` FOREIGN KEY (`id_pelaporan`) REFERENCES `input_aspirasi` (`id_pelaporan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  ADD CONSTRAINT `input_aspirasi_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `input_aspirasi_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
