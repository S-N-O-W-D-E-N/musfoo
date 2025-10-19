-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2024 at 07:26 AM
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
-- Database: `musfoo`
--

-- --------------------------------------------------------

--
-- Table structure for table `barangays`
--

CREATE TABLE `barangays` (
  `barangay_id` int(11) NOT NULL,
  `barangay_name` text NOT NULL,
  `municipality_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangays`
--

INSERT INTO `barangays` (`barangay_id`, `barangay_name`, `municipality_id`) VALUES
(1, 'Alegria', 1),
(2, 'Bagong Buhay', 1),
(3, 'Bella', 1),
(4, 'Calades', 1),
(5, 'Concepcion', 1),
(6, 'Dawa-dawa', 1),
(7, 'Gulayon', 1),
(8, 'Ilisan', 1),
(9, 'Kapatagan', 1),
(10, 'Kauswagan', 1),
(11, 'Kawayan', 1),
(12, 'La Paz', 1),
(13, 'Lambuyogan', 1),
(14, 'Lapirawan', 1),
(15, 'Litayon', 1),
(16, 'Lutiman', 1),
(17, 'Milagrosa Baluno', 1),
(18, 'Naga-naga', 1),
(19, 'Pandan-pandan', 1),
(20, 'Payongan', 1),
(21, 'Poblacion', 1),
(22, 'Santa Maria', 1),
(23, 'Santo Niño', 1),
(24, 'Talaptap', 1),
(25, 'Tampalan', 1),
(26, 'Tandiong Muslim', 1),
(27, 'Timbang-timbang', 1),
(28, 'Agutayan', 2),
(29, 'Bagong Borbon', 2),
(30, 'Basalem', 2),
(31, 'Bawang', 2),
(32, 'Bliss', 2),
(33, 'Bulaan', 2),
(34, 'Compostela', 2),
(35, 'Danlugan', 2),
(36, 'Datu Panas', 2),
(37, 'Del Monte', 2),
(38, 'Guintuloan', 2),
(39, 'Guitom', 2),
(40, 'Guminta', 2),
(41, 'Labrador', 2),
(42, 'Lantawan', 2),
(43, 'Mabuhay', 2),
(44, 'Maganay', 2),
(45, 'Manlin', 2),
(46, 'Muyo', 2),
(47, 'Pamintayan', 2),
(48, 'Pling', 2),
(49, 'Poblacion', 2),
(50, 'Pulog', 2),
(51, 'San Jose', 2),
(52, 'Talairan', 2),
(53, 'Talamimi', 2),
(54, 'Villacastor (Galit)', 2),
(55, 'Balangao', 3),
(56, 'Butong', 3),
(57, 'Ditay', 3),
(58, 'Gaulan', 3),
(59, 'Goling', 3),
(60, 'Guinoman', 3),
(61, 'Kauswagan', 3),
(62, 'Lindang', 3),
(63, 'Lobing', 3),
(64, 'Luop', 3),
(65, 'Manangon', 3),
(66, 'Mejo', 3),
(67, 'Natan', 3),
(68, 'Paradise', 3),
(69, 'Pilar', 3),
(70, 'Poblacion (Diplahan)', 3),
(71, 'Sampoli A', 3),
(72, 'Sampoli B', 3),
(73, 'Santa Cruz', 3),
(74, 'Songcuya', 3),
(75, 'Tinongtongan', 3),
(76, 'Tuno', 3),
(77, 'Balugo', 4),
(78, 'Bolungisan', 4),
(79, 'Baluyan', 4),
(80, 'Cana-an', 4),
(81, 'Dumpoc', 4),
(82, 'Gandiangan', 4),
(83, 'Guintolan', 4),
(84, 'Israel (Balian Israel)', 4),
(85, 'Lower Baluran', 4),
(86, 'La Victoria', 4),
(87, 'Little Baguio', 4),
(88, 'Lumbog', 4),
(89, 'Lumpanac', 4),
(90, 'Mali Little Baguio', 4),
(91, 'Poblacion (Santa Fe)', 4),
(92, 'Pulawan (Mountain View)', 4),
(93, 'San Jose', 4),
(94, 'Santa Barbara', 4),
(95, 'Upper Baluran', 4),
(96, 'Bacalan', 5),
(97, 'Bangkerohan', 5),
(98, 'Buluan', 5),
(99, 'Caparan', 5),
(100, 'Domandan', 5),
(101, 'Don Andres', 5),
(102, 'Doña Josefa', 5),
(103, 'Guituan', 5),
(104, 'Ipil Heights', 5),
(105, 'Labe', 5),
(106, 'Logan', 5),
(107, 'Tirso Babiera (Lower Ipil Heights)', 5),
(108, 'Lower Taway', 5),
(109, 'Lumbia', 5),
(110, 'Maasin', 5),
(111, 'Magdaup', 5),
(112, 'Makilas', 5),
(113, 'Pangi', 5),
(114, 'Poblacion', 5),
(115, 'Sanito', 5),
(116, 'Suclema', 5),
(117, 'Taway', 5),
(118, 'Tenan', 5),
(119, 'Tiayon', 5),
(120, 'Timalang', 5),
(121, 'Tomitom', 5),
(122, 'Upper Pangi', 5),
(123, 'Veteran\'s Village', 5),
(124, 'Banker', 6),
(125, 'Bolo Battalion', 6),
(126, 'Buayan', 6),
(127, 'Cainglet', 6),
(128, 'Calapan', 6),
(129, 'Francisco L. Peña, Sr.', 6),
(130, 'Concepcion (Balungis)', 6),
(131, 'Diampak', 6),
(132, 'Dipala', 6),
(133, 'Gacbusan', 6),
(134, 'Goodyear', 6),
(135, 'Lacnapan', 6),
(136, 'Little Baguio', 6),
(137, 'Lumbayao', 6),
(138, 'Nazareth', 6),
(139, 'Palinta', 6),
(140, 'Peñaranda', 6),
(141, 'Poblacion', 6),
(142, 'Riverside', 6),
(143, 'Sanghanan', 6),
(144, 'Santa Cruz', 6),
(145, 'Sayao', 6),
(146, 'Shiolan', 6),
(147, 'Simbol', 6),
(148, 'Sininan', 6),
(149, 'Tamin', 6),
(150, 'Tampilisan', 6),
(151, 'Tigbangagan', 6),
(152, 'Timuay Danda (Mangahas)', 6),
(153, 'Abunda', 7),
(154, 'Bagong Silang (Tumalog)', 7),
(155, 'Bangkaw-bangkaw', 7),
(156, 'Caliran (Turko)', 7),
(157, 'Catipan', 7),
(158, 'Kauswagan', 7),
(159, 'Ligaya', 7),
(160, 'Looc-Barlac', 7),
(161, 'Malinao (Sagasa)', 7),
(162, 'Pamansaan', 7),
(163, 'Pinalim (San Roque)', 7),
(164, 'Poblacion (Mabuhay)', 7),
(165, 'Punawan', 7),
(166, 'Santo Niño (Tobi-an)', 7),
(167, 'Sawa', 7),
(168, 'Sioton', 7),
(169, 'Taguisian', 7),
(170, 'Tandu-Comot (Katipunan)', 7),
(171, 'Bacao', 8),
(172, 'Basakbawang', 8),
(173, 'Bontong', 8),
(174, 'Camanga', 8),
(175, 'Candiis', 8),
(176, 'Catituan', 8),
(177, 'Dansulao', 8),
(178, 'Del Pilar', 8),
(179, 'Guilawa', 8),
(180, 'Kigay', 8),
(181, 'La Dicha', 8),
(182, 'Lipacan', 8),
(183, 'Logpond', 8),
(184, 'Malongon', 8),
(185, 'Molom', 8),
(186, 'Mabini', 8),
(187, 'Overland', 8),
(188, 'Palalian', 8),
(189, 'Payag', 8),
(190, 'Poblacion', 8),
(191, 'Rebocon', 8),
(192, 'Aguinaldo', 9),
(193, 'Baga', 9),
(194, 'Baluno', 9),
(195, 'Bangkaw-bangkaw', 9),
(196, 'Cabong', 9),
(197, 'Crossing Santa Clara', 9),
(198, 'Gubawang', 9),
(199, 'Guintoloan', 9),
(200, 'Kaliantana', 9),
(201, 'La Paz', 9),
(202, 'Lower Sulitan', 9),
(203, 'Mamagon', 9),
(204, 'Marsolo', 9),
(205, 'Poblacion', 9),
(206, 'San Isidro', 9),
(207, 'Sandayong', 9),
(208, 'Santa Clara', 9),
(209, 'Sulo', 9),
(210, 'Tambanan', 9),
(211, 'Taytay Manubo', 9),
(212, 'Tilubog', 9),
(213, 'Tipan', 9),
(214, 'Upper Sulitan', 9),
(215, 'Bateria', 10),
(216, 'Calais', 10),
(217, 'Esperanza', 10),
(218, 'Fama', 10),
(219, 'Galas', 10),
(220, 'Gandaan', 10),
(221, 'Kahayagan', 10),
(222, 'Looc Sapi', 10),
(223, 'Matim', 10),
(224, 'Noque', 10),
(225, 'Pulo Laum', 10),
(226, 'Pulo Mabao', 10),
(227, 'San Isidro', 10),
(228, 'San Jose', 10),
(229, 'Santa Maria', 10),
(230, 'Solar (Poblacion)', 10),
(231, 'Tambanan', 10),
(232, 'Villacorte', 10),
(233, 'Villagonzalo', 10),
(234, 'Balian', 11),
(235, 'Balogo', 11),
(236, 'Balungisan', 11),
(237, 'Binangonan', 11),
(238, 'Bulacan', 11),
(239, 'Bulawan', 11),
(240, 'Calape', 11),
(241, 'Dalama', 11),
(242, 'Fatima (Silal)', 11),
(243, 'Guiwan', 11),
(244, 'Katipunan', 11),
(245, 'Kima', 11),
(246, 'Kulasian', 11),
(247, 'Kulisap', 11),
(248, 'La Fortuna', 11),
(249, 'Labatan', 11),
(250, 'Mayabo (Santa Maria)', 11),
(251, 'Minundas (Santo. Niño)', 11),
(252, 'Mountain View (Puluan)', 11),
(253, 'Nanan', 11),
(254, 'Poblacion (Payao)', 11),
(255, 'San Isidro', 11),
(256, 'San Roque', 11),
(257, 'San Vicente (Binangonan)', 11),
(258, 'Silal', 11),
(259, 'Sumilong', 11),
(260, 'Talaptap', 11),
(261, 'Upper Sumilong', 11),
(262, 'Ali Alsree', 12),
(263, 'Balansag', 12),
(264, 'Calula', 12),
(265, 'Casacon', 12),
(266, 'Don Perfecto', 12),
(267, 'Gango', 12),
(268, 'Katipunan', 12),
(269, 'Kulambugan', 12),
(270, 'Mabini', 12),
(271, 'Magsaysay', 12),
(272, 'Malubal', 12),
(273, 'New Antique', 12),
(274, 'New Sagay', 12),
(275, 'Palmera', 12),
(276, 'Pres. Roxas', 12),
(277, 'Remedios', 12),
(278, 'San Antonio', 12),
(279, 'San Fernandino', 12),
(280, 'San Jose', 12),
(281, 'Santo Rosario', 12),
(282, 'Siawang', 12),
(283, 'Silingan', 12),
(284, 'Surabay', 12),
(285, 'Taruc', 12),
(286, 'Tilasan', 12),
(287, 'Tupilac', 12),
(288, 'Bagongsilang', 13),
(289, 'Balagon', 13),
(290, 'Balingasan', 13),
(291, 'Balucanan', 13),
(292, 'Bataan (Dacanay)', 13),
(293, 'Batu', 13),
(294, 'Buyogan', 13),
(295, 'Camanga', 13),
(296, 'Coloran', 13),
(297, 'Kimos (Kima)', 13),
(298, 'Labasan', 13),
(299, 'Lagting', 13),
(300, 'Laih', 13),
(301, 'Logpond', 13),
(302, 'Magsaysay', 13),
(303, 'Mahayahay', 13),
(304, 'Maligaya', 13),
(305, 'Maniha', 13),
(306, 'Minsulao', 13),
(307, 'Mirangan', 13),
(308, 'Monching', 13),
(309, 'Paruk', 13),
(310, 'Poblacion', 13),
(311, 'Princesa Sumama', 13),
(312, 'Salinding', 13),
(313, 'San Isidro', 13),
(314, 'Sibuguey', 13),
(315, 'Siloh', 13),
(316, 'Villagracia', 13),
(317, 'Aurora', 14),
(318, 'Baganipay', 14),
(319, 'Bolingan', 14),
(320, 'Bualan', 14),
(321, 'Cawilan', 14),
(322, 'Florida', 14),
(323, 'Kasigpitan', 14),
(324, 'Laparay', 14),
(325, 'Mahayahay', 14),
(326, 'Moalboal', 14),
(327, 'Poblacion (Talusan)', 14),
(328, 'Sagay', 14),
(329, 'Samonte', 14),
(330, 'Tuburan', 14),
(331, 'Achasol', 15),
(332, 'Azusano', 15),
(333, 'Bangco', 15),
(334, 'Camanga', 15),
(335, 'Culasian', 15),
(336, 'Dalangin', 15),
(337, 'Dalangin Muslim', 15),
(338, 'Dalisay', 15),
(339, 'Gomotoc', 15),
(340, 'Imelda (Upper Camanga)', 15),
(341, 'Kipit', 15),
(342, 'Kitabog', 15),
(343, 'La Libertad', 15),
(344, 'Longilog', 15),
(345, 'Mabini', 15),
(346, 'Malagandis', 15),
(347, 'Mate', 15),
(348, 'Moalboal', 15),
(349, 'Namnama', 15),
(350, 'New Canaan', 15),
(351, 'Palomoc', 15),
(352, 'Poblacion (Titay)', 15),
(353, 'Poblacion Muslim', 15),
(354, 'Pulidan', 15),
(355, 'San Antonio', 15),
(356, 'San Isidro', 15),
(357, 'Santa Fe', 15),
(358, 'Supit', 15),
(359, 'Tugop', 15),
(360, 'Tugop Muslim', 15),
(361, 'Baluran', 16),
(362, 'Batungan', 16),
(363, 'Cayamcam', 16),
(364, 'Datu Tumanggong', 16),
(365, 'Gaycon', 16),
(366, 'Langon', 16),
(367, 'Libertad (Pob.)', 16),
(368, 'Linguisan', 16),
(369, 'Little Margos', 16),
(370, 'Loboc', 16),
(371, 'Looc-labuan', 16),
(372, 'Lower Tungawan', 16),
(373, 'Malungon', 16),
(374, 'Masao', 16),
(375, 'San Isidro', 16),
(376, 'San Pedro', 16),
(377, 'San Vicente', 16),
(378, 'Santo Niño', 16),
(379, 'Sisay', 16),
(380, 'Taglibas', 16),
(381, 'Tigbanuang', 16),
(382, 'Tigbucay', 16),
(383, 'Tigpalay', 16),
(384, 'Timbabauan', 16),
(385, 'Upper Tungawan', 16);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(63, 2, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `details`
--

CREATE TABLE `details` (
  `id` int(11) NOT NULL,
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `latitude` text NOT NULL,
  `longitude` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `details`
--

INSERT INTO `details` (`id`, `sales_id`, `product_id`, `quantity`, `latitude`, `longitude`, `status`) VALUES
(20, 51, 7, 1, '7.781060163892804', '122.58608892560007', 1),
(21, 51, 5, 3, '7.781060163892804', '122.58608892560007', 1),
(22, 52, 7, 1, '7.781060163892804', '122.58608892560007', 0),
(23, 52, 5, 3, '7.781060163892804', '122.58608892560007', 0);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `fullname` text NOT NULL,
  `email` text NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `municipalities`
--

CREATE TABLE `municipalities` (
  `municipality_id` int(11) NOT NULL,
  `municipality_name` text NOT NULL,
  `province_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `municipalities`
--

INSERT INTO `municipalities` (`municipality_id`, `municipality_name`, `province_id`) VALUES
(5, 'Ipil', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `new_user_id` int(11) NOT NULL DEFAULT 0,
  `owner_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL DEFAULT 0,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `new_user_id`, `owner_id`, `product_id`, `message`, `is_read`, `created_at`) VALUES
(77, 4, 21, 0, 0, 'A new user has registered', 0, '2024-11-05 02:48:30'),
(78, 9, 21, 0, 0, 'A new user has registered', 0, '2024-11-05 02:48:30'),
(79, 4, 22, 0, 0, 'A new user has registered', 0, '2024-11-05 02:53:49'),
(80, 9, 22, 0, 0, 'A new user has registered', 0, '2024-11-05 02:53:49');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` varchar(255) NOT NULL,
  `slug` text NOT NULL,
  `price` int(11) NOT NULL,
  `photo` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `counter` int(11) NOT NULL,
  `delete_flag` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `shop_id`, `name`, `description`, `slug`, `price`, `photo`, `status`, `counter`, `delete_flag`) VALUES
(5, 4, 'Fried Chicken', 'The best fried chicken in the world', 'fried chicken', 28, 'fried chicken.jpg', 1, 28, 0),
(7, 4, 'Lomi', 'Good for 3 persons', 'lomi', 100, 'lomi.jpg', 1, 2, 0),
(8, 4, 'Lumpia', '3pcs Veggie Lumpia', 'lumpia', 20, 'lumpia.jpg', 1, 3, 0),
(9, 4, 'Chicken Pastil', 'The best Chicken Pastil in  town', 'Chicken Pastil', 25, 'pastil2.jpg', 1, 25, 0),
(10, 4, 'Beef Pastil', 'The Best Beef pastil in town', 'Pastil', 30, 'pastil2.jpg', 1, 30, 0),
(11, 4, 'Batchoy', 'The best and tastiest Batchoy in Town', 'Batchoy', 10, 'batchoy2.jpg', 1, 10, 0);

-- --------------------------------------------------------

--
-- Table structure for table `provinces`
--

CREATE TABLE `provinces` (
  `province_id` int(11) NOT NULL,
  `province_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `provinces`
--

INSERT INTO `provinces` (`province_id`, `province_name`) VALUES
(1, 'Zamboanga Sibugay');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pay_id` text NOT NULL,
  `sales_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `pay_id`, `sales_date`) VALUES
(46, 2, 'pay_146QGpdj5FEWuErUZd9vCxWj', '2024-11-04'),
(47, 2, 'pay_exQCGyfk7GB5dXX4yzMqsUpe', '2024-11-04'),
(48, 2, 'pay_VyEXSCU9yg1RzM6ZDs6J7GT2', '2024-11-04'),
(49, 2, 'pay_zqjKV5G8obp77jZprNQZwcbr', '2024-11-04'),
(50, 2, 'pay_AvJg2H9hF5wMwZ4ivT7EsgaP', '2024-11-04'),
(51, 2, 'pay_3Hg6x2UsEopEaTBzPTxupou4', '2024-11-04'),
(52, 2, 'pay_3Hg6x2UsEopEaTBzPTxupou4', '2024-11-04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `type` int(11) NOT NULL,
  `firstname` text NOT NULL,
  `middlename` text NOT NULL,
  `lastname` text NOT NULL,
  `shopname` text NOT NULL,
  `shoplatitude` text NOT NULL,
  `shoplongitude` text NOT NULL,
  `address` text NOT NULL,
  `contact` text NOT NULL,
  `valid_id_type` int(11) NOT NULL,
  `valid_id` text NOT NULL,
  `profile` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `delete_flag` int(11) NOT NULL DEFAULT 0,
  `reset_code` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `type`, `firstname`, `middlename`, `lastname`, `shopname`, `shoplatitude`, `shoplongitude`, `address`, `contact`, `valid_id_type`, `valid_id`, `profile`, `status`, `delete_flag`, `reset_code`, `date_created`, `date_updated`) VALUES
(1, 'admin@admin.com', '$2y$10$LFuG9ljEv.VilgnnsabDUO42Rr2r5uJVvqkXBMrDhsJif/2Huqg1q', 3, 'Ilcyd', 'Phernan', 'Revantad', '', '', '', 'Purok 5, Santa Clara, Naga, Zamboanga Sibugay', '09539903167', 4, 'valid_id.jpg', 'profile.jpg', 1, 0, '', '2024-06-05 11:20:20', '2024-11-05 01:14:54'),
(2, 'ilcydrevs@gmail.com', '$2y$10$bLQChc7.C/5A5OfNeehE/OCPcV/VY8klne2oATzpI3iT3rlaaK8yG', 0, 'Ilcyd', 'Pulongbarit', 'Revantad', '', '', '', 'Santa Clara, Naga, Zamboanga Sibugay', '09539903167', 4, '59a28ff0054ed30001e4ebc9_Presentation.jpg', 'profile.jpg', 1, 0, 'XJklSt5n8RGoCFi', '2024-06-05 13:36:58', '2024-11-05 01:23:01'),
(4, 'gerald@gmail.com', '$2y$10$bLQChc7.C/5A5OfNeehE/OCPcV/VY8klne2oATzpI3iT3rlaaK8yG', 2, 'acky', '', 'dawana', 'Marazzi', '7.7878611', '122.5962778', '2, Ipil Heights, Ipil, Zamboanga Sibugay', '09810668754', 6, '59a28ff0054ed30001e4ebc9_Presentation.jpg', 'isolated-of-a-clean-green-blue-planet-recycl-vector-2875502.jpg', 1, 0, '', '2024-06-06 17:27:50', '2024-11-05 02:09:03'),
(7, 'ilcyd@gmail.com', '$2y$10$bLQChc7.C/5A5OfNeehE/OCPcV/VY8klne2oATzpI3iT3rlaaK8yG', 1, 'ilcyd', 'qwe', 'qwe', '', '', '', 'Purok 5, Santa Clara, Naga, Zamboanga Sibugay', '09539903167', 4, '59a28ff0054ed30001e4ebc9_Presentation.jpg', '429661684_397565062899511_5890054117614121500_n.jpg', 1, 0, '', '2024-06-08 16:41:59', '2024-11-05 01:15:18'),
(8, 'ilcydrevs1@gmail.com', '$2y$10$e94De.2.QehVxidqqI9oh.xq3qdZMEVxNXCIw1PaijR8K.D.AjcQ6', 0, 'ading', '', 'ading', '', '', '', 'Purok 5, Santa Clara, Naga, Zamboanga Sibugay', '09539903167', 4, 'R (1).jpg', 'R.jpg', 1, 0, '', '2024-06-10 08:56:16', '2024-06-10 08:56:37'),
(9, 'ipdvc2023@gmail.com', '$2y$10$1KfLZCfUX/AlTmJYbfxVxeZ6lWgVHHlOrChuR8/2VffYm18mux0wu', 2, 'Shynne', 'asdf', 'Tumapang', '', '', '', '', '', 1, 'asdf', 'STII LOGO.jpg', 1, 0, '', '2024-07-23 13:32:32', '2024-11-05 01:14:59'),
(10, 'yvonnefabillar3@gmail.com', '$2y$10$Ciu2KTUSFZ9tsHTlbSaZbuEFYczh0lU3H6yASzOmH9Itdx7Pkfwfy', 0, 'Yvonne', 'Polinar', 'Fabillar', '', '', '', 'Sea Side, Poblacion (Talusan), Talusan, Zamboanga Sibugay', '09352408285', 3, '59a28ff0054ed30001e4ebc9_Presentation.jpg', 'adjunct-professor.jpg', 1, 0, '', '2024-07-26 15:07:51', '2024-07-26 22:27:34'),
(11, 'rogenpahuwayan@gmail.com', '$2y$10$7oU/I9BwFL/jb2bAuqRmb.iAOHoq1UIye5npPYzsh6XPEWHEQ0HaG', 0, 'Rogen', 'Zamora', 'Pahuwayan', '', '', '', 'Star Apple, New Sagay, Roseller Lim, Zamboanga Sibugay', '09516564058', 11, 'angry-patient-man-hospital-room-lying-bed-pressing-nurse-call-button-feeling-nervous-upset-young-some-kind-56792950.webp', 'well-get-you-support-need-to-female-nurse-comforting-her-patient-252730454.webp', 0, 0, '', '2024-07-26 22:39:37', '0000-00-00 00:00:00'),
(12, 'jeamarianmalanog@gmail.com', '$2y$10$KzyEAgrR7YEZLq5Pspjs0uqQQbYRh8YNZ3TiNIHxM78ZB3IfnEh7G', 0, 'Jea Marian', 'Casuna', 'Malanog', '', '', '', '12, Solar (Poblacion), Olutanga, Zamboanga Sibugay', '09282879316', 4, '429673614_397563086233042_832431483192264704_n.jpg', '429661684_397565062899511_5890054117614121500_n.jpg', 1, 0, '', '2024-08-19 11:37:27', '2024-08-19 11:46:13'),
(13, 'jeamarianmalano94@gmail.com', '$2y$10$xqY/b1bVk3xto9CQ9MwDbexaS3.HtZX/I07kiBsknpVyLWp1N12mm', 0, 'Jea Marian', 'Casuna', 'Malanog', '', '', '', '2, San Isidro, Olutanga, Zamboanga Sibugay', '09282879316', 1, '59a28ff0054ed30001e4ebc9_Presentation.jpg', '429661684_397565062899511_5890054117614121500_n.jpg', 1, 0, '', '2024-08-19 11:44:34', '2024-10-24 16:32:41'),
(14, 'jeamarianmalanog94@gmail.com', '$2y$10$o0j34KiDVR6Dn6PIXtEg9uQk6EEAuodRjpd8J/S1IQ8HgkrjAngI2', 0, 'JEA MARIAN', 'CASUNA', 'MALANOG', '', '', '', '12, Solar (Poblacion), Olutanga, Zamboanga Sibugay', '09282879316', 1, 'STII LOGO.jpg', 'STII_LOGO-removebg.png', 0, 0, '', '2024-10-24 16:06:57', NULL),
(15, 'ellecayago@gmail.com', '$2y$10$.wG35OqHLo5C.Epnqe5hRuwCrVHqI2FZCbMnZOLkLSNjy2L4R9uDC', 0, 'Elle', 'Tubal', 'Cayago', '', '', '', 'Gumamela, Poblacion (Santa Fe), Imelda, Zamboanga Sibugay', '09709946945', 15, 'gold-fish-1.jpg', 'Elle.jpg', 1, 0, '', '2024-10-25 21:48:56', '2024-10-25 22:00:12'),
(16, 'reposarghe@gmail.com', '$2y$10$Z/fYDiFaz1oXhQDXLCGXbuxXJgcyfb3cWl1H7hCtnhITHOKn8VSjG', 0, 'Gerelyn ', '', 'Reposar', '', '', '', 'Bagong Silang, Veteran\'s Village, Ipil, Zamboanga Sibugay', '09162272727', 1, '6ec675bbe64667a31b44a91a451d2fb6.mp4', 'STII_LOGO-removebg.png', 1, 0, '', '2024-10-27 14:24:40', '2024-10-27 14:27:08'),
(17, 'ralfbryan@gmail.com', '$2y$10$6nb8kNC1YSIGzQyJ8SwXTODgreXQyuljncngB8yEwjTtdqVK1AL36', 0, 'Ralf Bryan', '', 'Quirante', '', '', '', ', Poblacion, Kabasalan, Zamboanga Sibugay', '09352408285', 5, '462640303_512446698282108_7785440599962949671_n.jpg', 'WIN_20240910_22_40_01_Pro.jpg', 1, 0, '', '2024-11-04 00:07:04', '2024-11-04 00:12:20'),
(18, 'roland@gmail.com', '$2y$10$rkIjunrDACpdHgsoRnfWvefXo0cNiP4vNh9XdUo/LsnXsdDB3DEYe', 0, 'roland', 'biazon', 'doroteo', '', '', '', ', Kauswagan, Diplahan, Zamboanga Sibugay', '09126032031', 4, 'STII LOGO.jpg', 'STII_LOGO-removebg.png', 1, 0, '', '2024-11-04 09:24:20', '2024-11-04 09:25:33'),
(19, 'raffida@gmail.com', '$2y$10$HDe6/mWFfgwAXzWM1aPnCeaRVPhUjHQhpFFIIdioH8W/PPo4NJ47W', 0, 'Raffida', '', 'Mocsin', '', '', '', ', Dalangin, Titay, Zamboanga Sibugay', '09352408284', 1, '462524590_8417230141695371_5939964675702007678_n.jpg', 'Elle.jpg', 1, 0, '', '2024-11-04 10:19:39', '2024-11-04 10:20:18'),
(20, 'veebc@gmail.com', '$2y$10$TnrTATmIAeAfe.5v0HpuxO7nAukI5nGpYT60ZXHrXvAi7dqof4r/O', 0, 'veebc', 'C', 'carills', '', '', '', 'Bayanihan, Poblacion, Ipil, Zamboanga Sibugay', '09319877861', 2, '462640303_512446698282108_7785440599962949671_n.jpg', 'adjunct-professor.jpg', 1, 0, '', '2024-11-04 15:33:56', '2024-11-04 15:36:12'),
(21, 'sdfasdf@gmail.com', '$2y$10$d6VQN4xib8arzhcoydWIgOiCMsef3GpD24YRZpVhYMPIUJRhtVQua', 2, 'sdfasdf', 'asdfasdf', 'asdfasdf', '', '7.781427', '122.584935', 'Purok 5, Santa Clara, Naga, Zamboanga Sibugay', '0909090909', 0, 'halal logo MUSFOO.png', '120618082_113301117206814_5072434702827282374_n.jpg', 0, 0, '', '2024-11-05 10:48:30', NULL),
(22, 'asdf@gmail.com', '$2y$10$/LDR4N2wCPuutAoo2PHMkOAK00dLQkhiOtvJfrNc2yTG8nTA36wuO', 1, 'asdfasdfasdf', 'asdfasdf', 'asdfasdf', '', '', '', 'asdf, Coloran, Siay, Zamboanga Sibugay', '12312312312', 13, 'background image for food ordering website.png', 'halal logo MUSFOO.png', 1, 0, '', '2024-11-05 10:53:49', '2024-11-05 11:04:45');

-- --------------------------------------------------------

--
-- Table structure for table `valid_id_type`
--

CREATE TABLE `valid_id_type` (
  `id` int(11) NOT NULL,
  `type` int(11) NOT NULL DEFAULT 1,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `valid_id_type`
--

INSERT INTO `valid_id_type` (`id`, `type`, `name`) VALUES
(1, 1, 'Philippine Passport from Department of Foreign Affairs'),
(2, 1, 'SSS ID or SSS UMID Card from Social Security System (SSS)'),
(3, 1, 'GSIS ID or GSIS UMID Card Government Service Insurance System (GSIS)'),
(4, 1, 'Driver\'s License from Land Transportation Office (LTO)'),
(5, 1, 'PRC ID from Professional Regulatory Commission (PRC)'),
(6, 1, 'OWWA ID Overseas Workers Welfare Administration (OWWA)'),
(7, 1, 'IDOLE Card from Department of Labor and Employment (IDOLE)'),
(8, 1, 'Voter\'s ID from Commission on Elections (COMELEC)'),
(9, 1, 'Voter\'s Certification from the Officer of Election with Dry Seal'),
(10, 1, 'Firearms License from Philippine National Police (PNP)'),
(11, 1, 'Senior Citizen ID from Local Government Unit (LGU)'),
(12, 1, 'Persons with Disabilities (PWD) ID from Local Government Unit (LGU)'),
(13, 1, 'NBI Clearance from National Bureau of Investigation (NBI)'),
(14, 1, 'Alien Certification of Registration or Immigrant Certificate of Registration'),
(15, 1, 'PhilHealth ID (digitized PVC)'),
(16, 1, 'Government Office and GOCC ID'),
(17, 1, 'Integrated Bar of the Philippines ID'),
(18, 1, 'School ID (for students) from the current School or University'),
(19, 1, 'Current Valid ePassport (For Renewal of ePassport)'),
(20, 2, 'TIN ID'),
(21, 2, 'Postal ID (issued 2015 onwards)'),
(22, 2, 'Barangay Certification'),
(23, 2, 'Government Service Insurance System (GSIS) e-Card'),
(24, 2, 'Seaman\'s Book'),
(25, 2, 'Certification from the National Council for the Welfare of Disabled Persons (NCWDP)'),
(26, 2, 'Department of Social Welfare and Development (DSWD) Certification'),
(27, 2, 'Company IDs issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC'),
(28, 2, 'Police Clearance'),
(29, 2, 'Barangay Clearance'),
(30, 2, 'Cedula or Community Tax Certificate'),
(31, 2, 'Government Service Record'),
(32, 2, 'Elementary or High School Form 137 for students'),
(33, 2, 'Transcript of Records from University or College'),
(34, 2, 'Land Title'),
(35, 2, 'PSA Marriage Contract'),
(36, 2, 'PSA Birth Certificate');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barangays`
--
ALTER TABLE `barangays`
  ADD PRIMARY KEY (`barangay_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `details`
--
ALTER TABLE `details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_id` (`sales_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `municipalities`
--
ALTER TABLE `municipalities`
  ADD PRIMARY KEY (`municipality_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `provinces`
--
ALTER TABLE `provinces`
  ADD PRIMARY KEY (`province_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `valid_id_type` (`valid_id_type`);

--
-- Indexes for table `valid_id_type`
--
ALTER TABLE `valid_id_type`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barangays`
--
ALTER TABLE `barangays`
  MODIFY `barangay_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=386;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `details`
--
ALTER TABLE `details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `municipalities`
--
ALTER TABLE `municipalities`
  MODIFY `municipality_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `provinces`
--
ALTER TABLE `provinces`
  MODIFY `province_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `valid_id_type`
--
ALTER TABLE `valid_id_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
