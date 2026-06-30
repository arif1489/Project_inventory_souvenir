-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 05:14 AM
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
(2, '2026-06-15 23:31:05', 70, 'pcs', 'BRG-022', 'WRN-013', '202', 'A02', 'JNSCG-011'),
(3, '2026-05-09 08:09:01', 86, 'pcs', 'BRG-010', 'WRN-011', '303', 'A02', 'JNST-011'),
(4, '2026-05-18 09:46:01', 72, 'pcs', 'BRG-010', 'WRN-018', '303', 'A02', 'JNST-018'),
(5, '2026-04-27 16:03:07', 80, 'pcs', 'BRG-010', 'WRN-021', '303', 'A02', 'JNST-021'),
(6, '2026-05-31 18:25:18', 66, 'pcs', 'BRG-010', 'WRN-010', '303', 'A02', 'JNST-010'),
(7, '2026-06-08 09:58:29', 76, 'pcs', 'BRG-011', 'WRN-019', '202', 'A02', 'JNST-019'),
(8, '2026-05-17 13:46:48', 70, 'pcs', 'BRG-010', 'WRN-003', '303', 'A02', 'JNST-003'),
(9, '2026-04-24 15:39:33', 88, 'pcs', 'BRG-011', 'WRN-024', '202', 'A02', 'JNST-001'),
(10, '2026-06-02 20:23:39', 80, 'pcs', 'BRG-021', 'WRN-003', '101', 'A02', 'JNSCG-003'),
(11, '2026-05-20 05:50:11', 80, 'pcs', 'BRG-011', 'WRN-007', '202', 'A02', 'JNST-007'),
(12, '2026-06-15 18:34:07', 82, 'pcs', 'BRG-011', 'WRN-027', '202', 'A02', 'JNST-018'),
(13, '2026-05-14 10:50:59', 65, 'pcs', 'BRG-022', 'WRN-014', '202', 'A02', 'JNSCG-012'),
(14, '2026-05-28 12:42:03', 70, 'pcs', 'BRG-010', 'WRN-019', '303', 'A02', 'JNST-019'),
(15, '2026-06-18 13:47:35', 76, 'pcs', 'BRG-010', 'WRN-022', '303', 'A02', 'JNST-022'),
(16, '2026-05-26 08:01:54', 57, 'pcs', 'BRG-009', 'WRN-010', '202', 'A02', 'JNSB-003');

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
(4, '2026-05-07 17:13:24', 68, 'pcs', 'BRG-002', 'WRN-013', '101', 'A02', 'JNSM-001'),
(5, '2026-06-21 14:50:07', 85, 'pcs', 'BRG-003', 'WRN-013', '202', 'A02', 'JNSM-001'),
(6, '2026-04-30 17:11:12', 90, 'pcs', 'BRG-004', 'WRN-013', '303', 'A02', 'JNSM-001'),
(7, '2026-04-13 23:56:50', 75, 'pcs', 'BRG-005', 'WRN-013', '101', 'A02', 'JNSM-001'),
(8, '2026-05-04 10:15:55', 82, 'pcs', 'BRG-006', 'WRN-013', '202', 'A02', 'JNSP-001'),
(9, '2026-04-18 16:27:30', 80, 'pcs', 'BRG-007', 'WRN-013', '303', 'A02', 'JNSP-001'),
(10, '2026-05-31 02:01:32', 85, 'pcs', 'BRG-008', 'WRN-013', '101', 'A02', 'JNSP-001'),
(11, '2026-04-27 00:39:30', 60, 'pcs', 'BRG-009', 'WRN-010', '202', 'A02', 'JNSB-003'),
(12, '2026-04-11 00:38:54', 80, 'pcs', 'BRG-010', 'WRN-001', '101', 'A02', 'JNST-001'),
(13, '2026-04-18 23:25:10', 85, 'pcs', 'BRG-010', 'WRN-002', '202', 'A02', 'JNST-002'),
(14, '2026-04-14 00:51:03', 75, 'pcs', 'BRG-010', 'WRN-003', '303', 'A02', 'JNST-003'),
(15, '2026-04-17 22:29:59', 82, 'pcs', 'BRG-010', 'WRN-004', '101', 'A02', 'JNST-004'),
(16, '2026-06-17 15:11:02', 88, 'pcs', 'BRG-010', 'WRN-005', '202', 'A02', 'JNST-005'),
(17, '2026-05-25 10:39:30', 78, 'pcs', 'BRG-010', 'WRN-006', '303', 'A02', 'JNST-006'),
(18, '2026-04-21 07:15:11', 83, 'pcs', 'BRG-010', 'WRN-007', '101', 'A02', 'JNST-007'),
(19, '2026-04-17 00:28:42', 86, 'pcs', 'BRG-010', 'WRN-008', '202', 'A02', 'JNST-008'),
(20, '2026-06-14 10:31:04', 90, 'pcs', 'BRG-010', 'WRN-009', '303', 'A02', 'JNST-009'),
(21, '2026-05-24 14:33:53', 70, 'pcs', 'BRG-010', 'WRN-010', '101', 'A02', 'JNST-010'),
(22, '2026-05-29 00:31:38', 88, 'pcs', 'BRG-010', 'WRN-011', '202', 'A02', 'JNST-011'),
(23, '2026-05-22 00:56:49', 85, 'pcs', 'BRG-010', 'WRN-012', '303', 'A02', 'JNST-012'),
(24, '2026-04-20 03:49:35', 65, 'pcs', 'BRG-010', 'WRN-013', '101', 'A02', 'JNST-013'),
(25, '2026-04-18 10:23:57', 84, 'pcs', 'BRG-010', 'WRN-015', '202', 'A02', 'JNST-015'),
(26, '2026-04-29 10:46:22', 90, 'pcs', 'BRG-010', 'WRN-016', '303', 'A02', 'JNST-016'),
(27, '2026-05-10 04:48:34', 82, 'pcs', 'BRG-010', 'WRN-017', '101', 'A02', 'JNST-017'),
(28, '2026-04-25 21:13:08', 80, 'pcs', 'BRG-010', 'WRN-018', '202', 'A02', 'JNST-018'),
(29, '2026-06-19 00:12:55', 75, 'pcs', 'BRG-010', 'WRN-019', '303', 'A02', 'JNST-019'),
(30, '2026-05-22 23:32:40', 85, 'pcs', 'BRG-010', 'WRN-020', '101', 'A02', 'JNST-020'),
(31, '2026-05-31 06:58:00', 88, 'pcs', 'BRG-010', 'WRN-021', '202', 'A02', 'JNST-021'),
(32, '2026-06-07 21:53:02', 81, 'pcs', 'BRG-010', 'WRN-022', '303', 'A02', 'JNST-022'),
(33, '2026-04-27 22:52:28', 89, 'pcs', 'BRG-010', 'WRN-023', '101', 'A02', 'JNST-023'),
(34, '2026-05-18 02:08:32', 80, 'pcs', 'BRG-011', 'WRN-019', '202', 'A02', 'JNST-019'),
(35, '2026-04-22 16:52:29', 85, 'pcs', 'BRG-011', 'WRN-017', '303', 'A02', 'JNST-017'),
(36, '2026-05-01 20:29:00', 82, 'pcs', 'BRG-011', 'WRN-003', '101', 'A02', 'JNST-003'),
(37, '2026-04-17 07:49:36', 90, 'pcs', 'BRG-011', 'WRN-024', '202', 'A02', 'JNST-001'),
(38, '2026-05-23 15:11:15', 88, 'pcs', 'BRG-011', 'WRN-025', '303', 'A02', 'JNST-013'),
(39, '2026-05-06 05:21:41', 78, 'pcs', 'BRG-011', 'WRN-006', '101', 'A02', 'JNST-006'),
(40, '2026-05-10 21:42:20', 86, 'pcs', 'BRG-011', 'WRN-007', '202', 'A02', 'JNST-007'),
(41, '2026-04-20 21:29:40', 83, 'pcs', 'BRG-011', 'WRN-009', '303', 'A02', 'JNST-009'),
(42, '2026-06-02 16:22:49', 84, 'pcs', 'BRG-011', 'WRN-026', '101', 'A02', 'JNST-010'),
(43, '2026-04-29 07:52:41', 89, 'pcs', 'BRG-011', 'WRN-027', '202', 'A02', 'JNST-018'),
(44, '2026-04-24 18:01:07', 75, 'pcs', 'BRG-011', 'WRN-013', '303', 'A02', 'JNST-013'),
(45, '2026-06-09 00:50:20', 75, 'pcs', 'BRG-012', 'WRN-019', '101', 'A02', 'JNSPH-001'),
(46, '2026-05-09 17:50:08', 80, 'pcs', 'BRG-012', 'WRN-010', '202', 'A02', 'JNSPH-002'),
(47, '2026-05-14 04:34:30', 82, 'pcs', 'BRG-012', 'WRN-015', '303', 'A02', 'JNSPH-003'),
(48, '2026-05-16 06:49:46', 85, 'pcs', 'BRG-012', 'WRN-003', '101', 'A02', 'JNSPH-004'),
(49, '2026-05-01 09:40:58', 88, 'pcs', 'BRG-012', 'WRN-013', '202', 'A02', 'JNSPH-005'),
(50, '2026-04-20 23:34:58', 80, 'pcs', 'BRG-013', 'WRN-019', '303', 'A02', 'JNSPH-001'),
(51, '2026-05-28 02:05:19', 85, 'pcs', 'BRG-013', 'WRN-010', '101', 'A02', 'JNSPH-002'),
(52, '2026-05-18 22:05:19', 88, 'pcs', 'BRG-013', 'WRN-015', '202', 'A02', 'JNSPH-003'),
(53, '2026-05-07 15:40:16', 90, 'pcs', 'BRG-013', 'WRN-003', '303', 'A02', 'JNSPH-004'),
(54, '2026-04-12 22:44:58', 70, 'pcs', 'BRG-014', 'WRN-010', '101', 'A02', 'JNSPT-001'),
(55, '2026-04-29 06:29:19', 75, 'pcs', 'BRG-014', 'WRN-013', '202', 'A02', 'JNSPT-002'),
(56, '2026-04-13 03:47:43', 80, 'pcs', 'BRG-014', 'WRN-028', '303', 'A02', 'JNSPT-003'),
(57, '2026-06-20 09:52:25', 85, 'pcs', 'BRG-014', 'WRN-029', '101', 'A02', 'JNSPT-004'),
(58, '2026-04-18 19:22:42', 88, 'pcs', 'BRG-014', 'WRN-004', '202', 'A02', 'JNSPT-005'),
(59, '2026-05-11 20:23:13', 80, 'pcs', 'BRG-021', 'WRN-019', '303', 'A02', 'JNSCG-001'),
(60, '2026-04-28 21:43:22', 85, 'pcs', 'BRG-021', 'WRN-017', '101', 'A02', 'JNSCG-002'),
(61, '2026-05-21 05:16:25', 82, 'pcs', 'BRG-021', 'WRN-003', '202', 'A02', 'JNSCG-003'),
(62, '2026-05-28 13:48:33', 90, 'pcs', 'BRG-021', 'WRN-024', '303', 'A02', 'JNSCG-004'),
(63, '2026-05-08 22:45:42', 88, 'pcs', 'BRG-021', 'WRN-025', '101', 'A02', 'JNSCG-005'),
(64, '2026-05-01 08:31:33', 78, 'pcs', 'BRG-022', 'WRN-006', '202', 'A02', 'JNSCG-006'),
(65, '2026-06-06 15:29:51', 86, 'pcs', 'BRG-022', 'WRN-007', '303', 'A02', 'JNSCG-007'),
(66, '2026-05-22 20:11:45', 83, 'pcs', 'BRG-022', 'WRN-009', '101', 'A02', 'JNSCG-008'),
(67, '2026-05-25 12:03:19', 84, 'pcs', 'BRG-022', 'WRN-026', '202', 'A02', 'JNSCG-009'),
(68, '2026-05-26 16:12:19', 89, 'pcs', 'BRG-022', 'WRN-027', '303', 'A02', 'JNSCG-010'),
(69, '2026-04-28 00:59:23', 75, 'pcs', 'BRG-022', 'WRN-013', '101', 'A02', 'JNSCG-011'),
(70, '2026-06-08 17:39:25', 71, 'pcs', 'BRG-022', 'WRN-014', '202', 'A02', 'JNSCG-012'),
(73, '2026-04-19 11:09:07', 68, 'pcs', 'BRG-002', 'WRN-013', '101', 'A02', 'JNSM-001'),
(74, '2026-06-19 10:33:54', 85, 'pcs', 'BRG-003', 'WRN-013', '202', 'A02', 'JNSM-001'),
(75, '2026-04-21 01:55:52', 90, 'pcs', 'BRG-004', 'WRN-013', '303', 'A02', 'JNSM-001'),
(76, '2026-04-19 22:39:05', 75, 'pcs', 'BRG-005', 'WRN-013', '101', 'A02', 'JNSM-001'),
(77, '2026-05-19 21:39:32', 82, 'pcs', 'BRG-006', 'WRN-013', '202', 'A02', 'JNSP-001'),
(78, '2026-05-30 02:11:29', 80, 'pcs', 'BRG-007', 'WRN-013', '303', 'A02', 'JNSP-001'),
(79, '2026-05-04 11:37:35', 85, 'pcs', 'BRG-008', 'WRN-013', '101', 'A02', 'JNSP-001'),
(80, '2026-05-31 16:04:32', 60, 'pcs', 'BRG-009', 'WRN-010', '202', 'A02', 'JNSB-003'),
(81, '2026-05-22 15:39:43', 80, 'pcs', 'BRG-010', 'WRN-001', '101', 'A02', 'JNST-001'),
(82, '2026-05-15 02:20:14', 85, 'pcs', 'BRG-010', 'WRN-002', '202', 'A02', 'JNST-002'),
(83, '2026-04-29 22:27:29', 75, 'pcs', 'BRG-010', 'WRN-003', '303', 'A02', 'JNST-003'),
(84, '2026-06-15 21:39:10', 82, 'pcs', 'BRG-010', 'WRN-004', '101', 'A02', 'JNST-004'),
(85, '2026-06-04 10:47:37', 88, 'pcs', 'BRG-010', 'WRN-005', '202', 'A02', 'JNST-005'),
(86, '2026-04-17 22:12:03', 78, 'pcs', 'BRG-010', 'WRN-006', '303', 'A02', 'JNST-006'),
(87, '2026-06-11 14:14:04', 83, 'pcs', 'BRG-010', 'WRN-007', '101', 'A02', 'JNST-007'),
(88, '2026-05-03 15:26:41', 86, 'pcs', 'BRG-010', 'WRN-008', '202', 'A02', 'JNST-008'),
(89, '2026-06-09 20:18:40', 90, 'pcs', 'BRG-010', 'WRN-009', '303', 'A02', 'JNST-009'),
(90, '2026-05-27 15:42:15', 70, 'pcs', 'BRG-010', 'WRN-010', '101', 'A02', 'JNST-010'),
(91, '2026-06-09 05:46:48', 88, 'pcs', 'BRG-010', 'WRN-011', '202', 'A02', 'JNST-011'),
(92, '2026-06-15 10:08:27', 85, 'pcs', 'BRG-010', 'WRN-012', '303', 'A02', 'JNST-012'),
(93, '2026-05-10 20:26:37', 65, 'pcs', 'BRG-010', 'WRN-013', '101', 'A02', 'JNST-013'),
(94, '2026-05-05 07:29:03', 84, 'pcs', 'BRG-010', 'WRN-015', '202', 'A02', 'JNST-015'),
(95, '2026-06-04 11:16:56', 90, 'pcs', 'BRG-010', 'WRN-016', '303', 'A02', 'JNST-016'),
(96, '2026-04-23 16:50:04', 82, 'pcs', 'BRG-010', 'WRN-017', '101', 'A02', 'JNST-017'),
(97, '2026-05-14 03:57:53', 80, 'pcs', 'BRG-010', 'WRN-018', '202', 'A02', 'JNST-018'),
(98, '2026-05-14 14:19:54', 75, 'pcs', 'BRG-010', 'WRN-019', '303', 'A02', 'JNST-019'),
(99, '2026-05-25 05:29:17', 85, 'pcs', 'BRG-010', 'WRN-020', '101', 'A02', 'JNST-020'),
(100, '2026-04-17 08:26:07', 88, 'pcs', 'BRG-010', 'WRN-021', '202', 'A02', 'JNST-021'),
(101, '2026-04-09 10:56:34', 81, 'pcs', 'BRG-010', 'WRN-022', '303', 'A02', 'JNST-022'),
(102, '2026-04-28 19:44:31', 89, 'pcs', 'BRG-010', 'WRN-023', '101', 'A02', 'JNST-023'),
(103, '2026-06-03 18:31:10', 80, 'pcs', 'BRG-011', 'WRN-019', '202', 'A02', 'JNST-019'),
(104, '2026-06-01 08:01:26', 85, 'pcs', 'BRG-011', 'WRN-017', '303', 'A02', 'JNST-017'),
(105, '2026-04-25 23:22:27', 82, 'pcs', 'BRG-011', 'WRN-003', '101', 'A02', 'JNST-003'),
(106, '2026-06-04 10:09:46', 90, 'pcs', 'BRG-011', 'WRN-024', '202', 'A02', 'JNST-001'),
(107, '2026-05-23 08:04:42', 88, 'pcs', 'BRG-011', 'WRN-025', '303', 'A02', 'JNST-013'),
(108, '2026-05-06 07:15:31', 78, 'pcs', 'BRG-011', 'WRN-006', '101', 'A02', 'JNST-006'),
(109, '2026-06-10 05:00:09', 86, 'pcs', 'BRG-011', 'WRN-007', '202', 'A02', 'JNST-007'),
(110, '2026-05-31 16:27:11', 83, 'pcs', 'BRG-011', 'WRN-009', '303', 'A02', 'JNST-009'),
(111, '2026-05-09 04:29:58', 84, 'pcs', 'BRG-011', 'WRN-026', '101', 'A02', 'JNST-010'),
(112, '2026-04-16 16:17:11', 89, 'pcs', 'BRG-011', 'WRN-027', '202', 'A02', 'JNST-018'),
(113, '2026-05-30 18:57:50', 75, 'pcs', 'BRG-011', 'WRN-013', '303', 'A02', 'JNST-013'),
(114, '2026-04-20 08:50:27', 75, 'pcs', 'BRG-012', 'WRN-019', '101', 'A02', 'JNSPH-001'),
(115, '2026-05-24 02:31:48', 80, 'pcs', 'BRG-012', 'WRN-010', '202', 'A02', 'JNSPH-002'),
(116, '2026-04-28 10:14:32', 82, 'pcs', 'BRG-012', 'WRN-015', '303', 'A02', 'JNSPH-003'),
(117, '2026-06-09 18:10:31', 85, 'pcs', 'BRG-012', 'WRN-003', '101', 'A02', 'JNSPH-004'),
(118, '2026-05-06 10:59:47', 88, 'pcs', 'BRG-012', 'WRN-013', '202', 'A02', 'JNSPH-005'),
(119, '2026-04-22 04:58:05', 80, 'pcs', 'BRG-013', 'WRN-019', '303', 'A02', 'JNSPH-001'),
(120, '2026-04-12 13:04:17', 85, 'pcs', 'BRG-013', 'WRN-010', '101', 'A02', 'JNSPH-002'),
(121, '2026-06-08 06:42:49', 88, 'pcs', 'BRG-013', 'WRN-015', '202', 'A02', 'JNSPH-003'),
(122, '2026-04-12 15:05:46', 90, 'pcs', 'BRG-013', 'WRN-003', '303', 'A02', 'JNSPH-004'),
(123, '2026-06-14 12:15:27', 70, 'pcs', 'BRG-014', 'WRN-010', '101', 'A02', 'JNSPT-001'),
(124, '2026-04-12 12:00:53', 75, 'pcs', 'BRG-014', 'WRN-013', '202', 'A02', 'JNSPT-002'),
(125, '2026-06-13 21:18:16', 80, 'pcs', 'BRG-014', 'WRN-028', '303', 'A02', 'JNSPT-003'),
(126, '2026-06-20 05:05:23', 85, 'pcs', 'BRG-014', 'WRN-029', '101', 'A02', 'JNSPT-004'),
(127, '2026-04-16 05:14:48', 88, 'pcs', 'BRG-014', 'WRN-004', '202', 'A02', 'JNSPT-005'),
(128, '2026-04-10 14:55:45', 80, 'pcs', 'BRG-021', 'WRN-019', '303', 'A02', 'JNSCG-001'),
(129, '2026-05-02 00:53:57', 85, 'pcs', 'BRG-021', 'WRN-017', '101', 'A02', 'JNSCG-002'),
(130, '2026-04-30 21:06:09', 82, 'pcs', 'BRG-021', 'WRN-003', '202', 'A02', 'JNSCG-003'),
(131, '2026-04-11 16:34:32', 90, 'pcs', 'BRG-021', 'WRN-024', '303', 'A02', 'JNSCG-004'),
(132, '2026-06-17 09:21:34', 88, 'pcs', 'BRG-021', 'WRN-025', '101', 'A02', 'JNSCG-005'),
(133, '2026-05-25 19:37:38', 78, 'pcs', 'BRG-022', 'WRN-006', '202', 'A02', 'JNSCG-006'),
(134, '2026-04-14 13:57:37', 86, 'pcs', 'BRG-022', 'WRN-007', '303', 'A02', 'JNSCG-007'),
(135, '2026-06-02 05:48:19', 83, 'pcs', 'BRG-022', 'WRN-009', '101', 'A02', 'JNSCG-008'),
(136, '2026-04-29 23:49:12', 84, 'pcs', 'BRG-022', 'WRN-026', '202', 'A02', 'JNSCG-009'),
(137, '2026-05-07 13:09:34', 89, 'pcs', 'BRG-022', 'WRN-027', '303', 'A02', 'JNSCG-010'),
(138, '2026-04-29 22:10:28', 75, 'pcs', 'BRG-022', 'WRN-013', '101', 'A02', 'JNSCG-011'),
(139, '2026-05-07 21:41:30', 71, 'pcs', 'BRG-022', 'WRN-014', '202', 'A02', 'JNSCG-012'),
(143, '2026-04-18 00:00:06', 30, 'pcs', 'BRG-005', 'WRN-013', '101', 'A02', 'JNSM-001');

