-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 03:02 PM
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
-- Database: `spk_kambing`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'Admin', '$2y$10$3/waK5A23jOT61zlAK/KQ.IlDoHcCZhdq1khOkWUj8eZDJEywcO9K');

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

CREATE TABLE `aturan` (
  `id` int(11) NOT NULL,
  `penyakit_id` int(11) NOT NULL,
  `gejala_id` int(11) NOT NULL,
  `cf_pakar` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id`, `penyakit_id`, `gejala_id`, `cf_pakar`) VALUES
(1, 10, 185, 0.80),
(2, 10, 129, 0.93),
(3, 10, 191, 0.60),
(4, 10, 192, 0.66),
(5, 10, 172, 0.53),
(6, 10, 169, 0.60),
(7, 11, 187, 0.80),
(8, 11, 178, 0.80),
(9, 11, 175, 1.00),
(10, 11, 128, 1.00),
(11, 11, 139, 0.86),
(12, 11, 132, 0.86),
(13, 11, 192, 0.73),
(14, 11, 160, 0.66),
(15, 11, 177, 0.80),
(16, 12, 192, 0.86),
(17, 12, 135, 0.93),
(18, 12, 176, 0.66),
(19, 12, 137, 1.00),
(20, 12, 159, 0.80),
(21, 13, 157, 1.00),
(22, 13, 136, 0.66),
(23, 13, 155, 0.60),
(24, 13, 142, 0.86),
(25, 13, 144, 0.93),
(26, 13, 168, 0.93),
(27, 13, 177, 0.86),
(28, 13, 143, 0.93),
(29, 14, 179, 1.00),
(30, 14, 189, 0.73),
(31, 14, 190, 1.00),
(32, 9, 129, 0.86),
(33, 9, 130, 0.60),
(34, 4, 131, 0.73),
(35, 5, 133, 0.86),
(36, 5, 134, 0.86),
(37, 9, 138, 1.00),
(38, 1, 141, 0.93),
(39, 8, 145, 0.86),
(40, 4, 146, 0.93),
(41, 5, 147, 0.93),
(42, 8, 148, 1.00),
(43, 4, 150, 1.00),
(44, 6, 151, 0.66),
(45, 7, 151, 0.53),
(46, 8, 152, 0.93),
(47, 2, 153, 0.40),
(48, 7, 156, 0.46),
(49, 7, 158, 0.40),
(50, 2, 159, 0.46),
(51, 4, 159, 0.53),
(52, 5, 159, 0.60),
(53, 6, 159, 0.60),
(54, 7, 159, 0.66),
(55, 9, 159, 0.73),
(56, 3, 163, 0.73),
(57, 4, 164, 0.93),
(58, 5, 165, 0.73),
(59, 7, 166, 0.86),
(60, 9, 167, 1.00),
(61, 2, 170, 0.93),
(62, 5, 170, 0.66),
(63, 2, 171, 0.53),
(64, 9, 173, 0.66),
(65, 5, 174, 0.86),
(66, 2, 176, 0.73),
(67, 5, 176, 0.80),
(68, 6, 176, 0.60),
(69, 2, 180, 0.93),
(70, 3, 181, 0.60),
(71, 9, 182, 0.53),
(72, 1, 183, 0.13),
(73, 4, 183, 1.00),
(74, 6, 188, 0.73),
(75, 4, 191, 0.53),
(76, 9, 191, 0.73),
(77, 6, 192, 0.60),
(78, 7, 193, 0.66),
(79, 1, 195, 0.40),
(80, 5, 196, 0.86),
(95, 1, 140, 1.00),
(96, 2, 161, 1.00),
(97, 3, 162, 0.66),
(98, 5, 186, 0.60),
(99, 6, 154, 0.80),
(100, 7, 194, 1.00),
(101, 8, 149, 0.86),
(102, 6, 178, 1.00),
(103, 7, 178, 0.66);

-- --------------------------------------------------------

--
-- Table structure for table `detail_konsultasi`
--

CREATE TABLE `detail_konsultasi` (
  `id` int(11) NOT NULL,
  `konsultasi_id` int(11) NOT NULL,
  `gejala_id` int(11) NOT NULL,
  `cf_pengguna` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_konsultasi`
--

INSERT INTO `detail_konsultasi` (`id`, `konsultasi_id`, `gejala_id`, `cf_pengguna`) VALUES
(1, 1, 129, 0.60),
(2, 1, 130, 1.00),
(3, 1, 133, 0.40),
(4, 1, 139, 0.60),
(5, 1, 142, 0.40),
(6, 1, 153, 0.60),
(7, 1, 156, 0.80),
(8, 1, 176, 0.20),
(9, 1, 182, 0.40),
(10, 2, 169, 1.00),
(11, 2, 172, 1.00),
(12, 2, 185, 1.00),
(13, 3, 133, 0.60),
(14, 3, 134, 1.00),
(15, 3, 147, 0.80),
(16, 3, 159, 1.00),
(17, 3, 165, 0.60),
(18, 3, 170, 0.60),
(19, 3, 174, 0.80),
(20, 3, 176, 0.60),
(21, 3, 186, 1.00),
(22, 4, 128, 0.80),
(23, 4, 129, 0.60),
(24, 4, 131, 0.20),
(25, 4, 134, 0.80),
(26, 5, 136, 1.00),
(27, 5, 142, 0.80),
(28, 5, 144, 0.60),
(29, 5, 155, 1.00),
(30, 5, 157, 0.60),
(31, 5, 168, 0.60),
(32, 5, 177, 1.00),
(33, 6, 153, 0.40),
(34, 6, 159, 0.40),
(35, 6, 161, 1.00),
(36, 6, 170, 0.80),
(37, 6, 171, 0.60),
(38, 6, 176, 0.80),
(39, 6, 180, 0.80),
(40, 7, 153, 0.40),
(41, 7, 159, 0.40),
(42, 7, 161, 1.00),
(43, 7, 170, 0.80),
(44, 7, 171, 0.60),
(45, 7, 176, 0.80),
(46, 7, 180, 0.80),
(47, 7, 183, 0.60),
(48, 8, 130, 0.60),
(49, 8, 131, 0.20),
(50, 8, 132, 0.60),
(51, 8, 136, 0.40);

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id` int(11) NOT NULL,
  `kode_gejala` varchar(10) NOT NULL,
  `nama_gejala` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id`, `kode_gejala`, `nama_gejala`) VALUES
