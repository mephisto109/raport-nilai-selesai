-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 05:04 AM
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
-- Database: `db_rapot_rahma`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_absensi_rahma`
--

CREATE TABLE `tbl_absensi_rahma` (
  `id_absen` varchar(10) NOT NULL,
  `nis` varchar(10) NOT NULL,
  `sakit` int(11) NOT NULL,
  `izin` int(11) NOT NULL,
  `alfa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_absensi_rahma`
--

INSERT INTO `tbl_absensi_rahma` (`id_absen`, `nis`, `sakit`, `izin`, `alfa`) VALUES
('AB001', '10243311', 0, 0, 0),
('AB002', '10243312', 2, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kelas_rahma`
--

CREATE TABLE `tbl_kelas_rahma` (
  `id_kelas` varchar(10) NOT NULL,
  `nama_kelas` varchar(10) NOT NULL,
  `nama_walikelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kelas_rahma`
--

INSERT INTO `tbl_kelas_rahma` (`id_kelas`, `nama_kelas`, `nama_walikelas`) VALUES
('K001', 'XI RPL A', 'taka radjiman'),
('K002', 'XI RPL B', 'riksa dhirendra');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mapel_rahma`
--

CREATE TABLE `tbl_mapel_rahma` (
  `id_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(50) NOT NULL,
  `kkm` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_mapel_rahma`
--

INSERT INTO `tbl_mapel_rahma` (`id_mapel`, `nama_mapel`, `kkm`) VALUES
('MP001', 'IPA', 75),
('MP002', 'IPS', 75),
('MP003', 'MTK', 70);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nilai_rahma`
--

CREATE TABLE `tbl_nilai_rahma` (
  `id_nilai` varchar(10) NOT NULL,
  `nis` varchar(10) NOT NULL,
  `id_mapel` varchar(10) NOT NULL,
  `nilai_tugas` int(11) NOT NULL,
  `nilai_uts` int(11) NOT NULL,
  `nilai_uas` int(11) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `semester` int(11) NOT NULL,
  `tahun_ajaran` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_nilai_rahma`
--

INSERT INTO `tbl_nilai_rahma` (`id_nilai`, `nis`, `id_mapel`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `deskripsi`, `semester`, `tahun_ajaran`) VALUES
('N001', '10243311', 'MP001', 88, 90, 98, 'ananda bisa menguasai mata pelajaran ini dengan baik', 2, 2025),
('N002', '10243312', 'MP001', 99, 88, 80, 'ipanya ngipa banget', 1, 2025),
('N003', '10243311', 'MP002', 99, 89, 90, 'ipsnya bagus keren pertahankan', 2, 2025),
('N004', '10243312', 'MP003', 90, 99, 89, 'bisa menghitung, pertahankan', 1, 2025),
('N006', '10243311', 'MP003', 90, 89, 80, 'mtk keren pertahankan', 1, 2025);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_siswa_rahma`
--

CREATE TABLE `tbl_siswa_rahma` (
  `nis` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `id_kelas` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_siswa_rahma`
--

INSERT INTO `tbl_siswa_rahma` (`nis`, `nama`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `id_kelas`) VALUES
('10243311', 'rahma khoyrul hawa', 'cimahi', '2008-07-17', 'cigugur tengah', 'K002'),
('10243312', 'ikan', 'laut barat', '2007-06-22', 'citeureup', 'K001');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users_rahma`
--

CREATE TABLE `tbl_users_rahma` (
  `id_user` varchar(10) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','guru','walikelas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users_rahma`
--

INSERT INTO `tbl_users_rahma` (`id_user`, `username`, `password`, `role`) VALUES
('USR001', 'taka radjiman', '123', 'walikelas'),
('USR002', 'riksa dhirendra', '123', 'guru');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_absensi_rahma`
--
ALTER TABLE `tbl_absensi_rahma`
  ADD PRIMARY KEY (`id_absen`),
  ADD KEY `nis` (`nis`);

--
-- Indexes for table `tbl_kelas_rahma`
--
ALTER TABLE `tbl_kelas_rahma`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `tbl_mapel_rahma`
--
ALTER TABLE `tbl_mapel_rahma`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `tbl_nilai_rahma`
--
ALTER TABLE `tbl_nilai_rahma`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `nis` (`nis`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indexes for table `tbl_siswa_rahma`
--
ALTER TABLE `tbl_siswa_rahma`
  ADD PRIMARY KEY (`nis`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `tbl_users_rahma`
--
ALTER TABLE `tbl_users_rahma`
  ADD PRIMARY KEY (`id_user`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_absensi_rahma`
--
ALTER TABLE `tbl_absensi_rahma`
  ADD CONSTRAINT `tbl_absensi_rahma_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `tbl_siswa_rahma` (`nis`);

--
-- Constraints for table `tbl_nilai_rahma`
--
ALTER TABLE `tbl_nilai_rahma`
  ADD CONSTRAINT `id_mapelFK` FOREIGN KEY (`id_mapel`) REFERENCES `tbl_mapel_rahma` (`id_mapel`),
  ADD CONSTRAINT `nisFK` FOREIGN KEY (`nis`) REFERENCES `tbl_siswa_rahma` (`nis`);

--
-- Constraints for table `tbl_siswa_rahma`
--
ALTER TABLE `tbl_siswa_rahma`
  ADD CONSTRAINT `id_kelasFK` FOREIGN KEY (`id_kelas`) REFERENCES `tbl_kelas_rahma` (`id_kelas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
