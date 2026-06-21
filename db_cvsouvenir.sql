-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2026 at 03:48 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_cvsouvenir`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id_keluar` int(11) NOT NULL,
  `tgl_keluar` datetime DEFAULT current_timestamp(),
  `jumlah_keluar` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `id_barang` varchar(20) NOT NULL,
  `id_warna` varchar(20) DEFAULT NULL,
  `id_supplier` varchar(20) DEFAULT NULL,
  `id_user` char(4) DEFAULT NULL,
  `id_jenis_bahan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_keluar`
--

INSERT INTO `barang_keluar` (`id_keluar`, `tgl_keluar`, `jumlah_keluar`, `satuan`, `id_barang`, `id_warna`, `id_supplier`, `id_user`, `id_jenis_bahan`) VALUES
(1, '2026-06-20 00:00:00', 12, '', 'BRG-006', 'WRN-013', NULL, 'A02', 'JNSP-001');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id_masuk` int(11) NOT NULL,
  `tgl_masuk` datetime DEFAULT current_timestamp(),
  `jumlah_masuk` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `id_barang` varchar(20) NOT NULL,
  `id_warna` varchar(20) DEFAULT NULL,
  `id_supplier` varchar(20) DEFAULT NULL,
  `id_user` char(4) DEFAULT NULL,
  `id_jenis_bahan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_masuk`
--

INSERT INTO `barang_masuk` (`id_masuk`, `tgl_masuk`, `jumlah_masuk`, `satuan`, `id_barang`, `id_warna`, `id_supplier`, `id_user`, `id_jenis_bahan`) VALUES
(2, '2026-06-20 00:00:00', 50, '', 'BRG-001', 'WRN-019', '101', 'A02', 'JNSZ-001');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_bahan`
--