(128, 'G001', 'Apabila di tepuk terdengar suara seperti drum'),
(129, 'G002', 'Bulu rontok'),
(130, 'G003', 'Bulu terlihat kusam'),
(131, 'G004', 'Cenderung berdiam diri'),
(132, 'G005', 'Daerah mata terlihat membiru'),
(133, 'G006', 'Denyut nadi cepat dan lemah'),
(134, 'G007', 'Diare berdarah'),
(135, 'G008', 'Feses mengalami perubahan warna dan konsistensi'),
(136, 'G009', 'Feses berdarah'),
(137, 'G010', 'Feses cair dan berbau busuk'),
(138, 'G011', 'Gatal pada kulit'),
(139, 'G012', 'Gerakan rumen berlangsung terus sampai bagian dalam mulut'),
(140, 'G013', 'Kambing betina mengalami keguguran (biasanya akan terjadi pada umur kebuntingan antara 5 sampai 8 bulan)'),
(141, 'G014', 'Kambing jantan mengalami pembengkakan persendian dan testis'),
(142, 'G015', 'Kejang otot'),
(143, 'G016', 'Kejang-kejang'),
(144, 'G017', 'Kelenjar mukosa membiru'),
(145, 'G018', 'Kelopak mata membengkak'),
(146, 'G019', 'Keluar nanah pada luka'),
(147, 'G020', 'Kematian mendadak'),
(148, 'G021', 'Kemerahan pada bagian putih mata'),
(149, 'G022', 'Kornea mata menjad keruh atau tertutup lapisan putih'),
(150, 'G023', 'Kulit sekitar kaki melepuh'),
(151, 'G024', 'Lidah keluar'),
(152, 'G025', 'Mata berair'),
(153, 'G026', 'Mengalami dehidrasi'),
(154, 'G027', 'Mengelurkan ingus'),
(155, 'G028', 'Muka membengkak'),
(156, 'G029', 'Mulut berbau asam'),
(157, 'G030', 'Mulut mengeluarkan busa'),
(158, 'G031', 'Mulut mengeluarkan cairan'),
(159, 'G032', 'Nafsu makan berkurang'),
(160, 'G033', 'Nafsu makan menurun'),
(161, 'G034', 'Pembengkakan pada ambing, terasa panas, dan sakit'),
(162, 'G035', 'Pembengkakan pada kelenjar 3 sampai 5 cm'),
(163, 'G036', 'Pembengkakan pada kelenjar getah bening'),
(164, 'G037', 'Pembengkakan pada kuku'),
(165, 'G038', 'Pembengkakan pada lidah dan kerongkongan'),
(166, 'G039', 'Pembengkakan pada mulut'),
(167, 'G040', 'Penebalan pada bagian kulit yang gatal'),
(168, 'G041', 'Pernafasan menjadi cepat'),
(169, 'G042', 'Pertumbuhan ternak menurun'),
(170, 'G043', 'Perubahan warna air susu yang abnormal'),
(171, 'G044', 'Produksi air susu terhenti atau berkurang'),
(172, 'G045', 'Produksi susu menurun'),
(173, 'G046', 'Produktivitas menurun'),
(174, 'G047', 'Selaput lendir dan mata berwarna merah tua'),
(175, 'G048', 'Sisi tubuh bagian kiri membesar'),
(176, 'G049', 'Suhu tubuh tinggi'),
(177, 'G050', 'Sulit berdiri atau ambruk'),
(178, 'G051', 'Sulit bernafas'),
(179, 'G052', 'Sulit mengeluarkan urin'),
(180, 'G053', 'Terasa ada yang mengeras pada ambing'),
(181, 'G054', 'Terasa panas'),
(182, 'G055', 'Terdapat gumpalan pada tubuh'),
(183, 'G056', 'Terjadi ketimpangan (kepincangan) pada kaki'),
(185, 'G058', 'Terlihat pucat (anemia)'),
(186, 'G059', 'Terlihat stress'),
(187, 'G060', 'Terlihat tidak tenang (gelisah)'),
(188, 'G061', 'Ternak mengalami batuk'),
(189, 'G062', 'Ternak menggaruk perut'),
(190, 'G063', 'Ternak terlihat berbaring dan meragang mencoba mengeluarkan urin'),
(191, 'G064', 'Ternak terlihat kurus'),
(192, 'G065', 'Ternak terlihat lemah'),
(193, 'G066', 'Ternak terlihat lesu'),
(194, 'G067', 'Timbulnya lesi di sekitar wajah, kaki, ambing dan skrotum'),
(195, 'G068', 'Tinja keluar sedikit'),
(196, 'G069', 'Urin berwarna merah');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_diagnosis`
--

CREATE TABLE `hasil_diagnosis` (
  `id` int(11) NOT NULL,
  `konsultasi_id` int(11) NOT NULL,
  `penyakit_id` int(11) NOT NULL,
  `nilai_cf` decimal(10,6) NOT NULL,
  `persentase` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_diagnosis`