-- --------------------------------------------------------

--
-- Table structure for table `histori_barang`
--

CREATE TABLE `histori_barang` (
  `id_histori` int(11) UNSIGNED NOT NULL,
  `tipe_barang` varchar(50) NOT NULL,
  `aksi` varchar(50) NOT NULL,
  `detail` text NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `histori_barang`
--

INSERT INTO `histori_barang` (`id_histori`, `tipe_barang`, `aksi`, `detail`, `nama_user`, `created_at`) VALUES
(1, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Ungu - Bahan: CROCO GLOSSY [Ungu] sebanyak 20 pcs', 'Admin Gudang', '2026-05-31 17:08:48'),
(2, 'Masuk', 'Tambah', 'Mencatat barang masuk: Mika 10x10x2 (MKA-10102) - Warna: Putih - Bahan: MIKA [Bening] sebanyak 68 pcs', 'admin', '2026-05-07 17:13:24'),
(3, 'Masuk', 'Tambah', 'Mencatat barang masuk: Mika 11x9x2 (MKA-11092) - Warna: Putih - Bahan: MIKA [Bening] sebanyak 85 pcs', 'admin', '2026-06-21 14:50:07'),
(4, 'Masuk', 'Tambah', 'Mencatat barang masuk: Mika 19x15x3 (MKA-19153) - Warna: Putih - Bahan: MIKA [Bening] sebanyak 90 pcs', 'admin', '2026-04-30 17:11:12'),
(5, 'Masuk', 'Tambah', 'Mencatat barang masuk: Mika 18x18x3 (MKA-18183) - Warna: Putih - Bahan: MIKA [Bening] sebanyak 75 pcs', 'admin', '2026-04-13 23:56:50'),
(6, 'Masuk', 'Tambah', 'Mencatat barang masuk: Plastik Kemasan 8x12 (PLST-0812) - Warna: Putih - Bahan: PLASTIK [Putih] sebanyak 82 pcs', 'admin', '2026-05-04 10:15:55'),
(7, 'Masuk', 'Tambah', 'Mencatat barang masuk: Plastik Kemasan 11x16 (PLST-1116) - Warna: Putih - Bahan: PLASTIK [Putih] sebanyak 80 pcs', 'admin', '2026-04-18 16:27:30'),
(8, 'Masuk', 'Tambah', 'Mencatat barang masuk: Plastik Kemasan 15.5x25 (PLST-1525) - Warna: Putih - Bahan: PLASTIK [Putih] sebanyak 85 pcs', 'admin', '2026-05-31 02:01:32'),
(9, 'Masuk', 'Tambah', 'Mencatat barang masuk: Benang Jahit Roll (BNG-ROLL) - Warna: Merah - Bahan: BENANG [Merah] sebanyak 60 pcs', 'admin', '2026-04-27 00:39:30'),
(10, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Cream / Putih - Bahan: TEIGA [Cream / Putih] sebanyak 80 pcs', 'admin', '2026-04-11 00:38:54'),
(11, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Coklat Muda - Bahan: TEIGA [Coklat Muda] sebanyak 85 pcs', 'admin', '2026-04-18 23:25:10'),
(12, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Coklat - Bahan: TEIGA [Coklat] sebanyak 75 pcs', 'admin', '2026-04-14 00:51:03'),
(13, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Pink - Bahan: TEIGA [Pink] sebanyak 82 pcs', 'admin', '2026-04-17 22:29:59'),
(14, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Mocca - Bahan: TEIGA [Mocca] sebanyak 88 pcs', 'admin', '2026-06-17 15:11:02'),
(15, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Maroon - Bahan: TEIGA [Maroon] sebanyak 78 pcs', 'admin', '2026-05-25 10:39:30'),
(16, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Tan - Bahan: TEIGA [Tan] sebanyak 83 pcs', 'admin', '2026-04-21 07:15:11'),
(17, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Gold Muda - Bahan: TEIGA [Gold Muda] sebanyak 86 pcs', 'admin', '2026-04-17 00:28:42'),
(18, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Hijau - Bahan: TEIGA [Hijau] sebanyak 90 pcs', 'admin', '2026-06-14 10:31:04'),
(19, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Merah - Bahan: TEIGA [Merah] sebanyak 70 pcs', 'admin', '2026-05-24 14:33:53'),
(20, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Cream Tua - Bahan: TEIGA [Cream Tua] sebanyak 88 pcs', 'admin', '2026-06-17 15:11:02'),
(21, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Abu Muda - Bahan: TEIGA [Abu Muda] sebanyak 85 pcs', 'admin', '2026-04-18 23:25:10'),
(22, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Putih - Bahan: TEIGA [Putih] sebanyak 65 pcs', 'admin', '2026-04-20 03:49:35'),
(23, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Navy - Bahan: TEIGA [Navy] sebanyak 84 pcs', 'admin', '2026-04-18 10:23:57'),
(24, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Bronze - Bahan: TEIGA [Bronze] sebanyak 90 pcs', 'admin', '2026-06-14 10:31:04'),
(25, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Coklat Tua - Bahan: TEIGA [Coklat Tua] sebanyak 82 pcs', 'admin', '2026-04-17 22:29:59'),
(26, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Grey - Bahan: TEIGA [Grey] sebanyak 80 pcs', 'admin', '2026-04-11 00:38:54'),
(27, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Hitam - Bahan: TEIGA [Hitam] sebanyak 75 pcs', 'admin', '2026-04-14 00:51:03'),
(28, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Olive - Bahan: TEIGA [Olive] sebanyak 85 pcs', 'admin', '2026-04-18 23:25:10'),
(29, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Tosca - Bahan: TEIGA [Tosca] sebanyak 88 pcs', 'admin', '2026-06-17 15:11:02'),
(30, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Biru - Bahan: TEIGA [Biru] sebanyak 81 pcs', 'admin', '2026-06-07 21:53:02'),
(31, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 80M (PRD-T080) - Warna: Dark Brown - Bahan: TEIGA [Dark Brown] sebanyak 89 pcs', 'admin', '2026-04-27 22:52:28'),
(32, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Hitam - Bahan: TEIGA [Hitam] sebanyak 80 pcs', 'admin', '2026-05-18 02:08:32'),
(33, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Coklat Tua - Bahan: TEIGA [Coklat Tua] sebanyak 85 pcs', 'admin', '2026-04-22 16:52:29'),
(34, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Coklat - Bahan: TEIGA [Coklat] sebanyak 82 pcs', 'admin', '2026-05-01 20:29:00'),
(35, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Salem - Bahan: TEIGA [Cream / Putih] sebanyak 90 pcs', 'admin', '2026-04-17 07:49:36'),
(36, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Salem Lama - Bahan: TEIGA [Putih] sebanyak 88 pcs', 'admin', '2026-05-23 15:11:15'),
(37, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Maroon - Bahan: TEIGA [Maroon] sebanyak 78 pcs', 'admin', '2026-05-06 05:21:41'),
(38, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Tan - Bahan: TEIGA [Tan] sebanyak 86 pcs', 'admin', '2026-05-10 21:42:20'),
(39, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Hijau - Bahan: TEIGA [Hijau] sebanyak 83 pcs', 'admin', '2026-04-20 21:29:40'),
(40, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Merah Cabe - Bahan: TEIGA [Merah] sebanyak 84 pcs', 'admin', '2026-06-02 16:22:49'),
(41, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Abu Abu - Bahan: TEIGA [Grey] sebanyak 89 pcs', 'admin', '2026-04-29 07:52:41'),
(42, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Teiga 240M (PRD-T240) - Warna: Putih - Bahan: TEIGA [Putih] sebanyak 75 pcs', 'admin', '2026-04-24 18:01:07'),
(43, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 160M (PRD-H160) - Warna: Hitam - Bahan: PRADA HUJAN [Hitam] sebanyak 75 pcs', 'admin', '2026-06-09 00:50:20'),
(44, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 160M (PRD-H160) - Warna: Merah - Bahan: PRADA HUJAN [Merah] sebanyak 80 pcs', 'admin', '2026-05-09 17:50:08'),
(45, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 160M (PRD-H160) - Warna: Navy - Bahan: PRADA HUJAN [Navy] sebanyak 82 pcs', 'admin', '2026-05-14 04:34:30'),
(46, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 160M (PRD-H160) - Warna: Coklat - Bahan: PRADA HUJAN [Coklat] sebanyak 85 pcs', 'admin', '2026-05-16 06:49:46'),
(47, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 160M (PRD-H160) - Warna: Putih - Bahan: PRADA HUJAN [Putih] sebanyak 88 pcs', 'admin', '2026-05-01 09:40:58'),
(48, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 80M (PRD-H080) - Warna: Hitam - Bahan: PRADA HUJAN [Hitam] sebanyak 80 pcs', 'admin', '2026-04-20 23:34:58'),
(49, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 80M (PRD-H080) - Warna: Merah - Bahan: PRADA HUJAN [Merah] sebanyak 85 pcs', 'admin', '2026-05-28 02:05:19'),
(50, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 80M (PRD-H080) - Warna: Navy - Bahan: PRADA HUJAN [Navy] sebanyak 88 pcs', 'admin', '2026-05-18 22:05:19'),
(51, 'Masuk', 'Tambah', 'Mencatat barang masuk: Prada Hujan 80M (PRD-H080) - Warna: Coklat - Bahan: PRADA HUJAN [Coklat] sebanyak 90 pcs', 'admin', '2026-05-07 15:40:16'),
(52, 'Masuk', 'Tambah', 'Mencatat barang masuk: Pita 20 YD (PTA-20YD) - Warna: Merah - Bahan: PITA [Merah] sebanyak 70 pcs', 'admin', '2026-04-12 22:44:58'),
(53, 'Masuk', 'Tambah', 'Mencatat barang masuk: Pita 20 YD (PTA-20YD) - Warna: Putih - Bahan: PITA [Putih] sebanyak 75 pcs', 'admin', '2026-04-29 06:29:19'),
(54, 'Masuk', 'Tambah', 'Mencatat barang masuk: Pita 20 YD (PTA-20YD) - Warna: Gold - Bahan: PITA [Gold] sebanyak 80 pcs', 'admin', '2026-04-13 03:47:43'),
(55, 'Masuk', 'Tambah', 'Mencatat barang masuk: Pita 20 YD (PTA-20YD) - Warna: Silver - Bahan: PITA [Silver] sebanyak 85 pcs', 'admin', '2026-06-20 09:52:25'),
(56, 'Masuk', 'Tambah', 'Mencatat barang masuk: Pita 20 YD (PTA-20YD) - Warna: Pink - Bahan: PITA [Pink] sebanyak 88 pcs', 'admin', '2026-04-18 19:22:42'),
(57, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 80M (CRG-080) - Warna: Hitam - Bahan: CROCO GLOSSY [Hitam] sebanyak 80 pcs', 'admin', '2026-05-11 20:23:13'),
(58, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 80M (CRG-080) - Warna: Coklat Tua - Bahan: CROCO GLOSSY [Coklat Tua] sebanyak 85 pcs', 'admin', '2026-04-28 21:43:22'),
(59, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 80M (CRG-080) - Warna: Coklat - Bahan: CROCO GLOSSY [Coklat] sebanyak 82 pcs', 'admin', '2026-05-21 05:16:25'),
(60, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 80M (CRG-080) - Warna: Salem - Bahan: CROCO GLOSSY [Salem] sebanyak 90 pcs', 'admin', '2026-05-28 13:48:33'),
(61, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 80M (CRG-080) - Warna: Salem Lama - Bahan: CROCO GLOSSY [Salem Lama] sebanyak 88 pcs', 'admin', '2026-05-08 22:45:42'),
(62, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Maroon - Bahan: CROCO GLOSSY [Maroon] sebanyak 78 pcs', 'admin', '2026-05-01 08:31:33'),
(63, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Tan - Bahan: CROCO GLOSSY [Tan] sebanyak 86 pcs', 'admin', '2026-06-06 15:29:51'),
(64, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Hijau - Bahan: CROCO GLOSSY [Hijau] sebanyak 83 pcs', 'admin', '2026-05-22 20:11:45'),
(65, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Merah Cabe - Bahan: CROCO GLOSSY [Merah Cabe] sebanyak 84 pcs', 'admin', '2026-05-25 12:03:19'),
(66, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Abu Abu - Bahan: CROCO GLOSSY [Abu Abu] sebanyak 89 pcs', 'admin', '2026-05-26 16:12:19'),
(67, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Putih - Bahan: CROCO GLOSSY [Putih] sebanyak 75 pcs', 'admin', '2026-04-28 00:59:23'),
(68, 'Masuk', 'Tambah', 'Mencatat barang masuk: Croco Glossy 240M (CRG-240) - Warna: Ungu - Bahan: CROCO GLOSSY [Ungu] sebanyak 71 pcs', 'admin', '2026-06-08 17:39:25'),
(69, 'Keluar', 'Hapus', 'Menghapus data barang keluar: Plastik Kemasan 8x12 sebanyak 12 pcs', 'Admin Gudang', '2026-04-21 02:08:31'),
(70, 'Keluar', 'Tambah', 'Mencatat barang keluar: Croco Glossy 240M (CRG-240) - Warna: Putih - Bahan: CROCO GLOSSY [Putih] sebanyak 70 pcs', 'Admin Gudang', '2026-06-15 23:31:05'),
(71, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Cream Tua - Bahan: TEIGA [Cream Tua] sebanyak 86 pcs', 'Admin Gudang', '2026-05-09 08:09:01'),
(72, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Grey - Bahan: TEIGA [Grey] sebanyak 72 pcs', 'Admin Gudang', '2026-05-18 09:46:01'),
(73, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Tosca - Bahan: TEIGA [Tosca] sebanyak 80 pcs', 'Admin Gudang', '2026-04-27 16:03:07'),
(74, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Merah - Bahan: TEIGA [Merah] sebanyak 66 pcs', 'Admin Gudang', '2026-05-31 18:25:18'),
(75, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 240M (PRD-T240) - Warna: Hitam - Bahan: TEIGA [Hitam] sebanyak 76 pcs', 'Admin Gudang', '2026-06-08 09:58:29'),
(76, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Coklat - Bahan: TEIGA [Coklat] sebanyak 70 pcs', 'Admin Gudang', '2026-05-17 13:46:48'),
(77, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 240M (PRD-T240) - Warna: Salem - Bahan: TEIGA [Cream / Putih] sebanyak 88 pcs', 'Admin Gudang', '2026-04-24 15:39:33'),
(78, 'Keluar', 'Tambah', 'Mencatat barang keluar: Croco Glossy 80M (CRG-080) - Warna: Coklat - Bahan: CROCO GLOSSY [Coklat] sebanyak 80 pcs', 'Admin Gudang', '2026-06-02 20:23:39'),
(79, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 240M (PRD-T240) - Warna: Tan - Bahan: TEIGA [Tan] sebanyak 80 pcs', 'Admin Gudang', '2026-05-20 05:50:11'),
(80, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 240M (PRD-T240) - Warna: Abu Abu - Bahan: TEIGA [Grey] sebanyak 82 pcs', 'Admin Gudang', '2026-06-15 18:34:07'),
(81, 'Keluar', 'Tambah', 'Mencatat barang keluar: Croco Glossy 240M (CRG-240) - Warna: Ungu - Bahan: CROCO GLOSSY [Ungu] sebanyak 65 pcs', 'Admin Gudang', '2026-05-14 10:50:59'),
(82, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Hitam - Bahan: TEIGA [Hitam] sebanyak 70 pcs', 'Admin Gudang', '2026-05-17 13:46:48'),
(83, 'Keluar', 'Tambah', 'Mencatat barang keluar: Prada Teiga 80M (PRD-T080) - Warna: Biru - Bahan: TEIGA [Biru] sebanyak 76 pcs', 'Admin Gudang', '2026-06-18 13:47:35'),
(84, 'Keluar', 'Tambah', 'Mencatat barang keluar: Benang Jahit Roll (BNG-ROLL) - Warna: Merah - Bahan: BENANG [Merah] sebanyak 57 pcs', 'Admin Gudang', '2026-05-26 08:01:54');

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
('BRG-022', 'CRG-240', 'Croco Glossy 240M', 'KTG001', 'pcs');

-- --------------------------------------------------------

--
-- Table structure for table `permintaan_barang`
--

CREATE TABLE `permintaan_barang` (
  `id_permintaan` int(11) NOT NULL,
  `id_user` char(4) NOT NULL,
  `id_barang` varchar(20) NOT NULL,
  `id_warna` varchar(50) DEFAULT NULL,
  `id_jenis_bahan` varchar(50) DEFAULT NULL,
  `jumlah_permintaan` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `tanggal_request` date NOT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu',
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permintaan_barang`
--

INSERT INTO `permintaan_barang` (`id_permintaan`, `id_user`, `id_barang`, `id_warna`, `id_jenis_bahan`, `jumlah_permintaan`, `satuan`, `tanggal_request`, `status`, `keterangan`) VALUES
(9, 'A03', 'BRG-022', 'WRN-013', 'JNSCG-011', 70, 'pcs', '2026-06-15', 'Disetujui', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(10, 'A03', 'BRG-010', 'WRN-011', 'JNST-011', 86, 'pcs', '2026-05-07', 'Disetujui', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(11, 'A03', 'BRG-010', 'WRN-018', 'JNST-018', 72, 'pcs', '2026-05-15', 'Disetujui', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(12, 'A03', 'BRG-010', 'WRN-021', 'JNST-021', 80, 'pcs', '2026-04-26', 'Disetujui', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(13, 'A03', 'BRG-010', 'WRN-010', 'JNST-010', 66, 'pcs', '2026-05-28', 'Disetujui', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(14, 'A03', 'BRG-011', 'WRN-019', 'JNST-019', 76, 'pcs', '2026-06-08', 'Ditolak', 'Gunakan bahan lain yang lebih cocok untuk souvenir jenis ini'),
(15, 'A03', 'BRG-010', 'WRN-003', 'JNST-003', 70, 'pcs', '2026-05-14', 'Ditolak', 'Nunggu pengadaan barang/bahan masuk lagi dari supplier minggu depan'),
(16, 'A03', 'BRG-011', 'WRN-024', 'JNST-001', 88, 'pcs', '2026-04-23', 'Ditolak', 'Kebutuhan bahan dibatalkan, dialihkan ke project souvenir lainnya'),
(17, 'A03', 'BRG-021', 'WRN-003', 'JNSCG-003', 80, 'pcs', '2026-06-01', 'Ditolak', 'Nunggu pengadaan barang/bahan masuk lagi dari supplier minggu depan'),
(18, 'A03', 'BRG-011', 'WRN-007', 'JNST-007', 80, 'pcs', '2026-05-20', 'Menunggu', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(19, 'A03', 'BRG-011', 'WRN-027', 'JNST-018', 82, 'pcs', '2026-06-12', 'Menunggu', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(20, 'A03', 'BRG-022', 'WRN-014', 'JNSCG-012', 65, 'pcs', '2026-05-12', 'Menunggu', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(21, 'A03', 'BRG-010', 'WRN-019', 'JNST-019', 70, 'pcs', '2026-05-28', 'Menunggu', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(22, 'A03', 'BRG-010', 'WRN-022', 'JNST-022', 76, 'pcs', '2026-06-18', 'Menunggu', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran'),
(23, 'A03', 'BRG-009', 'WRN-010', 'JNSB-003', 57, 'pcs', '2026-05-24', 'Menunggu', 'Bahan baku untuk kebutuhan produksi souvenir bulanan pameran');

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
(89, 'BRG-002', 68, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-22 16:10:25'),
(90, 'BRG-003', 85, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-22 16:10:25'),
(91, 'BRG-004', 90, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-22 16:10:25'),
(92, 'BRG-005', 75, 'pcs', 'WRN-013', 'JNSM-001', '2026-06-22 16:10:25'),
(93, 'BRG-006', 94, 'pcs', 'WRN-013', 'JNSP-001', '2026-06-22 16:24:23'),
(94, 'BRG-007', 80, 'pcs', 'WRN-013', 'JNSP-001', '2026-06-22 16:10:25'),
(95, 'BRG-008', 85, 'pcs', 'WRN-013', 'JNSP-001', '2026-06-22 16:10:25'),
(96, 'BRG-009', 3, 'pcs', 'WRN-010', 'JNSB-003', '2026-06-22 16:31:47'),
(97, 'BRG-010', 80, 'pcs', 'WRN-001', 'JNST-001', '2026-06-22 16:10:25'),
(98, 'BRG-010', 85, 'pcs', 'WRN-002', 'JNST-002', '2026-06-22 16:10:25'),
(99, 'BRG-010', 5, 'pcs', 'WRN-003', 'JNST-003', '2026-06-22 16:31:47'),
(100, 'BRG-010', 82, 'pcs', 'WRN-004', 'JNST-004', '2026-06-22 16:10:25'),
(101, 'BRG-010', 88, 'pcs', 'WRN-005', 'JNST-005', '2026-06-22 16:10:25'),
(102, 'BRG-010', 78, 'pcs', 'WRN-006', 'JNST-006', '2026-06-22 16:10:25'),
(103, 'BRG-010', 83, 'pcs', 'WRN-007', 'JNST-007', '2026-06-22 16:10:25'),
(104, 'BRG-010', 86, 'pcs', 'WRN-008', 'JNST-008', '2026-06-22 16:10:25'),
(105, 'BRG-010', 90, 'pcs', 'WRN-009', 'JNST-009', '2026-06-22 16:10:25'),
(106, 'BRG-010', 4, 'pcs', 'WRN-010', 'JNST-010', '2026-06-22 16:31:47'),
(107, 'BRG-010', 2, 'pcs', 'WRN-011', 'JNST-011', '2026-06-22 16:31:47'),
(108, 'BRG-010', 85, 'pcs', 'WRN-012', 'JNST-012', '2026-06-22 16:10:25'),
(109, 'BRG-010', 65, 'pcs', 'WRN-013', 'JNST-013', '2026-06-22 16:10:25'),
(110, 'BRG-010', 84, 'pcs', 'WRN-015', 'JNST-015', '2026-06-22 16:10:25'),
(111, 'BRG-010', 90, 'pcs', 'WRN-016', 'JNST-016', '2026-06-22 16:10:25'),
(112, 'BRG-010', 82, 'pcs', 'WRN-017', 'JNST-017', '2026-06-22 16:10:25'),
(113, 'BRG-010', 8, 'pcs', 'WRN-018', 'JNST-018', '2026-06-22 16:31:47'),
(114, 'BRG-010', 5, 'pcs', 'WRN-019', 'JNST-019', '2026-06-22 16:31:47'),
(115, 'BRG-010', 85, 'pcs', 'WRN-020', 'JNST-020', '2026-06-22 16:10:25'),
(116, 'BRG-010', 8, 'pcs', 'WRN-021', 'JNST-021', '2026-06-22 16:31:47'),
(117, 'BRG-010', 5, 'pcs', 'WRN-022', 'JNST-022', '2026-06-22 16:31:47'),
(118, 'BRG-010', 89, 'pcs', 'WRN-023', 'JNST-023', '2026-06-22 16:10:25'),
(119, 'BRG-011', 4, 'pcs', 'WRN-019', 'JNST-019', '2026-06-22 16:31:47'),
(120, 'BRG-011', 85, 'pcs', 'WRN-017', 'JNST-017', '2026-06-22 16:10:25'),
(121, 'BRG-011', 82, 'pcs', 'WRN-003', 'JNST-003', '2026-06-22 16:10:25'),
(122, 'BRG-011', 2, 'pcs', 'WRN-024', 'JNST-001', '2026-06-22 16:31:47'),
(123, 'BRG-011', 88, 'pcs', 'WRN-025', 'JNST-013', '2026-06-22 16:10:25'),
(124, 'BRG-011', 78, 'pcs', 'WRN-006', 'JNST-006', '2026-06-22 16:10:25'),
(125, 'BRG-011', 6, 'pcs', 'WRN-007', 'JNST-007', '2026-06-22 16:31:47'),
(126, 'BRG-011', 83, 'pcs', 'WRN-009', 'JNST-009', '2026-06-22 16:10:25'),
(127, 'BRG-011', 84, 'pcs', 'WRN-026', 'JNST-010', '2026-06-22 16:10:25'),
(128, 'BRG-011', 7, 'pcs', 'WRN-027', 'JNST-018', '2026-06-22 16:31:47'),
(129, 'BRG-011', 75, 'pcs', 'WRN-013', 'JNST-013', '2026-06-22 16:10:25'),
(130, 'BRG-012', 75, 'pcs', 'WRN-019', 'JNSPH-001', '2026-06-22 16:10:25'),
(131, 'BRG-012', 80, 'pcs', 'WRN-010', 'JNSPH-002', '2026-06-22 16:10:25'),
(132, 'BRG-012', 82, 'pcs', 'WRN-015', 'JNSPH-003', '2026-06-22 16:10:25'),
(133, 'BRG-012', 85, 'pcs', 'WRN-003', 'JNSPH-004', '2026-06-22 16:10:25'),
(134, 'BRG-012', 88, 'pcs', 'WRN-013', 'JNSPH-005', '2026-06-22 16:10:25'),
(135, 'BRG-013', 80, 'pcs', 'WRN-019', 'JNSPH-001', '2026-06-22 16:10:25'),
(136, 'BRG-013', 85, 'pcs', 'WRN-010', 'JNSPH-002', '2026-06-22 16:10:25'),
(137, 'BRG-013', 88, 'pcs', 'WRN-015', 'JNSPH-003', '2026-06-22 16:10:25'),
(138, 'BRG-013', 90, 'pcs', 'WRN-003', 'JNSPH-004', '2026-06-22 16:10:25'),
(139, 'BRG-014', 70, 'pcs', 'WRN-010', 'JNSPT-001', '2026-06-22 16:10:25'),
(140, 'BRG-014', 75, 'pcs', 'WRN-013', 'JNSPT-002', '2026-06-22 16:10:25'),
(141, 'BRG-014', 80, 'pcs', 'WRN-028', 'JNSPT-003', '2026-06-22 16:10:25'),
(142, 'BRG-014', 85, 'pcs', 'WRN-029', 'JNSPT-004', '2026-06-22 16:10:25'),
(143, 'BRG-014', 88, 'pcs', 'WRN-004', 'JNSPT-005', '2026-06-22 16:10:25'),
(144, 'BRG-021', 80, 'pcs', 'WRN-019', 'JNSCG-001', '2026-06-22 16:10:25'),
(145, 'BRG-021', 85, 'pcs', 'WRN-017', 'JNSCG-002', '2026-06-22 16:10:25'),
(146, 'BRG-021', 2, 'pcs', 'WRN-003', 'JNSCG-003', '2026-06-22 16:31:47'),
(147, 'BRG-021', 90, 'pcs', 'WRN-024', 'JNSCG-004', '2026-06-22 16:10:25'),
(148, 'BRG-021', 88, 'pcs', 'WRN-025', 'JNSCG-005', '2026-06-22 16:10:25'),
(149, 'BRG-022', 78, 'pcs', 'WRN-006', 'JNSCG-006', '2026-06-22 16:10:25'),
(150, 'BRG-022', 86, 'pcs', 'WRN-007', 'JNSCG-007', '2026-06-22 16:10:25'),
(151, 'BRG-022', 83, 'pcs', 'WRN-009', 'JNSCG-008', '2026-06-22 16:10:25'),
(152, 'BRG-022', 84, 'pcs', 'WRN-026', 'JNSCG-009', '2026-06-22 16:10:25'),
(153, 'BRG-022', 89, 'pcs', 'WRN-027', 'JNSCG-010', '2026-06-22 16:10:25'),
(154, 'BRG-022', 5, 'pcs', 'WRN-013', 'JNSCG-011', '2026-06-22 16:31:47'),
(155, 'BRG-022', 6, 'pcs', 'WRN-014', 'JNSCG-012', '2026-06-22 16:31:47');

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
  `role` enum('owner','admin','produksi') NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_souvenir`
--

INSERT INTO `user_souvenir` (`id_user`, `nama_user`, `password`, `role`, `foto_profil`) VALUES
('A01', 'owner', 'owner123', 'owner', NULL),
('A02', 'Admin Gudang', 'admin123', 'admin', NULL),
('A03', 'Staff Produksi', 'Staff123', 'produksi', NULL);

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
-- Indexes for table `histori_barang`
--
ALTER TABLE `histori_barang`
  ADD PRIMARY KEY (`id_histori`);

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
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT for table `histori_barang`
--
ALTER TABLE `histori_barang`
  MODIFY `id_histori` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  MODIFY `id_permintaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `stok_barang`
--
ALTER TABLE `stok_barang`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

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