CREATE TABLE `jenis_bahan` (
  `id_jenis_bahan` varchar(20) NOT NULL,
  `nama_bahan` char(100) DEFAULT NULL,
  `warna_bahan` char(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_bahan`
--

INSERT INTO `jenis_bahan` (`id_jenis_bahan`, `nama_bahan`, `warna_bahan`) VALUES
('JB001', 'Mika', 'Bening'),
('JB002', 'Plastik', 'Putih'),
('JB003', 'Plastik', 'Transparan'),
('JB004', 'Benang', 'Merah'),
('JNSB-001', 'BENANG', 'Putih'),
('JNSB-002', 'BENANG', 'Hitam'),
('JNSB-003', 'BENANG', 'Merah'),
('JNSB-004', 'BENANG', 'Biru'),
('JNSB-005', 'BENANG', 'Hijau'),
('JNSB-006', 'BENANG', 'Kuning'),
('JNSB-007', 'BENANG', 'Pink'),
('JNSB-008', 'BENANG', 'Ungu'),
('JNSB-009', 'BENANG', 'Coklat'),
('JNSB-010', 'BENANG', 'Abu Abu'),
('JNSB-011', 'BENANG', 'Cream'),
('JNSB-012', 'BENANG', 'Navy'),
('JNSBW-001', 'BUBBLE WRAP', 'Roll'),
('JNSCG-001', 'CROCO GLOSSY', 'Hitam'),
('JNSCG-002', 'CROCO GLOSSY', 'Coklat Tua'),
('JNSCG-003', 'CROCO GLOSSY', 'Coklat'),
('JNSCG-004', 'CROCO GLOSSY', 'Salem'),
('JNSCG-005', 'CROCO GLOSSY', 'Salem Lama'),
('JNSCG-006', 'CROCO GLOSSY', 'Maroon'),
('JNSCG-007', 'CROCO GLOSSY', 'Tan'),
('JNSCG-008', 'CROCO GLOSSY', 'Hijau'),
('JNSCG-009', 'CROCO GLOSSY', 'Merah Cabe'),
('JNSCG-010', 'CROCO GLOSSY', 'Abu Abu'),
('JNSCG-011', 'CROCO GLOSSY', 'Putih'),
('JNSCG-012', 'CROCO GLOSSY', 'Ungu'),
('JNSDT-001', 'DOUBLE TAPE', 'Putih'),
('JNSK-001', 'KARDUS', 'Besar'),
('JNSK-002', 'KARDUS', 'Sedang'),
('JNSK-003', 'KARDUS', 'Kecil'),
('JNSLK-001', 'LAKBAN', 'Transparan'),
('JNSM-001', 'MIKA', 'Bening'),
('JNSP-001', 'PLASTIK', 'Putih'),
('JNSP-002', 'PLASTIK', 'Transparan'),
('JNSPH-001', 'PRADA HUJAN', 'Hitam'),
('JNSPH-002', 'PRADA HUJAN', 'Merah'),
('JNSPH-003', 'PRADA HUJAN', 'Navy'),
('JNSPH-004', 'PRADA HUJAN', 'Coklat'),
('JNSPH-005', 'PRADA HUJAN', 'Putih'),
('JNSPT-001', 'PITA', 'Merah'),
('JNSPT-002', 'PITA', 'Putih'),
('JNSPT-003', 'PITA', 'Gold'),
('JNSPT-004', 'PITA', 'Silver'),
('JNSPT-005', 'PITA', 'Pink'),
('JNST-001', 'TEIGA', 'Cream / Putih'),
('JNST-002', 'TEIGA', 'Coklat Muda'),
('JNST-003', 'TEIGA', 'Coklat'),
('JNST-004', 'TEIGA', 'Pink'),
('JNST-005', 'TEIGA', 'Mocca'),
('JNST-006', 'TEIGA', 'Maroon'),
('JNST-007', 'TEIGA', 'Tan'),
('JNST-008', 'TEIGA', 'Gold Muda'),
('JNST-009', 'TEIGA', 'Hijau'),
('JNST-010', 'TEIGA', 'Merah'),
('JNST-011', 'TEIGA', 'Cream Tua'),
('JNST-012', 'TEIGA', 'Abu Muda'),
('JNST-013', 'TEIGA', 'Putih'),
('JNST-014', 'TEIGA', 'Ungu'),
('JNST-015', 'TEIGA', 'Navy'),
('JNST-016', 'TEIGA', 'Bronze'),
('JNST-017', 'TEIGA', 'Coklat Tua'),
('JNST-018', 'TEIGA', 'Grey'),
('JNST-019', 'TEIGA', 'Hitam'),
('JNST-020', 'TEIGA', 'Olive'),
('JNST-021', 'TEIGA', 'Tosca'),
('JNST-022', 'TEIGA', 'Biru'),
('JNST-023', 'TEIGA', 'Dark Brown'),
('JNSZ-001', 'ZIPPER NO 3', 'Hitam'),
('JNSZ-002', 'ZIPPER NO 3', 'Putih'),
('JNSZ-003', 'ZIPPER NO 3', 'Merah'),
('JNSZ-004', 'ZIPPER NO 3', 'Navy'),
('JNSZ-005', 'ZIPPER NO 3', 'Coklat');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `id_kategori` varchar(30) NOT NULL,
  `nama_kategori` char(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_barang`
--

INSERT INTO `kategori_barang` (`id_kategori`, `nama_kategori`) VALUES
('KTG001', 'Bahan Utama'),
('KTG002', 'Bahan Pendukung'),
('KTG003', 'Aksesoris Jahit'),
('KTG004', 'Benang'),
('KTG005', 'Alat Produksi'),
('KTG006', 'Kemasan/wadah souvenir'),
('KTG007', 'Perekat & Tape'),
('KTG008', 'Aksesoris Tambahan');

-- --------------------------------------------------------

--
-- Table structure for table `master_data`
--

CREATE TABLE `master_data` (
  `id_barang` varchar(20) NOT NULL,
  `kode_barang` varchar(35) NOT NULL,
  `nama_barang` char(100) DEFAULT NULL,
  `id_kategori` varchar(30) DEFAULT NULL,
  `satuan` varchar(50) DEFAULT 'pcs'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_data`
--

INSERT INTO `master_data` (`id_barang`, `kode_barang`, `nama_barang`, `id_kategori`, `satuan`) VALUES
('BRG-001', 'ZPR-003', 'Zipper No 3', 'KTG003', 'pcs'),
('BRG-002', 'MKA-10102', 'Mika 10x10x2', 'KTG002', 'pcs'),
('BRG-003', 'MKA-11092', 'Mika 11x9x2', 'KTG002', 'pcs'),
('BRG-004', 'MKA-19153', 'Mika 19x15x3', 'KTG002', 'pcs'),
('BRG-005', 'MKA-18183', 'Mika 18x18x3', 'KTG002', 'pcs'),
('BRG-006', 'PLST-0812', 'Plastik Kemasan 8x12', 'KTG006', 'pcs'),
('BRG-007', 'PLST-1116', 'Plastik Kemasan 11x16', 'KTG006', 'pcs'),
('BRG-008', 'PLST-1525', 'Plastik Kemasan 15.5x25', 'KTG006', 'pcs'),
('BRG-009', 'BNG-ROLL', 'Benang Jahit Roll', 'KTG004', 'roll'),
('BRG-010', 'PRD-T080', 'Prada Teiga 80M', 'KTG003', 'pcs'),
('BRG-011', 'PRD-T240', 'Prada Teiga 240M', 'KTG003', 'pcs'),
('BRG-012', 'PRD-H160', 'Prada Hujan 160M', 'KTG003', 'pcs'),
('BRG-013', 'PRD-H080', 'Prada Hujan 80M', 'KTG003', 'pcs'),
('BRG-014', 'PTA-20YD', 'Pita 20 YD', 'KTG003', 'pcs'),
('BRG-015', 'KDS-BSR', 'Kardus Besar', 'KTG006', 'pcs'),
('BRG-016', 'KDS-SDG', 'Kardus Sedang', 'KTG006', 'pcs'),
('BRG-017', 'KDS-KCL', 'Kardus Kecil', 'KTG006', 'pcs'),
('BRG-018', 'BBW-ROLL', 'Bubble Wrap Roll', 'KTG006', 'pcs'),
('BRG-019', 'LKB-12MM', 'Lakban 12mm', 'KTG007', 'pcs'),
('BRG-020', 'DBL-12MM', 'Double Tape 12mm', 'KTG007', 'pcs'),
('BRG-021', 'CRG-080', 'Croco Glossy 80M', 'KTG001', 'meter'),
('BRG-022', 'CRG-240', 'Croco Glossy 240M', 'KTG001', 'meter');

-- --------------------------------------------------------

--
-- Table structure for table `permintaan_barang`
--

CREATE TABLE `permintaan_barang` (
  `id_permintaan` int(11) NOT NULL,
  `id_user` char(4) NOT NULL,
  `id_barang` varchar(20) NOT NULL,
  `jumlah_permintaan` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `tanggal_request` date NOT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu',
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permintaan_barang`
--

INSERT INTO `permintaan_barang` (`id_permintaan`, `id_user`, `id_barang`, `jumlah_permintaan`, `satuan`, `tanggal_request`, `status`, `keterangan`) VALUES
(5, 'A02', 'BRG-001', 50, '', '2026-06-20', 'Menunggu', 'kekurangan bahan');

-- --------------------------------------------------------

--
-- Table structure for table `stok_barang`
--

CREATE TABLE `stok_barang` (
  `id_stok` int(11) NOT NULL,
  `id_barang` varchar(20) NOT NULL,
  `jumlah_stok` int(11) DEFAULT 0,
  `satuan` varchar(50) NOT NULL DEFAULT 'pcs',
  `id_warna` varchar(20) DEFAULT NULL,
  `id_jenis_bahan` varchar(20) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stok_barang`
--

INSERT INTO `stok_barang` (`id_stok`, `id_barang`, `jumlah_stok`, `satuan`, `id_warna`, `id_jenis_bahan`, `last_updated`) VALUES
(5, 'BRG-002', 32, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-20 06:15:57'),
(6, 'BRG-003', 15, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-17 03:28:08'),
(7, 'BRG-004', 10, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-17 03:28:08'),
(8, 'BRG-005', 25, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-17 03:28:08'),
(9, 'BRG-006', 18, 'pcs', 'WRN-013', 'JNSP-001', '2026-06-20 06:16:23'),
(10, 'BRG-007', 20, 'pcs', 'WRN-013', 'JNSP-001', '2026-06-17 03:28:23'),
(11, 'BRG-008', 15, 'pcs', 'WRN-013', 'JNSP-001', '2026-06-17 03:28:23'),
(12, 'BRG-009', 40, 'pcs', 'WRN-010', 'JNSB-003', '2026-06-17 03:28:36'),
(13, 'BRG-010', 20, 'pcs', 'WRN-001', 'JNST-001', '2026-06-17 03:28:51'),
(14, 'BRG-010', 15, 'pcs', 'WRN-002', 'JNST-002', '2026-06-17 03:28:51'),
(15, 'BRG-010', 25, 'pcs', 'WRN-003', 'JNST-003', '2026-06-17 03:28:51'),
(16, 'BRG-010', 18, 'pcs', 'WRN-004', 'JNST-004', '2026-06-17 03:28:51'),
(17, 'BRG-010', 12, 'pcs', 'WRN-005', 'JNST-005', '2026-06-17 03:28:51'),
(18, 'BRG-010', 22, 'pcs', 'WRN-006', 'JNST-006', '2026-06-17 03:28:51'),
(19, 'BRG-010', 17, 'pcs', 'WRN-007', 'JNST-007', '2026-06-17 03:28:51'),
(20, 'BRG-010', 14, 'pcs', 'WRN-008', 'JNST-008', '2026-06-17 03:28:51'),
(21, 'BRG-010', 10, 'pcs', 'WRN-009', 'JNST-009', '2026-06-17 03:28:51'),
(22, 'BRG-010', 30, 'pcs', 'WRN-010', 'JNST-010', '2026-06-17 03:28:51'),
(23, 'BRG-010', 12, 'pcs', 'WRN-011', 'JNST-011', '2026-06-17 03:28:51'),
(24, 'BRG-010', 15, 'pcs', 'WRN-012', 'JNST-012', '2026-06-17 03:28:51'),
(25, 'BRG-010', 35, 'pcs', 'WRN-013', 'JNST-013', '2026-06-17 03:28:51'),
(26, 'BRG-010', 8, 'pcs', 'WRN-014', 'JNST-014', '2026-06-17 03:28:51'),
(27, 'BRG-010', 16, 'pcs', 'WRN-015', 'JNST-015', '2026-06-17 03:28:51'),
(28, 'BRG-010', 10, 'pcs', 'WRN-016', 'JNST-016', '2026-06-17 03:28:51'),
(29, 'BRG-010', 18, 'pcs', 'WRN-017', 'JNST-017', '2026-06-17 03:28:51'),
(30, 'BRG-010', 20, 'pcs', 'WRN-018', 'JNST-018', '2026-06-17 03:28:51'),
(31, 'BRG-010', 25, 'pcs', 'WRN-019', 'JNST-019', '2026-06-17 03:28:51'),
(32, 'BRG-010', 15, 'pcs', 'WRN-020', 'JNST-020', '2026-06-17 03:28:51'),
(33, 'BRG-010', 12, 'pcs', 'WRN-021', 'JNST-021', '2026-06-17 03:28:51'),
(34, 'BRG-010', 19, 'pcs', 'WRN-022', 'JNST-022', '2026-06-17 03:28:51'),
(35, 'BRG-010', 11, 'pcs', 'WRN-023', 'JNST-023', '2026-06-17 03:28:51'),
(36, 'BRG-011', 20, 'pcs', 'WRN-019', 'JNST-019', '2026-06-17 03:29:03'),
(37, 'BRG-011', 15, 'pcs', 'WRN-017', 'JNST-017', '2026-06-17 03:29:03'),
(38, 'BRG-011', 18, 'pcs', 'WRN-003', 'JNST-003', '2026-06-17 03:29:03'),
(39, 'BRG-011', 10, 'pcs', 'WRN-024', 'JNST-001', '2026-06-17 03:29:33'),
(40, 'BRG-011', 12, 'pcs', 'WRN-025', 'JNST-013', '2026-06-17 03:29:03'),
(41, 'BRG-011', 22, 'pcs', 'WRN-006', 'JNST-006', '2026-06-17 03:29:03'),
(42, 'BRG-011', 14, 'pcs', 'WRN-007', 'JNST-007', '2026-06-17 03:29:03'),
(43, 'BRG-011', 17, 'pcs', 'WRN-009', 'JNST-009', '2026-06-17 03:29:03'),
(44, 'BRG-011', 16, 'pcs', 'WRN-026', 'JNST-010', '2026-06-17 03:29:03'),
(45, 'BRG-011', 11, 'pcs', 'WRN-027', 'JNST-018', '2026-06-17 03:29:03'),
(46, 'BRG-011', 25, 'pcs', 'WRN-013', 'JNST-013', '2026-06-17 03:29:03'),
(47, 'BRG-011', 9, 'pcs', 'WRN-014', 'JNST-014', '2026-06-17 03:29:03'),
(48, 'BRG-012', 25, 'pcs', 'WRN-019', 'JNSPH-001', '2026-06-17 03:30:09'),
(49, 'BRG-012', 20, 'pcs', 'WRN-010', 'JNSPH-002', '2026-06-17 03:30:09'),
(50, 'BRG-012', 18, 'pcs', 'WRN-015', 'JNSPH-003', '2026-06-17 03:30:09'),
(51, 'BRG-012', 15, 'pcs', 'WRN-003', 'JNSPH-004', '2026-06-17 03:30:09'),
(52, 'BRG-012', 12, 'pcs', 'WRN-013', 'JNSPH-005', '2026-06-17 03:30:09'),
(53, 'BRG-013', 20, 'pcs', 'WRN-019', 'JNSPH-001', '2026-06-17 03:31:43'),
(54, 'BRG-013', 15, 'pcs', 'WRN-010', 'JNSPH-002', '2026-06-17 03:31:43'),
(55, 'BRG-013', 12, 'pcs', 'WRN-015', 'JNSPH-003', '2026-06-17 03:31:43'),
(56, 'BRG-013', 10, 'pcs', 'WRN-003', 'JNSPH-004', '2026-06-17 03:31:43'),
(57, 'BRG-013', 8, 'pcs', 'WRN-013', 'JNSPH-005', '2026-06-17 03:31:43'),
(58, 'BRG-014', 30, 'pcs', 'WRN-010', 'JNSPT-001', '2026-06-17 03:32:15'),
(59, 'BRG-014', 25, 'pcs', 'WRN-013', 'JNSPT-002', '2026-06-17 03:32:15'),
(60, 'BRG-014', 20, 'pcs', 'WRN-028', 'JNSPT-003', '2026-06-17 03:32:15'),
(61, 'BRG-014', 15, 'pcs', 'WRN-029', 'JNSPT-004', '2026-06-17 03:32:15'),
(62, 'BRG-014', 12, 'pcs', 'WRN-004', 'JNSPT-005', '2026-06-17 03:32:15'),
(63, 'BRG-021', 20, 'pcs', 'WRN-019', 'JNSCG-001', '2026-06-17 03:32:27'),
(64, 'BRG-021', 15, 'pcs', 'WRN-017', 'JNSCG-002', '2026-06-17 03:32:27'),
(65, 'BRG-021', 18, 'pcs', 'WRN-003', 'JNSCG-003', '2026-06-17 03:32:27'),
(66, 'BRG-021', 10, 'pcs', 'WRN-024', 'JNSCG-004', '2026-06-17 03:32:27'),
(67, 'BRG-021', 12, 'pcs', 'WRN-025', 'JNSCG-005', '2026-06-17 03:32:27'),
(68, 'BRG-022', 22, 'pcs', 'WRN-006', 'JNSCG-006', '2026-06-17 03:32:44'),
(69, 'BRG-022', 14, 'pcs', 'WRN-007', 'JNSCG-007', '2026-06-17 03:32:44'),
(70, 'BRG-022', 17, 'pcs', 'WRN-009', 'JNSCG-008', '2026-06-17 03:32:44'),
(71, 'BRG-022', 16, 'pcs', 'WRN-026', 'JNSCG-009', '2026-06-17 03:32:44'),
(72, 'BRG-022', 11, 'pcs', 'WRN-027', 'JNSCG-010', '2026-06-17 03:32:44'),
(73, 'BRG-022', 25, 'pcs', 'WRN-013', 'JNSCG-011', '2026-06-17 03:32:44'),
(74, 'BRG-022', 9, 'pcs', 'WRN-014', 'JNSCG-012', '2026-06-17 03:32:44'),
(75, 'BRG-015', 50, 'pcs', NULL, 'JNSK-001', '2026-06-17 04:30:19'),
(76, 'BRG-016', 75, 'pcs', NULL, 'JNSK-002', '2026-06-17 04:30:19'),
(77, 'BRG-017', 100, 'pcs', NULL, 'JNSK-003', '2026-06-17 04:30:19'),
(78, 'BRG-018', 20, 'pcs', NULL, 'JNSBW-001', '2026-06-17 04:30:19'),
(79, 'BRG-019', 30, 'pcs', NULL, 'JNSLK-001', '2026-06-17 04:30:19'),
(80, 'BRG-020', 25, 'pcs', NULL, 'JNSDT-001', '2026-06-17 04:30:19'),
(81, 'BRG-001', 59, 'pcs', 'WRN-019', 'JNSZ-001', '2026-06-20 06:47:20'),
(82, 'BRG-001', 20, 'pcs', 'WRN-013', 'JNSZ-002', '2026-06-17 07:48:12'),
(83, 'BRG-001', 5, 'pcs', 'WRN-010', 'JNSZ-003', '2026-06-17 07:48:12'),
(84, 'BRG-001', 15, 'pcs', 'WRN-015', 'JNSZ-004', '2026-06-17 07:48:12'),
(85, 'BRG-001', 12, 'pcs', 'WRN-003', 'JNSZ-005', '2026-06-17 07:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` varchar(20) NOT NULL,
  `kode_supplier` varchar(10) NOT NULL,
  `nama_supplier` char(100) DEFAULT NULL,
  `lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `kode_supplier`, `nama_supplier`, `lokasi`) VALUES
('101', 'TNG001', 'Maju Jaya', 'TANGERANG'),
('202', 'TNB001', 'Minahasa Maju', 'TANAH ABANG'),
('303', 'MGN001', 'YKK Zipper Teknologi', 'MANGGA DUA');

-- --------------------------------------------------------

--
-- Table structure for table `user_souvenir`
--

CREATE TABLE `user_souvenir` (
  `id_user` char(4) NOT NULL,
  `nama_user` char(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','karyawan') NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_souvenir`
--

INSERT INTO `user_souvenir` (`id_user`, `nama_user`, `password`, `role`, `foto_profil`) VALUES
('A01', 'owner', 'owner123', 'owner', NULL),
('A02', 'Admin Gudang', 'admin123', 'admin', NULL),
('A03', 'Staff Produksi', 'Staff123', 'karyawan', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warna`
--

CREATE TABLE `warna` (
  `id_warna` varchar(20) NOT NULL,
  `nama_warna` char(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warna`
--

INSERT INTO `warna` (`id_warna`, `nama_warna`) VALUES
('WRN-001', 'Cream / Putih'),
('WRN-002', 'Coklat Muda'),
('WRN-003', 'Coklat'),
('WRN-004', 'Pink'),
('WRN-005', 'Mocca'),
('WRN-006', 'Maroon'),
('WRN-007', 'Tan'),
('WRN-008', 'Gold Muda'),
('WRN-009', 'Hijau'),
('WRN-010', 'Merah'),
('WRN-011', 'Cream Tua'),
('WRN-012', 'Abu Muda'),
('WRN-013', 'Putih'),
('WRN-014', 'Ungu'),
('WRN-015', 'Navy'),
('WRN-016', 'Bronze'),
('WRN-017', 'Coklat Tua'),
('WRN-018', 'Grey'),
('WRN-019', 'Hitam'),
('WRN-020', 'Olive'),
('WRN-021', 'Tosca'),
('WRN-022', 'Biru'),
('WRN-023', 'Dark Brown'),
('WRN-024', 'Salem'),
('WRN-025', 'Salem Lama'),
('WRN-026', 'Merah Cabe'),
('WRN-027', 'Abu Abu'),
('WRN-028', 'Gold'),
('WRN-029', 'Silver');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `fk_keluar_barang` (`id_barang`),
  ADD KEY `fk_keluar_user` (`id_user`),
  ADD KEY `fk_keluar_warna` (`id_warna`),
  ADD KEY `fk_keluar_bahan` (`id_jenis_bahan`);

--
-- Indexes for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `fk_masuk_barang` (`id_barang`),
  ADD KEY `fk_masuk_supplier` (`id_supplier`),
  ADD KEY `fk_masuk_user` (`id_user`),
  ADD KEY `fk_masuk_warna` (`id_warna`),
  ADD KEY `fk_masuk_bahan` (`id_jenis_bahan`);

--
-- Indexes for table `jenis_bahan`
--
ALTER TABLE `jenis_bahan`
  ADD PRIMARY KEY (`id_jenis_bahan`);

--
-- Indexes for table `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `master_data`
--
ALTER TABLE `master_data`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `fk_master_kategori` (`id_kategori`);

--
-- Indexes for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  ADD PRIMARY KEY (`id_permintaan`),
  ADD KEY `fk_req_barang` (`id_barang`),
  ADD KEY `fk_req_user` (`id_user`);

--
-- Indexes for table `stok_barang`
--
ALTER TABLE `stok_barang`
  ADD PRIMARY KEY (`id_stok`),
  ADD UNIQUE KEY `idx_stok_unik` (`id_barang`,`id_warna`,`id_jenis_bahan`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indexes for table `user_souvenir`
--
ALTER TABLE `user_souvenir`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `warna`
--
ALTER TABLE `warna`
  ADD PRIMARY KEY (`id_warna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  MODIFY `id_permintaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stok_barang`
--
ALTER TABLE `stok_barang`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `fk_keluar_bahan` FOREIGN KEY (`id_jenis_bahan`) REFERENCES `jenis_bahan` (`id_jenis_bahan`),
  ADD CONSTRAINT `fk_keluar_barang` FOREIGN KEY (`id_barang`) REFERENCES `master_data` (`id_barang`),
  ADD CONSTRAINT `fk_keluar_user` FOREIGN KEY (`id_user`) REFERENCES `user_souvenir` (`id_user`),
  ADD CONSTRAINT `fk_keluar_warna` FOREIGN KEY (`id_warna`) REFERENCES `warna` (`id_warna`);

--
-- Constraints for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `fk_masuk_bahan` FOREIGN KEY (`id_jenis_bahan`) REFERENCES `jenis_bahan` (`id_jenis_bahan`),
  ADD CONSTRAINT `fk_masuk_barang` FOREIGN KEY (`id_barang`) REFERENCES `master_data` (`id_barang`),
  ADD CONSTRAINT `fk_masuk_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`),
  ADD CONSTRAINT `fk_masuk_user` FOREIGN KEY (`id_user`) REFERENCES `user_souvenir` (`id_user`),
  ADD CONSTRAINT `fk_masuk_warna` FOREIGN KEY (`id_warna`) REFERENCES `warna` (`id_warna`);

--
-- Constraints for table `master_data`
--
ALTER TABLE `master_data`
  ADD CONSTRAINT `fk_master_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_barang` (`id_kategori`) ON DELETE SET NULL;

--
-- Constraints for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  ADD CONSTRAINT `fk_req_barang` FOREIGN KEY (`id_barang`) REFERENCES `master_data` (`id_barang`),
  ADD CONSTRAINT `fk_req_user` FOREIGN KEY (`id_user`) REFERENCES `user_souvenir` (`id_user`);

--
-- Constraints for table `stok_barang`
--
ALTER TABLE `stok_barang`
  ADD CONSTRAINT `fk_stok_barang` FOREIGN KEY (`id_barang`) REFERENCES `master_data` (`id_barang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
