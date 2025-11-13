-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Nov 2025 pada 06.40
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pintar`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `c_expedition`
--

CREATE TABLE `c_expedition` (
  `id` int(11) NOT NULL,
  `expedition_name` varchar(100) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `flag` int(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `c_expedition`
--

INSERT INTO `c_expedition` (`id`, `expedition_name`, `keterangan`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 'JNE', 'JNE', 1, 1, NULL, NULL, NULL, NULL),
(2, 'JNT', 'JNT', 1, 1, NULL, NULL, NULL, NULL),
(3, 'carg11o1', 'cargo', 1, 0, '2025-03-05 04:53:55', '2025-03-05 04:54:40', 2, 2),
(4, 'ggdfg', 'ggdfg', 1, 0, '2025-03-05 04:58:56', '2025-03-05 04:59:00', 2, 2),
(5, 'GRAB', 'GRAB', 1, 1, '2025-05-05 03:30:28', NULL, 4, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `c_jaminan`
--

CREATE TABLE `c_jaminan` (
  `id` int(11) NOT NULL,
  `kode_jaminan` varchar(100) DEFAULT NULL,
  `nama_jaminan` varchar(200) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `flag` int(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `c_jaminan`
--

INSERT INTO `c_jaminan` (`id`, `kode_jaminan`, `nama_jaminan`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 'JM001', 'KTP', 1, 0, NULL, '2025-03-04 06:24:22', NULL, 2),
(2, 'KM002', 'SIM', 1, 1, NULL, NULL, NULL, NULL),
(3, 'fdsfds', 'dsfsd', 1, 0, NULL, '2025-03-05 04:16:56', 2025, 2),
(4, 'JM07', 'tesrt', 1, 0, '2025-03-03 07:48:07', '2025-03-03 07:50:11', 2, 2),
(5, 'JM49', 'gfdgdg', 1, 0, '2025-03-03 07:49:49', '2025-03-03 07:50:06', 2, 2),
(6, 'JM13', 'ytttt111', 1, 0, '2025-03-04 03:17:13', '2025-03-04 03:44:28', 2, 2),
(7, 'JM47', 'KTP', 1, 1, '2025-03-04 06:23:47', '2025-03-04 06:24:05', 2, 2),
(8, 'JM37', 'ID CARD', 1, 1, '2025-03-18 03:35:37', NULL, 2, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_lantai`
--