--

INSERT INTO `hasil_diagnosis` (`id`, `konsultasi_id`, `penyakit_id`, `nilai_cf`, `persentase`) VALUES
(1, 1, 1, 0.000000, 0.00),
(2, 1, 10, 0.558000, 55.80),
(3, 1, 11, 0.516000, 51.60),
(4, 1, 12, 0.132000, 13.20),
(5, 1, 13, 0.344000, 34.40),
(6, 1, 14, 0.000000, 0.00),
(7, 1, 2, 0.000000, 0.00),
(8, 1, 3, 0.000000, 0.00),
(9, 1, 4, 0.000000, 0.00),
(10, 1, 5, 0.000000, 0.00),
(11, 1, 6, 0.000000, 0.00),
(12, 1, 7, 0.000000, 0.00),
(13, 1, 8, 0.000000, 0.00),
(14, 1, 9, 0.000000, 0.00),
(15, 2, 1, 0.000000, 0.00),
(16, 2, 10, 0.962400, 96.24),
(17, 2, 11, 0.000000, 0.00),
(18, 2, 12, 0.000000, 0.00),
(19, 2, 13, 0.000000, 0.00),
(20, 2, 14, 0.000000, 0.00),
(21, 2, 2, 0.000000, 0.00),
(22, 2, 3, 0.000000, 0.00),
(23, 2, 4, 0.000000, 0.00),
(24, 2, 5, 0.000000, 0.00),
(25, 2, 6, 0.000000, 0.00),
(26, 2, 7, 0.000000, 0.00),
(27, 2, 8, 0.000000, 0.00),
(28, 2, 9, 0.000000, 0.00),
(29, 3, 1, 0.000000, 0.00),
(30, 3, 10, 0.000000, 0.00),
(31, 3, 11, 0.000000, 0.00),
(32, 3, 12, 0.879200, 87.92),
(33, 3, 13, 0.000000, 0.00),
(34, 3, 14, 0.000000, 0.00),
(35, 3, 2, 0.865862, 86.59),
(36, 3, 3, 0.000000, 0.00),
(37, 3, 4, 0.530000, 53.00),
(38, 3, 5, 0.999847, 99.98),
(39, 3, 6, 0.744000, 74.40),
(40, 3, 7, 0.660000, 66.00),
(41, 3, 8, 0.000000, 0.00),
(42, 3, 9, 0.730000, 73.00),
(43, 4, 1, 0.000000, 0.00),
(44, 4, 10, 0.558000, 55.80),
(45, 4, 11, 0.800000, 80.00),
(46, 4, 12, 0.000000, 0.00),
(47, 4, 13, 0.000000, 0.00),
(48, 4, 14, 0.000000, 0.00),
(49, 4, 2, 0.000000, 0.00),
(50, 4, 3, 0.000000, 0.00),
(51, 4, 4, 0.146000, 14.60),
(52, 4, 5, 0.688000, 68.80),
(53, 4, 6, 0.000000, 0.00),
(54, 4, 7, 0.000000, 0.00),
(55, 4, 8, 0.000000, 0.00),
(56, 4, 9, 0.516000, 51.60),
(57, 5, 1, 0.000000, 0.00),
(58, 5, 10, 0.000000, 0.00),
(59, 5, 11, 0.800000, 80.00),
(60, 5, 12, 0.000000, 0.00),
(61, 5, 13, 0.999536, 99.95),
(62, 5, 14, 0.000000, 0.00),
(63, 5, 2, 0.000000, 0.00),
(64, 5, 3, 0.000000, 0.00),
(65, 5, 4, 0.000000, 0.00),
(66, 5, 5, 0.000000, 0.00),
(67, 5, 6, 0.000000, 0.00),
(68, 5, 7, 0.000000, 0.00),
(69, 5, 8, 0.000000, 0.00),
(70, 5, 9, 0.000000, 0.00),
(71, 6, 1, 0.000000, 0.00),
(72, 6, 10, 0.000000, 0.00),
(73, 6, 11, 0.000000, 0.00),
(74, 6, 12, 0.679040, 67.90),
(75, 6, 13, 0.000000, 0.00),
(76, 6, 14, 0.000000, 0.00),
(77, 6, 2, 1.000000, 100.00),
(78, 6, 3, 0.000000, 0.00),
(79, 6, 4, 0.212000, 21.20),
(80, 6, 5, 0.870861, 87.09),
(81, 6, 6, 0.604800, 60.48),
(82, 6, 7, 0.264000, 26.40),
(83, 6, 8, 0.000000, 0.00),
(84, 6, 9, 0.292000, 29.20),
(85, 7, 1, 0.078000, 7.80),
(86, 7, 10, 0.000000, 0.00),
(87, 7, 11, 0.000000, 0.00),
(88, 7, 12, 0.679040, 67.90),
(89, 7, 13, 0.000000, 0.00),
(90, 7, 14, 0.000000, 0.00),
(91, 7, 2, 1.000000, 100.00),
(92, 7, 3, 0.000000, 0.00),
(93, 7, 4, 0.684800, 68.48),
(94, 7, 5, 0.870861, 87.09),
(95, 7, 6, 0.604800, 60.48),
(96, 7, 7, 0.264000, 26.40),
(97, 7, 8, 0.000000, 0.00),
(98, 7, 9, 0.292000, 29.20),
(99, 8, 1, 0.000000, 0.00),
(100, 8, 10, 0.000000, 0.00),
(101, 8, 11, 0.516000, 51.60),
(102, 8, 12, 0.000000, 0.00),
(103, 8, 13, 0.264000, 26.40),
(104, 8, 14, 0.000000, 0.00),
(105, 8, 2, 0.000000, 0.00),
(106, 8, 3, 0.000000, 0.00),
(107, 8, 4, 0.146000, 14.60),
(108, 8, 5, 0.000000, 0.00),
(109, 8, 6, 0.000000, 0.00),
(110, 8, 7, 0.000000, 0.00),
(111, 8, 8, 0.000000, 0.00),
(112, 8, 9, 0.360000, 36.00);

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id` int(11) NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id`, `nama_pengguna`, `tanggal`) VALUES
(1, 'Joko Bangun Tresno', '2026-12-17 15:33:13'),
(2, 'Widodo', '2026-12-17 15:38:58'),
(3, 'Istiyar', '2026-12-22 00:01:00'),
(4, 'hudan', '2026-12-22 08:42:25'),
(5, 'Maryam', '2026-12-22 09:23:59'),
(6, 'Amelia', '2026-12-22 10:44:17'),
(7, 'Amelia', '2026-12-22 10:45:13'),
(8, 'Widodo', '2026-12-22 11:00:31');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id` int(11) NOT NULL,
  `kode_penyakit` varchar(10) NOT NULL,
  `nama_penyakit` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `solusi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id`, `kode_penyakit`, `nama_penyakit`, `deskripsi`, `solusi`) VALUES
(1, 'P1', 'Brucellosis', 'Brucellosis merupakan penyakit infeksi bakteri yang dapat menyebabkan gangguan reproduksi pada kambing, terutama keguguran pada kambing betina.', 'Pisahkan kambing yang diduga terinfeksi, hindari kontak dengan hewan lain, jaga kebersihan kandang, dan segera hubungi dokter hewan untuk pemeriksaan serta penanganan.'),
(2, 'P2', 'Matitis', 'Mastitis merupakan peradangan pada ambing yang dapat menyebabkan pembengkakan, rasa panas, nyeri, dan perubahan kondisi air susu.', 'Jaga kebersihan kandang dan ambing, pisahkan kambing yang sakit bila diperlukan, serta konsultasikan pengobatan kepada dokter hewan.'),
(3, 'P3', 'Bisul (Lumpy Jaw)', 'Bisul atau Lumpy Jaw merupakan gangguan infeksi yang dapat ditandai dengan pembengkakan pada bagian rahang atau kelenjar di sekitarnya.', 'Periksakan kambing kepada dokter hewan untuk memastikan penyebab pembengkakan dan mendapatkan pengobatan yang sesuai.'),
(4, 'P4', 'Penyakit Kuku (Foot Rot)', 'Foot Rot merupakan penyakit pada kuku kambing yang dapat menyebabkan peradangan, luka, pembengkakan, dan kepincangan.', 'Jaga kandang tetap kering dan bersih, periksa kondisi kuku, serta minta dokter hewan memeriksa luka dan menentukan pengobatan.'),
(5, 'P5', 'Antraks', 'Antraks merupakan penyakit infeksi serius yang disebabkan oleh bakteri Bacillus anthracis dan dapat menular kepada manusia.', 'Segera hubungi dokter hewan atau petugas kesehatan hewan. Jangan menyembelih, membuka, memindahkan, atau mengonsumsi bangkai hewan yang diduga terkena antraks.'),
(6, 'P6', 'Pneumonia', 'Pneumonia merupakan peradangan pada paru-paru yang dapat menyebabkan batuk, keluarnya cairan dari hidung, demam, dan kesulitan bernapas.', 'Tempatkan kambing di lingkungan yang bersih dan memiliki ventilasi baik. Segera konsultasikan kepada dokter hewan, terutama jika kambing mengalami kesulitan bernapas.'),
(7, 'P7', 'Orf', 'Orf merupakan penyakit kulit menular yang umumnya ditandai dengan munculnya luka atau keropeng di sekitar bibir, mulut, wajah, dan bagian tubuh tertentu.', 'Pisahkan kambing yang terinfeksi, gunakan sarung tangan saat menangani luka, jaga kebersihan kandang, dan konsultasikan kepada dokter hewan.'),
(8, 'P8', 'Pink Eye', 'Pink Eye merupakan gangguan pada mata yang dapat menyebabkan mata berair, kemerahan, pembengkakan kelopak, dan kornea menjadi keruh.', 'Pisahkan kambing yang mengalami gangguan mata, kurangi paparan debu, jaga kebersihan kandang, dan minta dokter hewan memeriksa kondisi mata.'),
(9, 'P9', 'Scabies (Gudigan/Gatal)', 'Scabies merupakan penyakit kulit akibat tungau yang dapat menyebabkan rasa gatal, penebalan kulit, kerontokan bulu, dan penurunan produktivitas.', 'Pisahkan kambing yang terinfeksi, bersihkan kandang dan perlengkapannya, serta konsultasikan penggunaan obat antitungau kepada dokter hewan.'),
(10, 'P10', 'Kutu', 'Kutu merupakan parasit luar yang hidup pada tubuh kambing dan dapat menyebabkan gatal, kerontokan bulu, anemia, serta penurunan kondisi tubuh.', 'Bersihkan kandang dan perlengkapan ternak, periksa kambing lainnya, serta konsultasikan penggunaan obat pengendali kutu kepada dokter hewan.'),
(11, 'P11', 'Kembung', 'Kembung merupakan kondisi penumpukan gas berlebihan di dalam rumen yang dapat menyebabkan sisi kiri perut membesar dan kesulitan bernapas.', 'Kondisi ini dapat menjadi keadaan darurat. Segera hubungi dokter hewan, terutama jika perut membesar atau kambing mengalami kesulitan bernapas.'),
(12, 'P12', 'Diare', 'Diare merupakan gangguan pencernaan yang ditandai dengan perubahan konsistensi feses menjadi lebih cair dan dapat menyebabkan dehidrasi.', 'Pastikan kambing mendapatkan air bersih, jaga kebersihan kandang, dan segera konsultasikan kepada dokter hewan jika diare berlangsung atau kambing tampak lemah.'),
(13, 'P13', 'Keracunan', 'Keracunan merupakan kondisi akibat masuknya zat berbahaya ke dalam tubuh kambing yang dapat menimbulkan gangguan pencernaan, pernapasan, dan saraf.', 'Jauhkan kambing dari sumber yang diduga menyebabkan keracunan. Jangan memberikan obat atau ramuan sembarangan dan segera hubungi dokter hewan.'),
(14, 'P14', 'Kencing Batu', 'Kencing batu merupakan gangguan saluran kemih akibat terbentuknya endapan atau batu yang dapat menghambat pengeluaran urin.', 'Segera hubungi dokter hewan, khususnya jika kambing kesulitan atau tidak dapat mengeluarkan urin. Kondisi ini memerlukan pemeriksaan dan penanganan segera.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `aturan`
--
ALTER TABLE `aturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penyakit_id` (`penyakit_id`,`gejala_id`),
  ADD KEY `gejala_id` (`gejala_id`);

--
-- Indexes for table `detail_konsultasi`
--
ALTER TABLE `detail_konsultasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konsultasi_id` (`konsultasi_id`),
  ADD KEY `gejala_id` (`gejala_id`);

--
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_gejala` (`kode_gejala`);