CREATE TABLE `ms_lantai` (
  `id` int(11) NOT NULL,
  `kode_lantai` varchar(100) DEFAULT NULL,
  `nama_lantai` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `flag` int(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_lantai`
--

INSERT INTO `ms_lantai` (`id`, `kode_lantai`, `nama_lantai`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 'B', 'BASEMAN', 1, 1, NULL, '2025-03-06 07:49:50', NULL, 2),
(2, 'G', 'GROUND', 1, 1, NULL, NULL, NULL, NULL),
(3, 'UG', 'UNDERGROUND', 1, 1, NULL, NULL, NULL, NULL),
(4, '1', 'SATU', 1, 1, NULL, NULL, NULL, NULL),
(5, '2', 'DUA', 1, 1, NULL, NULL, NULL, NULL),
(6, '3', 'TIGA', 1, 1, NULL, NULL, NULL, NULL),
(7, '4', 'EMPAT', 1, 0, NULL, '2025-03-07 02:31:46', NULL, 2),
(8, '5', 'LIMA', 1, 1, NULL, NULL, NULL, NULL),
(9, '6', 'ENAM', 1, 1, NULL, NULL, NULL, NULL),
(10, '7', 'TUJUH', 1, 1, NULL, NULL, NULL, NULL),
(11, '8', 'DELAPAN', 1, 1, NULL, NULL, NULL, NULL),
(12, '9', 'SEMBILAN', 1, 1, NULL, NULL, NULL, NULL),
(13, '10', 'SEPULUH', 1, 1, NULL, NULL, NULL, NULL),
(14, '11', 'SEBELAS', 1, 1, NULL, NULL, NULL, NULL),
(15, '12', 'DUA BELAS', 1, 1, NULL, NULL, NULL, NULL),
(16, '13', 'TIGA BELAS', 1, 1, NULL, NULL, NULL, NULL),
(17, '14', 'EMPAT BELAS', 1, 1, NULL, NULL, NULL, NULL),
(18, 'we', 'dss', 1, 0, '2025-03-06 07:18:50', '2025-03-06 07:50:10', 2, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_mlm`
--

CREATE TABLE `ms_mlm` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `upline_id` int(11) DEFAULT NULL,
  `komisi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_mlm`
--

INSERT INTO `ms_mlm` (`id`, `name`, `upline_id`, `komisi`) VALUES
(1, 'Andi', NULL, 10000),
(2, 'Budi', 1, 5000),
(3, 'Cici', 1, 2000),
(4, 'Dedi', 2, 1000),
(5, 'Euis', 2, 3000),
(6, 'Fajar', 3, 1500);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_mlm_2`
--

CREATE TABLE `ms_mlm_2` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `upline_id` int(11) DEFAULT NULL,
  `komisi` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_mlm_2`
--

INSERT INTO `ms_mlm_2` (`id`, `name`, `email`, `phone`, `upline_id`, `komisi`, `created_at`) VALUES
(1, 'andi11', 'andi@mail.com', '08988323', NULL, 1000, NULL),
(2, 'hamrullah', 'ham@mail.com', '023232', 1, 3000, NULL),
(3, 'rexa', 'rexa@mail.com', '42323', 1, 2000, NULL),
(4, 'ffdsf', NULL, '0e9212587d373ca58e9bada0c15e6fe4', 1, 2300, '2025-11-03 08:04:18'),
(5, 'Testeteee', 'Tess@mail.com', '6443534', 1, 40000, '2025-11-03 08:05:33'),
(6, 'adistya11', 'adis@mail.com', '0812131211', 2, 10000, '2025-11-03 08:29:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_module`
--

CREATE TABLE `ms_module` (
  `id` int(11) NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `module_name` varchar(100) NOT NULL,
  `module_url` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ms_module`
--

INSERT INTO `ms_module` (`id`, `create_user`, `created_date`, `update_user`, `updated_date`, `module_name`, `module_url`) VALUES
(1, 1, '2024-08-08 03:05:12', NULL, NULL, 'MASTER', NULL),
(2, 1, '2024-09-09 04:13:34', NULL, NULL, 'Module', 'Module'),
(3, 1, '2024-09-17 06:30:10', NULL, NULL, 'Module Link', 'ModuleLink'),
(4, 2, '2025-02-27 04:07:15', NULL, NULL, 'CONFIG', NULL),
(5, 2, '2025-02-27 04:08:04', NULL, NULL, 'CONFIG LOADING', 'ConfigLoading'),
(6, 2, '2025-02-27 04:08:45', NULL, NULL, 'EXPEDITION', 'Expedition'),
(7, 2, '2025-02-27 04:09:09', NULL, NULL, 'JAMINAN', 'Jaminan'),
(8, 2, '2025-02-27 04:12:09', 2, '2025-02-27 04:12:48', 'LOADING', 'Loading'),
(9, 2, '2025-02-27 04:12:38', NULL, NULL, 'DELIVERY', 'Delivery'),
(10, 2, '2025-02-27 04:13:15', NULL, NULL, 'VISITOR', 'Visitor'),
(11, 2, '2025-02-27 04:13:37', NULL, NULL, 'OVER TIME', 'Overtime'),
(12, 2, '2025-02-27 04:15:50', NULL, NULL, 'DASHBOARD', 'Dashboard'),
(13, 2, '2025-02-27 04:30:14', NULL, NULL, 'USER MANAGAMENT', NULL),
(14, 2, '2025-02-27 04:30:28', 2, '2025-03-10 04:02:02', 'USER', 'Users'),
(15, 2, '2025-02-27 04:30:36', NULL, NULL, 'ROLE', 'Role'),
(16, 2, '2025-02-27 04:31:46', NULL, NULL, 'TENANT', 'Tenant'),
(17, 2, '2025-02-27 04:31:59', NULL, NULL, 'LANTAI', 'Lantai'),
(18, 2, '2025-02-27 04:34:43', NULL, NULL, 'REPORT', NULL),
(19, 2, '2025-02-27 04:35:15', NULL, NULL, 'REPORT OVERTIME', 'ReportOvertime'),
(20, 2, '2025-02-27 04:35:43', NULL, NULL, 'REPORT TENANT', 'ReportTenant'),
(21, 2, '2025-02-27 04:36:09', NULL, NULL, 'REPORT DELIVERY', 'ReportDelivery'),
(22, 2, '2025-02-27 04:36:27', NULL, NULL, 'REPORT LOADING', 'ReportLoading'),
(23, 2, '2025-02-27 04:37:05', NULL, NULL, 'REPORT VISITOR', 'ReportVisitor'),
(24, 2, '2025-05-19 03:55:33', NULL, NULL, 'AIR TENANT', 'Air'),
(25, 2, '2025-05-19 03:55:47', NULL, NULL, 'LISTRIK', 'Listrik'),
(26, 2, '2025-11-03 06:39:48', NULL, NULL, 'Boroco', 'Boroco'),
(27, 2, '2025-11-13 04:25:20', NULL, NULL, 'Pintar', 'Pintar');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_module_link`
--

CREATE TABLE `ms_module_link` (
  `id` int(11) NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `order` int(11) NOT NULL,
  `is_parent` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ms_module_link`
--

INSERT INTO `ms_module_link` (`id`, `create_user`, `created_date`, `update_user`, `updated_date`, `role_id`, `module_id`, `order`, `is_parent`, `status`) VALUES
(1, 1, '2025-02-27 03:46:10', 2, '2025-11-13 04:25:37', 1, 1, 10, 1, 1),
(2, 1, '2025-02-27 03:46:30', 2, '2025-11-13 04:25:37', 1, 2, 11, 0, 1),
(3, 1, '2025-02-27 03:47:52', 2, '2025-11-13 04:25:37', 1, 3, 12, 0, 1),
(4, 2, '2025-02-27 04:10:22', 2, '2025-11-03 06:39:17', 1, 4, 22, 1, 0),
(5, 2, '2025-02-27 04:10:22', 2, '2025-11-03 06:39:17', 1, 6, 23, 0, 0),
(6, 2, '2025-02-27 04:10:22', 2, '2025-11-03 06:39:17', 1, 5, 24, 0, 0),
(7, 2, '2025-02-27 04:10:22', 2, '2025-11-03 06:39:17', 1, 7, 25, 0, 0),
(8, 2, '2025-02-27 04:14:59', 2, '2025-11-03 06:39:17', 1, 8, 5, 1, 0),
(9, 2, '2025-02-27 04:14:59', 2, '2025-11-03 06:39:17', 1, 11, 6, 1, 0),
(10, 2, '2025-02-27 04:14:59', 2, '2025-11-03 06:39:17', 1, 10, 7, 1, 0),
(11, 2, '2025-02-27 04:14:59', 2, '2025-11-03 06:39:17', 1, 9, 8, 1, 0),
(12, 2, '2025-02-27 04:16:07', 2, '2025-11-13 04:25:37', 1, 12, 1, 1, 1),
(13, 2, '2025-02-27 04:31:19', 2, '2025-11-13 04:25:37', 1, 13, 35, 1, 1),
(14, 2, '2025-02-27 04:31:19', 2, '2025-11-13 04:25:37', 1, 14, 36, 0, 1),
(15, 2, '2025-02-27 04:31:19', 2, '2025-11-13 04:25:37', 1, 15, 37, 0, 1),
(16, 2, '2025-02-27 04:32:39', 2, '2025-11-03 06:39:17', 1, 16, 13, 0, 0),
(17, 2, '2025-02-27 04:32:39', 2, '2025-11-03 06:39:17', 1, 17, 14, 0, 0),
(18, 2, '2025-02-27 04:38:38', 2, '2025-11-03 06:39:17', 1, 18, 100, 1, 0),
(19, 2, '2025-02-27 04:38:38', 2, '2025-11-03 06:39:17', 1, 21, 101, 0, 0),
(20, 2, '2025-02-27 04:38:38', 2, '2025-11-03 06:39:17', 1, 22, 102, 0, 0),
(21, 2, '2025-02-27 04:38:38', 2, '2025-11-03 06:39:17', 1, 19, 103, 0, 0),
(22, 2, '2025-02-27 04:38:38', 2, '2025-04-29 02:42:41', 1, 20, 104, 0, 0),
(23, 2, '2025-02-27 04:38:38', 2, '2025-11-03 06:39:17', 1, 23, 105, 0, 0),
(24, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 1, 10, 1, 1),
(25, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 16, 11, 0, 1),
(26, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 9, 5, 1, 1),
(27, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 11, 2, 1, 1),
(28, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 10, 3, 1, 1),
(29, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 8, 4, 1, 1),
(30, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 18, 70, 1, 1),
(31, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 21, 71, 0, 1),
(32, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 19, 72, 0, 1),
(33, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:29', 5, 20, 73, 0, 0),
(34, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 23, 74, 0, 1),
(35, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 13, 80, 1, 1),
(36, 2, '2025-03-07 08:28:32', 2, '2025-04-29 02:43:43', 5, 14, 81, 0, 1),
(37, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 11, 10, 1, 1),
(38, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 9, 20, 1, 1),
(39, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 10, 30, 1, 1),
(40, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 8, 40, 1, 1),
(41, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 1, 50, 1, 1),
(42, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 17, 51, 0, 1),
(43, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 16, 52, 0, 1),
(44, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 4, 80, 1, 1),
(45, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 6, 81, 0, 1),
(46, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 5, 82, 0, 1),
(47, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 7, 83, 0, 1),
(48, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 13, 90, 1, 1),
(49, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 15, 91, 0, 1),
(50, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 14, 92, 0, 1),
(51, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 18, 100, 1, 1),
(52, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 21, 101, 0, 1),
(53, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 22, 102, 0, 1),
(54, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 19, 103, 0, 1),
(55, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 23, 104, 0, 1),
(56, 2, '2025-03-12 03:32:51', 2, '2025-04-29 02:42:51', 2, 20, 105, 0, 0),
(57, 2, '2025-03-12 03:40:28', 2, '2025-04-29 02:42:51', 2, 12, 9, 1, 1),
(58, 2, '2025-03-12 03:41:09', 2, '2025-04-29 02:43:43', 5, 12, 1, 1, 1),
(59, 2, '2025-04-23 03:36:03', NULL, NULL, 3, 12, 10, 1, 1),
(60, 2, '2025-04-23 03:36:03', NULL, NULL, 3, 8, 20, 1, 1),
(61, 2, '2025-04-29 02:43:29', 2, '2025-04-29 02:43:43', 5, 22, 75, 0, 1),
(62, 2, '2025-05-19 03:56:42', 2, '2025-11-03 06:39:17', 1, 24, 2, 0, 0),
(63, 2, '2025-05-19 03:56:42', 2, '2025-11-03 06:39:17', 1, 25, 3, 0, 0),
(64, 2, '2025-11-03 06:40:10', 2, '2025-11-13 04:25:37', 1, 26, 2, 1, 1),
(65, 2, '2025-11-13 04:25:37', NULL, NULL, 1, 27, 3, 1, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_role`
--

CREATE TABLE `ms_role` (
  `id` int(11) NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `role` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ms_role`
--

INSERT INTO `ms_role` (`id`, `create_user`, `created_date`, `update_user`, `updated_date`, `role`) VALUES
(1, 1, '2025-02-27 03:27:29', NULL, NULL, 'SUPERADMIN'),
(2, 1, '2025-02-27 03:27:50', NULL, NULL, 'BM'),
(3, 1, '2025-02-27 03:28:31', NULL, NULL, 'SECURITY'),
(4, 1, '2025-02-27 03:28:52', NULL, NULL, 'FINANCE'),
(5, 1, '2025-02-27 03:29:05', NULL, NULL, 'ADMIN');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_tenant`
--

CREATE TABLE `ms_tenant` (
  `id` int(11) NOT NULL,
  `kode_tenant` varchar(100) DEFAULT NULL,
  `nama_tenant` varchar(100) DEFAULT NULL,
  `lantai_id` int(11) DEFAULT NULL,
  `nama_perusahaan` varchar(100) DEFAULT NULL,
  `panjang` varchar(100) DEFAULT NULL,
  `lebar` varchar(100) DEFAULT NULL,
  `tinggi` varchar(100) DEFAULT NULL,
  `jenis_usaha` varchar(100) DEFAULT NULL,
  `parrent_id` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `flag` int(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `harga_sewa` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ms_tenant`
--

INSERT INTO `ms_tenant` (`id`, `kode_tenant`, `nama_tenant`, `lantai_id`, `nama_perusahaan`, `panjang`, `lebar`, `tinggi`, `jenis_usaha`, `parrent_id`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`, `start_date`, `end_date`, `harga_sewa`, `email`) VALUES
(1, 'FB001', 'FABERHOST', 5, 'PT WAHANA TATA MANDIRI', '15', '20', '4', 'IT', NULL, 1, 1, NULL, NULL, NULL, NULL, '2025-01-01', '2026-01-01', 30000000, 'test@mail.com'),
(3, 'TN2417', 'bungsu', 2, 'bungsu kreasi', '12', '12', '12', 'IT', 1, 1, 1, '2025-03-07 08:24:17', NULL, 2, NULL, '2024-12-05', '2025-03-31', NULL, 'bungsu@mail.com'),
(4, 'TN3835', 'ABC', 3, 'PT ABC', '12', '12', '12', 'IT', NULL, 1, 1, '2025-03-18 03:38:35', NULL, 2, NULL, '2024-12-10', '2026-01-14', NULL, 'abc@mail.com'),
(5, 'TN0645', 'US', 8, 'better us', '15', '15', '15', 'IT', NULL, 1, 1, '2025-03-26 07:06:45', NULL, 2, NULL, '2024-11-01', '2025-08-26', NULL, 'better@mail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ms_user`
--

CREATE TABLE `ms_user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` longtext NOT NULL,
  `create_user` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_user` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL,
  `status` int(11) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `image_kurir` varchar(100) DEFAULT NULL,
  `forget_code` varchar(10) DEFAULT NULL,
  `forget_date` datetime DEFAULT NULL,
  `tenant_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ms_user`
--

INSERT INTO `ms_user` (`id`, `name`, `role`, `email`, `password`, `create_user`, `created_date`, `update_user`, `updated_date`, `status`, `token`, `image_kurir`, `forget_code`, `forget_date`, `tenant_id`) VALUES
(2, 'super-admin', 'SUPERADMIN', 'admin@mail.com', 'f18b479e973746066ba7a0bec85181a3', 1, '2025-02-27 03:16:50', NULL, NULL, 1, NULL, NULL, NULL, NULL, 1),
(3, 'bungsu', 'ADMIN', 'bungsu@mail.com', 'e10adc3949ba59abbe56e057f20f883e', 2, '2025-03-07 08:24:17', NULL, NULL, 1, NULL, NULL, NULL, NULL, 3),
(4, 'admin-bm', 'BM', 'bm@mail.com', 'f18b479e973746066ba7a0bec85181a3', 1, '2025-03-12 03:28:07', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL),
(5, 'abcd', 'ADMIN', 'abc@mail.com', 'e10adc3949ba59abbe56e057f20f883e', 2, '2025-03-18 03:38:35', NULL, NULL, 1, NULL, NULL, NULL, NULL, 4),
(6, 'admin-us', 'ADMIN', 'better@mail.com', 'e10adc3949ba59abbe56e057f20f883e', 2, '2025-03-26 07:06:45', NULL, NULL, 1, NULL, NULL, NULL, NULL, 5),
(7, 'security1', 'SECURITY', 'scrty@mail.com', 'f18b479e973746066ba7a0bec85181a3', 1, '2025-02-27 03:16:50', NULL, NULL, 1, NULL, NULL, NULL, NULL, 1),
(8, 'security2', 'SECURITY', 'scrty2@mail.com', 'f18b479e973746066ba7a0bec85181a3', 1, '2025-02-27 03:16:50', NULL, NULL, 1, NULL, NULL, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `overtime_tenant`
--

CREATE TABLE `overtime_tenant` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) DEFAULT NULL,
  `nama_overtime` varchar(100) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approved_time` timestamp NULL DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` timestamp NULL DEFAULT NULL,
  `kode_overtime` varchar(100) DEFAULT NULL,
  `reason_reject` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `overtime_tenant`
--

INSERT INTO `overtime_tenant` (`id`, `tenant_id`, `nama_overtime`, `keterangan`, `start_time`, `end_time`, `tanggal`, `approved_by`, `approved_time`, `status`, `flag`, `created_at`, `updated_at`, `created_by`, `updated_by`, `kode_overtime`, `reason_reject`) VALUES
(1, 1, 'lembur 2 jam', 'lembur', '2025-03-10 10:00:00', '2025-03-10 14:00:00', '2025-03-10', 2, '2025-03-11 08:00:05', 3, 1, NULL, '2025-03-11 08:00:05', NULL, '0000-00-00 00:00:00', 'OVR001', NULL),
(2, 3, 'lembur ni', 'lembuttt', '2025-03-11 03:00:00', '2025-03-11 09:00:00', '2025-03-11', 2, '2025-03-11 08:42:00', 5, 1, '2025-03-11 03:00:23', '2025-03-11 08:42:00', 2, '0000-00-00 00:00:00', 'TN0023', NULL),
(3, 1, 'tredfgdg', 'asdsd', '2025-03-11 03:00:00', '2025-03-11 08:10:00', '2025-03-11', NULL, NULL, 4, 1, '2025-03-11 03:03:45', NULL, 2, NULL, 'TN0345', NULL),
(4, 1, 'eresffd', 'fdsfsd', '2025-03-11 03:30:00', '2025-03-11 10:30:00', '2025-03-11', NULL, NULL, 3, 1, '2025-03-11 03:30:48', NULL, 2, NULL, 'TN3048', NULL),
(5, 1, 'lembur lagi', 'lembur lagi', '2025-03-11 08:45:00', '2025-03-11 15:45:00', '2025-03-11', 2, '2025-03-11 08:47:37', 5, 1, '2025-03-11 08:45:25', '2025-03-11 08:47:37', 2, '0000-00-00 00:00:00', 'TN4525', NULL),
(6, 1, 'lemabur lagi ni', 'jangan matiin ac', '2025-03-11 11:00:00', '2025-03-11 15:00:00', '2025-03-11', 2, '2025-03-11 08:59:44', 4, 1, '2025-03-11 08:58:33', '2025-03-11 08:59:44', 2, '0000-00-00 00:00:00', 'TN5833', NULL),
(7, 3, 'testing', 'testing', '2025-03-12 10:26:00', '2025-03-12 14:26:00', '2025-03-12', 2, '2025-03-19 07:28:39', 4, 1, '2025-03-12 03:26:57', '2025-03-19 07:28:39', 3, '0000-00-00 00:00:00', 'TN2657', NULL),
(8, 4, 'lembur', 'lembur lagi', '2025-03-18 10:40:00', '2025-03-18 14:40:00', '2025-03-18', 2, '2025-03-19 04:43:52', 2, 1, '2025-03-18 03:41:19', '2025-03-19 04:45:11', 5, '0000-00-00 00:00:00', 'TN4119', NULL),
(9, 5, 'lembur us', 'lembur us', '2025-03-26 10:08:00', '2025-03-26 15:15:00', '2025-03-26', 2, '2025-03-26 07:29:41', 3, 1, '2025-03-26 07:15:43', '2025-03-26 07:29:41', 6, '0000-00-00 00:00:00', 'TN1543', NULL),
(10, 5, 'lembur1111', 'lemburrr', '2025-04-25 10:16:00', '2025-04-25 13:26:00', '2025-04-25', 4, '2025-04-25 04:33:09', 4, 1, '2025-04-25 04:27:39', '2025-04-25 04:33:09', 6, '0000-00-00 00:00:00', 'TN2739', NULL),
(11, 5, 'lemur lagi', 'lemburrr', '2025-05-05 10:29:00', '2025-05-05 13:57:00', '2025-05-05', 2, '2025-05-06 04:05:58', 5, 1, '2025-05-05 03:56:14', '2025-05-06 04:14:06', 6, '0000-00-00 00:00:00', 'TN5614', 'testing lagi'),
(12, 5, 'lembur imlek', 'imlek', '2025-05-07 10:00:00', '2025-05-07 14:00:00', '2025-05-07', NULL, NULL, 1, 1, '2025-05-07 02:45:20', NULL, 6, NULL, 'TN4520', NULL),
(13, 5, 'lembur', 'persiapan waisak', '2025-05-07 10:00:00', '2025-05-07 14:00:00', '2025-05-07', 6, '2025-05-07 02:52:52', 4, 1, '2025-05-07 02:50:57', '2025-05-07 02:52:52', 6, '0000-00-00 00:00:00', 'TN5057', NULL),
(14, 5, 'lembur imlek', 'prsiapan', '2025-05-08 10:00:00', '2025-05-08 14:26:00', '2025-05-08', NULL, NULL, 2, 1, '2025-05-08 03:26:40', NULL, 6, NULL, 'TN2640', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `trx_tenor`
--

CREATE TABLE `trx_tenor` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `trx_code` varchar(100) DEFAULT NULL,
  `nominal_pinjaman` int(11) DEFAULT NULL,
  `lama_tenor` int(11) DEFAULT NULL,
  `bunga_tenor` int(11) DEFAULT NULL,
  `grand_total_pinjaman` int(11) DEFAULT NULL,
  `date_pinjaman` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `trx_tenor`
--

INSERT INTO `trx_tenor` (`id`, `user_id`, `trx_code`, `nominal_pinjaman`, `lama_tenor`, `bunga_tenor`, `grand_total_pinjaman`, `date_pinjaman`, `status`) VALUES
(1, 2, 'TRX001', 1000000, 3, 10, 1100000, '2025-09-11', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `trx_tenor_detail`
--

CREATE TABLE `trx_tenor_detail` (
  `id` int(11) NOT NULL,
  `tenor_id` int(11) DEFAULT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `nominal_bulanan` int(11) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `trx_tenor_detail`
--

INSERT INTO `trx_tenor_detail` (`id`, `tenor_id`, `tanggal_jatuh_tempo`, `nominal_bulanan`, `status`) VALUES
(1, 1, '2025-10-11', 367000, '1'),
(2, 1, '2025-11-11', 367000, '1'),
(3, 1, '2025-12-11', 367000, '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visitor_tenant`
--

CREATE TABLE `visitor_tenant` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) DEFAULT NULL,
  `nama_visitor` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `keterangan` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `bertemu_dengan` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `c_jaminan_id` int(11) DEFAULT NULL,
  `visitor_time_start` timestamp NULL DEFAULT NULL,
  `visitor_time_end` timestamp NULL DEFAULT NULL,
  `image` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `flag` int(1) DEFAULT NULL,
  `approved_by` timestamp NULL DEFAULT NULL,
  `approved_time` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `email_visitor` varchar(100) DEFAULT NULL,
  `nohp_visitor` varchar(100) DEFAULT NULL,
  `kode_visitor` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `visitor_tenant`
--

INSERT INTO `visitor_tenant` (`id`, `tenant_id`, `nama_visitor`, `keterangan`, `bertemu_dengan`, `c_jaminan_id`, `visitor_time_start`, `visitor_time_end`, `image`, `status`, `flag`, `approved_by`, `approved_time`, `created_at`, `updated_at`, `created_by`, `updated_by`, `email_visitor`, `nohp_visitor`, `kode_visitor`, `tanggal`) VALUES
(1, 1, 'hamrullah', 'interview', 'adistya', 1, NULL, NULL, 'WRN-278.jpg', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'hamrullah@mail.com', '081232323231', 'VS001', NULL),
(2, 1, 'rudi', 'interview', 'HRD', 2, NULL, NULL, 'WRN-315.jpg', 1, 1, NULL, NULL, '2025-03-17 03:39:08', NULL, NULL, NULL, 'rudi@mail.com', '083232', 'VS103908', NULL),
(3, 3, 'abdillah', 'tersdfdfssaa', 'HRD', 2, NULL, NULL, 'WRN-278.jpg', 1, 1, NULL, NULL, '2025-03-17 03:41:14', NULL, NULL, NULL, 'abdi@mail.com', '09323243', 'VS104114', NULL),
(4, 3, 'abdillah zikri', 'dfsdfs', 'HRD', 2, NULL, NULL, 'WRN-315.jpg', 1, 1, NULL, NULL, '2025-03-17 03:42:10', NULL, NULL, NULL, 'rudi11@mail.com', '08323212', 'VS104210', NULL),
(5, 1, 'tezarrr', 'Meeting', 'HRD', 2, '2025-03-21 03:48:42', NULL, 'WRN-610.jpg', 2, 1, '0000-00-00 00:00:00', NULL, '2025-03-17 04:03:48', '2025-03-21 03:48:42', NULL, 2, 'tesar@mail.com', '09323243', 'VS110348', NULL),
(6, 4, 'Adistya', 'interview', 'HRD', 2, '2025-03-21 03:39:58', '2025-03-21 03:43:05', 'WRN-487.jpg', 3, 1, '0000-00-00 00:00:00', NULL, '2025-03-18 04:00:38', '2025-03-21 03:43:05', NULL, 2, 'adis@mail.vom', '0896856776', 'VS110038', NULL),
(7, 1, 'adistya putri', 'interviiew', 'HRD', 2, NULL, NULL, 'WRN-625.jpg', 1, 1, NULL, NULL, '2025-03-26 07:34:52', NULL, NULL, NULL, 'adi@mail.com', '08123231', 'VS143452', '2025-03-26'),
(8, 5, 'rudi', 'interview', 'HRD', 2, '2025-03-26 07:38:34', '2025-03-26 07:39:12', 'WRN-45.jpg', 3, 1, '0000-00-00 00:00:00', NULL, '2025-03-26 07:35:48', '2025-03-26 07:39:12', NULL, 4, 'rudi@mail.com', '087123123', 'VS143548', '2025-03-26'),
(9, 5, 'rezaa', 'service', 'HRD', 2, '2025-04-25 04:52:43', '2025-04-25 04:53:13', 'WRN-279.jpg', 3, 1, '0000-00-00 00:00:00', NULL, '2025-04-25 04:52:16', '2025-04-25 04:53:13', NULL, 4, 'reza@mail.com', '0812323112', 'VS115216', '2025-04-25'),
(10, 5, 'tezzar aditya', 'Meeting project', 'ilham', 2, '2025-05-02 04:06:32', '2025-05-02 04:32:55', 'WRN-702.jpg', 3, 1, '0000-00-00 00:00:00', NULL, '2025-05-02 04:05:28', '2025-05-02 04:32:55', NULL, 4, 'tezarrrr@mail.com', '098765678', 'VS110528', '2025-05-02'),
(11, 5, 'fitra pramana putra', 'interview', 'HRD', 2, '2025-05-05 03:11:45', '2025-05-05 03:14:23', 'WRN-46.jpg', 3, 1, '0000-00-00 00:00:00', NULL, '2025-05-05 03:10:43', '2025-05-05 03:14:23', NULL, 4, 'fitra@mail.com', '0823434234223', 'VS101043', '2025-05-05'),
(12, 5, 'afridayati', 'meeting', 'HRD', 7, '2025-05-07 03:04:17', '2025-05-07 03:05:05', 'WhatsApp_Image_2023-08-30_at_13_22_45.jpeg', 3, 1, '0000-00-00 00:00:00', NULL, '2025-05-07 02:56:09', '2025-05-07 03:05:05', NULL, 4, '-', '081234432', 'VS095609', '2025-05-07');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `c_expedition`
--
ALTER TABLE `c_expedition`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `c_jaminan`
--
ALTER TABLE `c_jaminan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_lantai`
--
ALTER TABLE `ms_lantai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_mlm`
--
ALTER TABLE `ms_mlm`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_mlm_2`
--
ALTER TABLE `ms_mlm_2`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_module`
--
ALTER TABLE `ms_module`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_module_link`
--
ALTER TABLE `ms_module_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_module_link_FK` (`role_id`) USING BTREE,
  ADD KEY `ms_module_link_FK_1` (`module_id`) USING BTREE;

--
-- Indeks untuk tabel `ms_role`
--
ALTER TABLE `ms_role`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ms_tenant`
--
ALTER TABLE `ms_tenant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_tenant_FK` (`lantai_id`);

--
-- Indeks untuk tabel `ms_user`
--
ALTER TABLE `ms_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ms_user_FK` (`tenant_id`);

--
-- Indeks untuk tabel `overtime_tenant`
--
ALTER TABLE `overtime_tenant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `overtime_tenant_FK` (`tenant_id`);

--
-- Indeks untuk tabel `trx_tenor`
--
ALTER TABLE `trx_tenor`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `trx_tenor_detail`
--
ALTER TABLE `trx_tenor_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `visitor_tenant`
--
ALTER TABLE `visitor_tenant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitor_tenant_FK` (`c_jaminan_id`),
  ADD KEY `visitor_tenant_FK_1` (`tenant_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `c_expedition`
--
ALTER TABLE `c_expedition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `c_jaminan`
--
ALTER TABLE `c_jaminan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `ms_lantai`
--
ALTER TABLE `ms_lantai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `ms_mlm`
--
ALTER TABLE `ms_mlm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `ms_mlm_2`
--
ALTER TABLE `ms_mlm_2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `ms_module`
--
ALTER TABLE `ms_module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `ms_module_link`
--
ALTER TABLE `ms_module_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT untuk tabel `ms_role`
--
ALTER TABLE `ms_role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `ms_tenant`
--
ALTER TABLE `ms_tenant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `ms_user`
--
ALTER TABLE `ms_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `overtime_tenant`
--
ALTER TABLE `overtime_tenant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `trx_tenor`
--
ALTER TABLE `trx_tenor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `trx_tenor_detail`
--
ALTER TABLE `trx_tenor_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `visitor_tenant`
--
ALTER TABLE `visitor_tenant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `ms_module_link`
--
ALTER TABLE `ms_module_link`
  ADD CONSTRAINT `ms_module_link_FK` FOREIGN KEY (`module_id`) REFERENCES `ms_module` (`id`),
  ADD CONSTRAINT `ms_module_link_FK_1` FOREIGN KEY (`role_id`) REFERENCES `ms_role` (`id`);

--
-- Ketidakleluasaan untuk tabel `ms_tenant`
--
ALTER TABLE `ms_tenant`
  ADD CONSTRAINT `ms_tenant_FK` FOREIGN KEY (`lantai_id`) REFERENCES `ms_lantai` (`id`);

--
-- Ketidakleluasaan untuk tabel `ms_user`
--
ALTER TABLE `ms_user`
  ADD CONSTRAINT `ms_user_FK` FOREIGN KEY (`tenant_id`) REFERENCES `ms_tenant` (`id`);

--
-- Ketidakleluasaan untuk tabel `overtime_tenant`
--
ALTER TABLE `overtime_tenant`
  ADD CONSTRAINT `overtime_tenant_FK` FOREIGN KEY (`tenant_id`) REFERENCES `ms_tenant` (`id`);

--
-- Ketidakleluasaan untuk tabel `visitor_tenant`
--
ALTER TABLE `visitor_tenant`
  ADD CONSTRAINT `visitor_tenant_FK` FOREIGN KEY (`c_jaminan_id`) REFERENCES `c_jaminan` (`id`),
  ADD CONSTRAINT `visitor_tenant_FK_1` FOREIGN KEY (`tenant_id`) REFERENCES `ms_tenant` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