--
-- Indexes for table `hasil_diagnosis`
--
ALTER TABLE `hasil_diagnosis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konsultasi_id` (`konsultasi_id`),
  ADD KEY `penyakit_id` (`penyakit_id`);

--
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_penyakit` (`kode_penyakit`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `aturan`
--
ALTER TABLE `aturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `detail_konsultasi`
--
ALTER TABLE `detail_konsultasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `gejala`
--
ALTER TABLE `gejala`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `hasil_diagnosis`
--
ALTER TABLE `hasil_diagnosis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `penyakit`
--
ALTER TABLE `penyakit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aturan`
--
ALTER TABLE `aturan`
  ADD CONSTRAINT `aturan_ibfk_1` FOREIGN KEY (`penyakit_id`) REFERENCES `penyakit` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aturan_ibfk_2` FOREIGN KEY (`gejala_id`) REFERENCES `gejala` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_konsultasi`
--
ALTER TABLE `detail_konsultasi`
  ADD CONSTRAINT `detail_konsultasi_ibfk_1` FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_konsultasi_ibfk_2` FOREIGN KEY (`gejala_id`) REFERENCES `gejala` (`id`);

--
-- Constraints for table `hasil_diagnosis`
--
ALTER TABLE `hasil_diagnosis`
  ADD CONSTRAINT `hasil_diagnosis_ibfk_1` FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_diagnosis_ibfk_2` FOREIGN KEY (`penyakit_id`) REFERENCES `penyakit` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
