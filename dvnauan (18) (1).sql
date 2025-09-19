-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 03, 2024 at 12:30 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dvnauan`
--

-- --------------------------------------------------------

--
-- Table structure for table `halls`
--

DROP TABLE IF EXISTS `halls`;
CREATE TABLE IF NOT EXISTS `halls` (
  `halls_id` int NOT NULL AUTO_INCREMENT,
  `halls_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `area` float NOT NULL,
  `capacity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `style` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`halls_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `halls`
--

INSERT INTO `halls` (`halls_id`, `halls_name`, `description`, `area`, `capacity`, `style`, `image`) VALUES
(1, 'Sảnh Romance', 'Sảnh Romance được thiết kế phong cách Châu Âu hiện đại với không gian ấm cúng, sang trọng.', 278.8, 'Bàn tròn: 180 khách, Cocktail: 200 khách, Lớp học: 160 khách, Rạp hát: 300 khách, Chữ U: 90 khách', 'Phong cách Châu Âu hiện đại', 'images/romance.jpg'),
(2, 'Sảnh Classic', 'Sảnh Classic Classic mang đến cho bạn không gian tiệc cưới sang trọng theo trường phái cổ điển với sự hoà quyện hoàn hảo của 2 nền văn hoá Á .', 416, 'Bàn tròn: 330 khách, Cocktail: 350 khách, Lớp học: 300 khách, Rạp hát: 450 khách, Chữ U: 190 khách', 'Hiện đại & Đẳng cấp', 'images/classic.jpg'),
(3, 'Sảnh Diamond', 'Sảnh Diamond rộng rãi với thiết kế hiện đại, đèn chùm pha lê và hệ thống ánh sáng đẳng cấp.', 320.5, 'Bàn tròn: 250 khách, Cocktail: 300 khách, Lớp học: 200 khách, Rạp hát: 400 khách, Chữ U: 120 khách', 'Hiện đại & Đẳng cấp', 'images/diamond.jpg'),
(4, 'Sảnh Galaxy', 'Sảnh Galaxy có diện tích rộng cùng nhiểu trang thiết bị hiện đại, sẽ hỗ trợ tối đa cho việc thiết kế không gian riêng theo ý riêng của bạn.\r\n\r\n', 576, 'Bàn tròn: 450 khách, Buffet: 300 khách, Lớp học: 400 khách, Rạp hát: 800 khách, Chữ U: 130 khách.', 'Sang trọng & Hiện đại', 'images/Galaxy.jpg'),
(5, 'Sảnh Royal', 'Chiêu đãi hơn 240 khách, Royal được thiết kế riêng mang phong cách hoàng gia, quý tộc, phù hợp cho các tiệc cưới phong cách nguy nga, tráng lệ.', 416, 'Bàn tròn: 250 khách, Buffet: 170 khách, Lớp học: 200 khách, Rạp hát: 500 khách, Chữ U: 100 khách. ', 'Hoàng gia & Qúy tộc', 'images/royal.png'),
(6, 'Sảnh Iris', 'Không gian tiệc ngoài trời thoáng đãng, tươi mát, rộng rãi, sức chứa khoảng 200 khách.', 300, 'Bàn tròn: 200 khách, Cocktail: 250 khách, Lớp học: 150 khách, Rạp hát: 350 khách, Chữ U: 100 khách', 'Thoáng mát & Đẳng cấp', 'images/ngoaitroi.jpg'),
(7, 'Sảnh Peony', 'Không gian tiệc ngoài trời, hồ bơi độc đáo, ấn tượng, xanh mát, đáp ứng nhu cầu của khách hàng một cách tốt nhất.', 170, 'Bàn tròn: 100 khách, cocktail: 150 khách, Lớp học: 50 khách, Rạp hát: 250 khách, Chữ U: 40 khách. ', 'Hồ bơi & Sang Trọng', 'images/hoboi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `menu_dishes`
--

DROP TABLE IF EXISTS `menu_dishes`;
CREATE TABLE IF NOT EXISTS `menu_dishes` (
  `menu_dish_id` int NOT NULL AUTO_INCREMENT,
  `menu_id` int NOT NULL,
  `sanpham_id` int NOT NULL,
  `soluong` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`menu_dish_id`),
  KEY `menu_id` (`menu_id`),
  KEY `sanpham_id` (`sanpham_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_dishes`
--

INSERT INTO `menu_dishes` (`menu_dish_id`, `menu_id`, `sanpham_id`, `soluong`) VALUES
(258, 79, 2, 1),
(257, 79, 1, 1),
(388, 104, 62, 1),
(361, 99, 56, 1),
(358, 98, 63, 1),
(357, 98, 60, 1),
(356, 98, 50, 1),
(355, 98, 4, 1),
(349, 100, 17, 1),
(360, 99, 15, 1),
(359, 99, 4, 1),
(354, 98, 1, 1),
(353, 100, 57, 1),
(387, 104, 59, 1),
(386, 104, 53, 1),
(378, 80, 65, 1),
(377, 80, 60, 1),
(376, 80, 54, 1),
(352, 100, 48, 1),
(351, 100, 44, 1),
(350, 100, 34, 1),
(193, 42, 5, 1),
(194, 43, 1, 1),
(195, 43, 2, 1),
(196, 44, 1, 1),
(197, 44, 2, 1),
(198, 53, 2, 1),
(199, 54, 5, 1),
(200, 55, 1, 1),
(201, 55, 2, 1),
(202, 56, 1, 1),
(203, 56, 2, 1),
(211, 63, 3, 1),
(210, 63, 2, 1),
(209, 63, 1, 1),
(212, 63, 4, 1),
(213, 63, 5, 1),
(214, 63, 6, 1),
(215, 64, 1, 1),
(216, 65, 1, 1),
(217, 65, 2, 1),
(218, 65, 3, 1),
(219, 66, 4, 1),
(220, 67, 5, 1),
(221, 67, 4, 1),
(222, 67, 3, 1),
(223, 68, 5, 1),
(224, 68, 4, 1),
(225, 68, 3, 1),
(226, 69, 5, 1),
(227, 70, 5, 1),
(228, 71, 1, 1),
(229, 71, 2, 1),
(230, 71, 3, 1),
(231, 71, 4, 1),
(232, 72, 4, 1),
(233, 72, 3, 1),
(234, 72, 2, 1),
(235, 72, 1, 1),
(375, 80, 37, 1),
(374, 80, 32, 1),
(383, 81, 62, 1),
(382, 81, 56, 1),
(381, 81, 52, 1),
(380, 81, 45, 1),
(379, 81, 18, 1),
(269, 82, 19, 1),
(270, 82, 40, 1),
(271, 82, 42, 1),
(272, 82, 51, 1),
(273, 82, 62, 1),
(274, 83, 35, 1),
(275, 83, 45, 1),
(276, 83, 49, 1),
(277, 83, 57, 1),
(278, 83, 62, 1),
(279, 84, 19, 1),
(280, 84, 33, 1),
(281, 84, 46, 1),
(282, 84, 54, 1),
(283, 84, 67, 1),
(284, 85, 2, 1),
(285, 85, 16, 1),
(286, 85, 18, 1),
(287, 85, 56, 1),
(288, 85, 63, 1),
(289, 86, 26, 1),
(290, 86, 39, 1),
(291, 86, 44, 1),
(292, 86, 52, 1),
(293, 86, 63, 1),
(294, 87, 17, 1),
(295, 87, 26, 1),
(296, 87, 32, 1),
(297, 87, 60, 1),
(298, 87, 64, 1),
(299, 88, 1, 1),
(300, 88, 17, 1),
(301, 88, 39, 1),
(302, 88, 60, 1),
(303, 88, 62, 1),
(304, 89, 19, 1),
(305, 89, 40, 1),
(306, 89, 48, 1),
(307, 89, 54, 1),
(308, 89, 64, 1),
(309, 90, 32, 1),
(310, 90, 33, 1),
(311, 90, 45, 1),
(312, 90, 50, 1),
(313, 90, 53, 1),
(393, 91, 63, 1),
(392, 91, 61, 1),
(391, 91, 48, 1),
(390, 91, 45, 1),
(389, 91, 34, 1),
(319, 92, 31, 1),
(320, 92, 37, 1),
(321, 92, 38, 1),
(322, 92, 53, 1),
(323, 92, 66, 1),
(398, 93, 64, 1),
(397, 93, 61, 1),
(396, 93, 45, 1),
(395, 93, 42, 1),
(394, 93, 30, 1),
(362, 99, 62, 1),
(363, 99, 63, 1),
(385, 104, 41, 1),
(384, 104, 39, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `service_id` int NOT NULL,
  `hall_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `guest_count` int NOT NULL,
  `order_date` datetime NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `tinhtrang` int NOT NULL DEFAULT '0',
  `mahang` varchar(255) NOT NULL,
  `ngay_duyet` datetime DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`order_id`),
  KEY `fk_user` (`user_id`),
  KEY `fk_menu` (`menu_id`),
  KEY `fk_service_new` (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `service_id`, `hall_id`, `menu_id`, `guest_count`, `order_date`, `total_price`, `notes`, `created_at`, `tinhtrang`, `mahang`, `ngay_duyet`) VALUES
(80, 11, 5, 0, 64, 2, '2024-11-08 19:12:00', 999998.00, '', '2024-11-20 12:12:18', 0, '712', NULL),
(81, 11, 1, 0, 40, 2, '2024-11-21 19:24:00', 2439998.00, 'cc', '2024-11-20 12:24:22', 0, '628', NULL),
(82, 11, 1, 0, 36, 4, '2024-11-13 19:38:00', 4879996.00, 'má em', '2024-11-20 12:39:06', 0, '527', NULL),
(83, 11, 1, 0, 36, 5, '2024-11-08 19:39:00', 6099995.00, '', '2024-11-20 12:39:53', 0, '898', NULL),
(84, 11, 1, 0, 38, 3, '2024-11-15 19:39:00', 699000.00, '', '2024-11-20 12:40:06', 0, '673', NULL),
(85, 11, 1, 0, 36, 100, '2024-11-07 20:02:00', 99999999.99, 'như nào', '2024-11-20 13:02:14', 0, '519', NULL),
(86, 11, 1, 0, 40, 1, '2024-11-15 20:05:00', 1219999.00, '', '2024-11-20 13:05:29', 0, '542', NULL),
(87, 11, 1, 0, 40, 2, '2024-11-08 20:07:00', 2439998.00, 'nguyên', '2024-11-20 13:07:16', 0, '634', NULL),
(88, 11, 1, 0, 35, 3, '2024-11-07 20:11:00', 3359997.00, 'soobinngao', '2024-11-20 13:11:37', 0, '271', NULL),
(89, 11, 1, 0, 40, 2, '2024-11-14 20:21:00', 2439998.00, 'sssa', '2024-11-20 13:21:40', 0, '493', NULL),
(90, 11, 1, 0, 36, 2, '2024-11-20 23:21:00', 2439998.00, '', '2024-11-20 13:21:58', 0, '979', NULL),
(91, 11, 1, 0, 35, 100, '2024-11-08 20:22:00', 99999999.99, 'đại bi', '2024-11-20 13:22:28', 0, '525', NULL),
(92, 11, 1, 0, 37, 1, '2024-11-06 21:17:00', 233000.00, 'cc', '2024-11-20 14:17:08', 0, '794', NULL),
(93, 11, 1, 0, 65, 3, '2024-11-20 23:28:00', 3359997.00, 'mày hành tao', '2024-11-20 14:28:15', 1, '709', NULL),
(94, 16, 1, 0, 66, 1, '2024-10-31 08:50:00', 100000.00, 'chaobuoi sang', '2024-11-30 01:51:11', 0, '619', NULL),
(95, 16, 1, 1, 40, 2, '2024-11-01 09:27:00', 2439998.00, 'và thế là hết', '2024-11-30 02:48:07', 4, '126', NULL),
(96, 16, 1, 5, 71, 10, '2024-11-30 18:00:00', 12199990.00, '', '2024-11-30 08:22:42', 2, '710', NULL),
(97, 16, 1, 3, 36, 20, '2024-12-01 18:00:00', 24399980.00, '', '2024-12-01 00:55:30', 2, '703', NULL),
(98, 16, 1, 4, 36, 20, '2024-12-01 18:00:00', 24399980.00, '', '2024-12-01 12:57:52', 1, '338', '2024-12-01 13:20:30'),
(99, 16, 1, 7, 36, 10, '2025-01-16 20:26:00', 12199990.00, '', '2024-12-01 13:26:43', 0, '592', '0000-00-00 00:00:00'),
(100, 16, 1, 7, 72, 35, '2024-12-10 17:00:00', 42699965.00, '', '2024-12-01 13:45:52', 2, '967', '2024-12-01 13:46:12'),
(101, 16, 2, 7, 79, 2, '2024-12-04 20:01:00', 1999998.00, 'mmm', '2024-12-02 13:02:10', 0, '747', '0000-00-00 00:00:00'),
(102, 16, 6, 7, 91, 10, '2024-12-07 17:40:00', 13800000.00, 'hoàn thành', '2024-12-02 16:40:46', 2, '266', '2024-12-02 16:41:21');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_item_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `sanpham_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_item_id`),
  KEY `order_id` (`order_id`),
  KEY `sanpham_id` (`sanpham_id`),
  KEY `menu_id` (`menu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `sanpham_id`, `menu_id`, `quantity`, `created_at`) VALUES
(1, 53, 4, 0, 1, '2024-11-20 01:26:20'),
(2, 53, 3, 0, 1, '2024-11-20 01:26:20'),
(3, 53, 2, 0, 1, '2024-11-20 01:26:20'),
(4, 53, 1, 0, 1, '2024-11-20 01:26:20'),
(5, 54, 4, 40, 1, '2024-11-20 01:33:17'),
(6, 54, 3, 40, 1, '2024-11-20 01:33:17'),
(7, 54, 2, 40, 1, '2024-11-20 01:33:17'),
(8, 54, 1, 40, 1, '2024-11-20 01:33:17'),
(9, 55, 1, 0, 1, '2024-11-20 01:36:48'),
(10, 55, 4, 0, 1, '2024-11-20 01:36:48'),
(11, 55, 3, 0, 1, '2024-11-20 01:36:48'),
(12, 55, 2, 0, 1, '2024-11-20 01:36:48'),
(13, 56, 5, 42, 1, '2024-11-20 02:09:47'),
(14, 57, 1, 43, 1, '2024-11-20 02:11:20'),
(15, 57, 2, 43, 1, '2024-11-20 02:11:20'),
(16, 58, 1, 44, 1, '2024-11-20 07:52:39'),
(17, 58, 2, 44, 1, '2024-11-20 07:52:39'),
(18, 59, 1, 44, 1, '2024-11-20 07:55:18'),
(19, 59, 2, 44, 1, '2024-11-20 07:55:18'),
(20, 60, 2, 41, 1, '2024-11-20 07:58:45'),
(21, 60, 1, 41, 1, '2024-11-20 07:58:45'),
(22, 60, 4, 41, 1, '2024-11-20 07:58:45'),
(23, 60, 3, 41, 1, '2024-11-20 07:58:45'),
(24, 60, 6, 41, 1, '2024-11-20 07:58:45'),
(25, 60, 5, 41, 1, '2024-11-20 07:58:45'),
(26, 61, 1, 45, 1, '2024-11-20 08:22:28'),
(27, 61, 2, 45, 1, '2024-11-20 08:22:28'),
(28, 62, 1, 46, 1, '2024-11-20 08:34:08'),
(29, 62, 2, 46, 1, '2024-11-20 08:34:08'),
(30, 63, 5, 47, 1, '2024-11-20 08:41:00'),
(31, 64, 1, 48, 1, '2024-11-20 08:53:29'),
(32, 64, 2, 48, 1, '2024-11-20 08:53:29'),
(33, 64, 3, 48, 1, '2024-11-20 08:53:29'),
(34, 65, 6, 49, 1, '2024-11-20 08:57:03'),
(35, 66, 1, 50, 1, '2024-11-20 09:02:25'),
(36, 67, 1, 51, 1, '2024-11-20 09:07:44'),
(37, 68, 3, 52, 1, '2024-11-20 09:08:03'),
(38, 69, 2, 53, 1, '2024-11-20 09:12:47'),
(39, 70, 5, 54, 1, '2024-11-20 09:13:05'),
(40, 71, 1, 55, 1, '2024-11-20 09:13:35'),
(41, 71, 2, 55, 1, '2024-11-20 09:13:35'),
(42, 72, 1, 56, 1, '2024-11-20 09:13:46'),
(43, 72, 2, 56, 1, '2024-11-20 09:13:46'),
(44, 73, 1, 57, 1, '2024-11-20 09:20:14'),
(45, 73, 2, 57, 1, '2024-11-20 09:20:14'),
(46, 73, 3, 57, 1, '2024-11-20 09:20:14'),
(47, 73, 4, 57, 1, '2024-11-20 09:20:14'),
(48, 73, 5, 57, 1, '2024-11-20 09:20:14'),
(49, 73, 6, 57, 1, '2024-11-20 09:20:14'),
(50, 74, 1, 58, 1, '2024-11-20 09:57:14'),
(51, 74, 2, 58, 1, '2024-11-20 09:57:14'),
(52, 74, 3, 58, 1, '2024-11-20 09:57:14'),
(53, 74, 4, 58, 1, '2024-11-20 09:57:14'),
(54, 74, 5, 58, 1, '2024-11-20 09:57:14'),
(55, 74, 6, 58, 1, '2024-11-20 09:57:14'),
(56, 75, 1, 59, 1, '2024-11-20 11:39:56'),
(57, 75, 2, 59, 1, '2024-11-20 11:39:56'),
(58, 75, 3, 59, 1, '2024-11-20 11:39:56'),
(59, 75, 4, 59, 1, '2024-11-20 11:39:56'),
(60, 75, 5, 59, 1, '2024-11-20 11:39:56'),
(61, 75, 6, 59, 1, '2024-11-20 11:39:56'),
(62, 76, 1, 60, 1, '2024-11-20 11:41:25'),
(63, 76, 2, 60, 1, '2024-11-20 11:41:25'),
(64, 76, 3, 60, 1, '2024-11-20 11:41:25'),
(65, 77, 4, 61, 1, '2024-11-20 11:45:21'),
(66, 78, 4, 62, 1, '2024-11-20 11:48:07'),
(67, 79, 1, 63, 1, '2024-11-20 12:03:50'),
(68, 79, 2, 63, 1, '2024-11-20 12:03:50'),
(69, 79, 3, 63, 1, '2024-11-20 12:03:50'),
(70, 79, 4, 63, 1, '2024-11-20 12:03:50'),
(71, 79, 5, 63, 1, '2024-11-20 12:03:50'),
(72, 79, 6, 63, 1, '2024-11-20 12:03:50'),
(73, 80, 1, 64, 1, '2024-11-20 12:12:18'),
(74, 81, 4, 40, 1, '2024-11-20 12:24:22'),
(75, 81, 3, 40, 1, '2024-11-20 12:24:22'),
(76, 81, 2, 40, 1, '2024-11-20 12:24:22'),
(77, 81, 1, 40, 1, '2024-11-20 12:24:22'),
(78, 82, 1, 36, 1, '2024-11-20 12:39:06'),
(79, 82, 4, 36, 1, '2024-11-20 12:39:06'),
(80, 82, 3, 36, 1, '2024-11-20 12:39:06'),
(81, 82, 2, 36, 1, '2024-11-20 12:39:06'),
(82, 82, 2, 36, 1, '2024-11-20 12:39:06'),
(83, 83, 1, 36, 1, '2024-11-20 12:39:53'),
(84, 83, 4, 36, 1, '2024-11-20 12:39:53'),
(85, 83, 3, 36, 1, '2024-11-20 12:39:53'),
(86, 83, 2, 36, 1, '2024-11-20 12:39:53'),
(87, 84, 6, 38, 1, '2024-11-20 12:40:06'),
(88, 84, 5, 38, 1, '2024-11-20 12:40:06'),
(89, 84, 4, 38, 1, '2024-11-20 12:40:06'),
(90, 84, 3, 38, 1, '2024-11-20 12:40:06'),
(91, 85, 1, 36, 1, '2024-11-20 13:02:14'),
(92, 85, 4, 36, 1, '2024-11-20 13:02:14'),
(93, 85, 3, 36, 1, '2024-11-20 13:02:14'),
(94, 85, 2, 36, 1, '2024-11-20 13:02:14'),
(95, 86, 4, 40, 1, '2024-11-20 13:05:29'),
(96, 86, 3, 40, 1, '2024-11-20 13:05:29'),
(97, 86, 2, 40, 1, '2024-11-20 13:05:29'),
(98, 86, 1, 40, 1, '2024-11-20 13:05:29'),
(99, 87, 4, 40, 1, '2024-11-20 13:07:16'),
(100, 87, 3, 40, 1, '2024-11-20 13:07:16'),
(101, 87, 2, 40, 1, '2024-11-20 13:07:16'),
(102, 87, 1, 40, 1, '2024-11-20 13:07:16'),
(103, 88, 3, 35, 1, '2024-11-20 13:11:37'),
(104, 88, 2, 35, 1, '2024-11-20 13:11:37'),
(105, 88, 1, 35, 1, '2024-11-20 13:11:37'),
(106, 89, 4, 40, 1, '2024-11-20 13:21:40'),
(107, 89, 3, 40, 1, '2024-11-20 13:21:40'),
(108, 89, 2, 40, 1, '2024-11-20 13:21:40'),
(109, 89, 1, 40, 1, '2024-11-20 13:21:40'),
(110, 90, 1, 36, 1, '2024-11-20 13:21:58'),
(111, 90, 4, 36, 1, '2024-11-20 13:21:58'),
(112, 90, 3, 36, 1, '2024-11-20 13:21:58'),
(113, 90, 2, 36, 1, '2024-11-20 13:21:58'),
(114, 91, 3, 35, 1, '2024-11-20 13:22:28'),
(115, 91, 2, 35, 1, '2024-11-20 13:22:28'),
(116, 91, 1, 35, 1, '2024-11-20 13:22:28'),
(117, 92, 6, 37, 1, '2024-11-20 14:17:08'),
(118, 92, 5, 37, 1, '2024-11-20 14:17:08'),
(119, 92, 4, 37, 1, '2024-11-20 14:17:08'),
(120, 92, 3, 37, 1, '2024-11-20 14:17:08'),
(121, 93, 1, 65, 1, '2024-11-20 14:28:15'),
(122, 93, 2, 65, 1, '2024-11-20 14:28:15'),
(123, 93, 3, 65, 1, '2024-11-20 14:28:15'),
(124, 94, 4, 66, 1, '2024-11-30 01:51:11'),
(125, 95, 4, 40, 1, '2024-11-30 02:48:07'),
(126, 95, 3, 40, 1, '2024-11-30 02:48:07'),
(127, 95, 2, 40, 1, '2024-11-30 02:48:07'),
(128, 95, 1, 40, 1, '2024-11-30 02:48:07'),
(129, 96, 1, 71, 1, '2024-11-30 08:22:42'),
(130, 96, 2, 71, 1, '2024-11-30 08:22:42'),
(131, 96, 3, 71, 1, '2024-11-30 08:22:42'),
(132, 96, 4, 71, 1, '2024-11-30 08:22:42'),
(133, 97, 1, 36, 1, '2024-12-01 00:55:30'),
(134, 97, 4, 36, 1, '2024-12-01 00:55:30'),
(135, 97, 3, 36, 1, '2024-12-01 00:55:30'),
(136, 97, 2, 36, 1, '2024-12-01 00:55:30'),
(137, 98, 1, 36, 1, '2024-12-01 12:57:52'),
(138, 98, 4, 36, 1, '2024-12-01 12:57:52'),
(139, 98, 3, 36, 1, '2024-12-01 12:57:52'),
(140, 98, 2, 36, 1, '2024-12-01 12:57:52'),
(141, 99, 1, 36, 1, '2024-12-01 13:26:43'),
(142, 99, 4, 36, 1, '2024-12-01 13:26:43'),
(143, 99, 3, 36, 1, '2024-12-01 13:26:43'),
(144, 99, 2, 36, 1, '2024-12-01 13:26:43'),
(145, 100, 4, 72, 1, '2024-12-01 13:45:52'),
(146, 100, 3, 72, 1, '2024-12-01 13:45:52'),
(147, 100, 2, 72, 1, '2024-12-01 13:45:52'),
(148, 100, 1, 72, 1, '2024-12-01 13:45:52'),
(149, 101, 1, 79, 1, '2024-12-02 13:02:10'),
(150, 101, 2, 79, 1, '2024-12-02 13:02:10'),
(151, 102, 63, 91, 1, '2024-12-02 16:40:46'),
(152, 102, 61, 91, 1, '2024-12-02 16:40:46'),
(153, 102, 48, 91, 1, '2024-12-02 16:40:46'),
(154, 102, 45, 91, 1, '2024-12-02 16:40:46'),
(155, 102, 34, 91, 1, '2024-12-02 16:40:46');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
CREATE TABLE IF NOT EXISTS `role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
)ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_danhmuc`
--

DROP TABLE IF EXISTS `tbl_danhmuc`;
CREATE TABLE IF NOT EXISTS `tbl_danhmuc` (
  `danhmuc_id` int NOT NULL AUTO_INCREMENT,
  `danhmuc_name` varchar(50) NOT NULL,
  PRIMARY KEY (`danhmuc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_danhmuc`
--

INSERT INTO `tbl_danhmuc` (`danhmuc_id`, `danhmuc_name`) VALUES
(1, 'Menu Bò'),
(3, 'Menu Cá'),
(2, 'Menu Gà'),
(23, 'Menu Mực'),
(24, 'Menu Heo'),
(25, 'Menu Lẩu'),
(26, 'Menu Gỏi'),
(27, 'Menu Tráng Miệng'),
(28, 'Menu Salad'),
(29, 'Menu Súp');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dichvu`
--

DROP TABLE IF EXISTS `tbl_dichvu`;
CREATE TABLE IF NOT EXISTS `tbl_dichvu` (
    `dichvu_id` int NOT NULL AUTO_INCREMENT,
    `dichvu_name` varchar(50) NOT NULL,
    `dichvu_mota` varchar(500) NOT NULL,
    `dichvu_img` varchar(255) NOT NULL,
    PRIMARY KEY (`dichvu_id`)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;


--
-- Dumping data for table `tbl_dichvu`
--

INSERT INTO `tbl_dichvu` (`dichvu_id`, `dichvu_name`, `dichvu_mota`, `dichvu_img`) VALUES
(1, 'TIỆC CƯỚI', 'Đội ngũ nhân viên dày dạn kinh nghiệm sẽ trang trí đám cưới của bạn một cách hoành tráng cùng với vô số món ăn ngon từ các đầu bếp hàng đầu.', 'tieccuoi.jpg'),
(2, 'TIỆC SINH NHẬT', 'Chúng tôi phục vụ tiệc sinh nhật cho trẻ em cũng như người lớn với các ý tưởng sáng tạo và đầy màu sắc.', 'sinhnhat1.png'),
(3, 'TIỆC THÔI NÔI', 'Chúng tôi phục vụ tiệc thôi nôi cho trẻ nhỏ với các hoạt động vui nhộn và món ăn hấp dẫn.', 'thoinoi.jpg'),
(4, 'TỔ CHỨC HỘI NGHỊ', 'Chúng tôi cung cấp dịch vụ tổ chức hội nghị với đầy đủ thiết bị và dịch vụ hỗ trợ.', 'hoinghi.jpg'),
(5, 'TIỆC KỸ NIỆM', 'Chúng tôi chuyên tổ chức tiệc cho doanh nghiệp, phù hợp với nhu cầu và phong cách của bạn.', 'kiniem.jpg'),
(6, 'TIỆC CHIÊU ĐÃI', 'Chúng tôi giúp bạn tổ chức lễ kỷ niệm ý nghĩa với những kỷ niệm đáng nhớ.', 'chieudai.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_donhang`
--

DROP TABLE IF EXISTS `tbl_donhang`;
CREATE TABLE IF NOT EXISTS `tbl_donhang` (
  `donhang_id` int NOT NULL,
  `sanpham_id` int NOT NULL,
  `khachhang_id` int NOT NULL,
  `tongtien` int NOT NULL,
  `mahang` varchar(50) NOT NULL,
  `ngaythang` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `tinhtrang` int NOT NULL DEFAULT '0',
  `huydon` int NOT NULL,
  PRIMARY KEY (`donhang_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_donhang`
--

INSERT INTO `tbl_donhang` (`donhang_id`, `sanpham_id`, `khachhang_id`, `tongtien`, `mahang`, `ngaythang`, `tinhtrang`, `huydon`) VALUES
(2, 2, 1, 111, '11', '2024-11-19 02:18:37', 0, 0),
(1, 4, 2, 100, '12', '2024-11-17 14:17:43', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_menu`
--

DROP TABLE IF EXISTS `tbl_menu`;
CREATE TABLE IF NOT EXISTS `tbl_menu` (
  `menu_id` int NOT NULL AUTO_INCREMENT,
  `menu_name` varchar(50) NOT NULL,
  `menu_mota` varchar(100) NOT NULL,
  `dichvu_id` int DEFAULT NULL,
  `is_temporary` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`menu_id`),
  KEY `fk_dichvu_menu` (`dichvu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_menu`
--

INSERT INTO `tbl_menu` (`menu_id`, `menu_name`, `menu_mota`, `dichvu_id`, `is_temporary`) VALUES
(100, 'Menu 1', '', 1, 0),
(98, 'Menu 2', '', 1, 0),
(99, 'Menu 3', '', 1, 0),
(65, 'Menu tự chọn', '', 1, 1),
(64, 'Menu tự chọn', '', 5, 1),
(63, 'Menu tự chọn', '', 5, 1),
(66, 'Menu tự chọn', '', 1, 1),
(67, 'Menu tự chọn', '', 1, 1),
(68, 'Menu tự chọn', '', 1, 1),
(69, 'Menu tự chọn', '', 1, 1),
(70, 'Menu tự chọn', '', 1, 1),
(71, 'Menu tự chọn', '', 1, 1),
(72, 'Menu tự chọn', '', 1, 1),
(79, 'Menu tự chọn', '', 2, 1),
(80, 'Menu 1', '', 2, 0),
(81, 'Menu 2', '', 2, 0),
(82, 'Menu 1', '', 3, 0),
(83, 'Menu 2', '', 3, 0),
(84, 'Menu 3', '', 3, 0),
(85, 'Menu 1', '', 4, 0),
(86, 'Menu 2', '', 4, 0),
(87, 'Menu 3', '', 4, 0),
(88, 'Menu 1', '', 5, 0),
(89, 'Menu 2', '', 5, 0),
(90, 'Menu 3', '', 5, 0),
(91, 'Menu 1', '', 6, 0),
(92, 'Menu 2', '', 6, 0),
(93, 'Menu 3', '', 6, 0),
(104, 'Menu 3', '', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sanpham`
--

DROP TABLE IF EXISTS `tbl_sanpham`;
CREATE TABLE IF NOT EXISTS `tbl_sanpham` (
  `sanpham_id` int NOT NULL AUTO_INCREMENT,
  `danhmuc_id` int NOT NULL,
  `sanpham_name` varchar(50) NOT NULL,
  `sanpham_image` varchar(50) NOT NULL,
  `sanpham_gia` varchar(100) NOT NULL,
  PRIMARY KEY (`sanpham_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sanpham`
--

INSERT INTO `tbl_sanpham` (`sanpham_id`, `danhmuc_id`, `sanpham_name`, `sanpham_image`, `sanpham_gia`) VALUES
(1, 1, 'Bò hầm tiêu đen', 'botieuden.jpg', '499999'),
(2, 1, 'Bò nhúng dấm', 'bonhungdamm.jpg', '500000'),
(3, 2, 'Gà nướng mật ong', 'gaamatong.jpg', '120000'),
(4, 2, 'Gà hấp lá chanh', 'galachanh.jpg', '100000'),
(17, 3, 'Cá lóc kho tộ', 'caloc.jpg', '150000'),
(15, 3, 'Cá hồi nướng sốt bơ ', 'cahoinuong.jpg', '200000'),
(16, 3, 'Cá chẽm nướng mật ong', 'cachemmatong.jpg', '250000'),
(18, 3, 'Cá basa nướng muối ớt', 'cabasa.jpg', '220000'),
(19, 3, 'Cá ngừ kho tộ', 'cangukho.jpg', '180000'),
(26, 1, 'Bò xào thập cẩm', 'boxaocam.jpg', '300000'),
(27, 1, 'Bò châu âu', 'bochauau.jpg', '350000'),
(28, 1, 'Bò sốt xả ớt', 'boxaot.jpg', '390000'),
(33, 23, 'Mực Hấp Rượu Vang', 'mucruou.jpeg', '400000'),
(30, 2, 'Gà quay bắc kinh', 'gabackinh.jpg', '280000'),
(31, 2, 'Gà xào nấm trufle', 'gaxaonam.jpg', '300000'),
(32, 2, 'Gà tần sâm', 'gasam.jpg', '350000'),
(34, 23, 'Mực Áp Chảo', 'mucapchaoo.jpg', '390000'),
(35, 23, 'Mực Chiên Xù', 'mucxu.jpg', '320000'),
(36, 23, 'Mực Xào Dứa Và Ớt', 'mucxaodua.jpg', '310000'),
(37, 23, 'Mực Nướng Sa Tế', 'mucnuong.jpg', '290000'),
(38, 24, 'Thịt Heo Kho Tàu', 'thitkhotau.jpg', '250000'),
(39, 24, 'Lợn Rừng Hấp Rượu', 'lonrunghap.jpg', '390000'),
(40, 24, 'Ba Chỉ Kho Tộ', 'bachikho.png', '260000'),
(41, 24, 'Ba Chỉ Quay Sả Ớt', 'bachiot.jpg', '280000'),
(42, 24, 'Sườn Heo Nướng BBQ', 'suonheonuong.jpg', '320000'),
(43, 25, 'Lẩu Thái', 'lauthai.jpg', '400000'),
(44, 25, 'Lẩu Hải Sản', 'lauhaisan.jpg', '450000'),
(45, 25, 'Lẩu Bò Nhúng Dấm', 'laubonhung.jpg', '500000'),
(46, 25, 'Lẩu Chanh Thái', 'lauchanh.jpg', '420000'),
(47, 25, 'Lẩu Nấm', 'launam.jpg', '390000'),
(48, 26, 'Gỏi Cuốn', 'goicuon.jpg', '150000'),
(49, 26, 'Gỏi Ngó Sen', 'ngosen.jpg', '210000'),
(50, 26, 'Gỏi Thái', 'goithai.jpg', '250000'),
(51, 26, 'Gỏi Đu Đủ Tôm Thịt', 'goitomthit.jpg', '250000'),
(52, 26, 'Gỏi Cà Tím', 'GOICATIM.jpg', '150000'),
(53, 27, 'Chè Ba Màu', '3MAU.jpg', '120000'),
(54, 27, 'Chè Sương Sáo', 'SUONGSAO.jpg', '100000'),
(55, 27, 'Bánh Flan', 'banhflan2.jpg', '100000'),
(56, 27, 'Kem Dừa', 'KEMDUA.jpg', '100000'),
(57, 27, 'Bánh Cam', 'BANH RAN.jpg', '110000'),
(58, 28, 'Salad Trái Cây', 'salad-trai-cay-sot-mayonnaise-13.jpg', '120000'),
(59, 28, 'Salad Rau Xanh', 'SALADRX.jpg', '110000'),
(60, 28, 'Salad Cá Hồi', 'salad-ca-hoi-916011.jpg', '220000'),
(61, 28, 'Salad Gà Xé', 'saladGX.jpg', '190000'),
(62, 28, 'Salad Bắp Cải', 'saladBC.jpg', '150000'),
(63, 29, 'Súp Nấm Hương', 'supnamhuong.jpg', '150000'),
(64, 29, 'Súp Cá Hồi', 'supcahoi.jpg', '150000'),
(65, 29, 'Súp Gà Nấu Mì', 'supga.jpg', '135000'),
(66, 29, 'Súp Cà Chua', 'cachua.jpg', '110000'),
(67, 29, 'Súp Miso', 'miso.jpg', '150000');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted` int DEFAULT '0',
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`) USING BTREE,
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `fullname`, `role_id`, `created_at`, `updated_at`, `deleted`, `phone`, `dob`, `gender`) VALUES
(11, 'admin', 'admin@example.com', '$2y$10$6Pi1uu2bwPLcU4vnu8kWS.gl6hnqcnU5TsOm0k0.3UL5GTsjqIWhC', 'Admin User', 1, '2024-11-03 05:16:45', '2024-11-20 15:39:15', 0, '0965063527', '2003-02-25', NULL),
(12, 'dai1', 'dailevo@gamil.com', '$2y$10$6djyFEzBxTFysmbI0nY21unBLPUNZS.nUxY5xUj4ed/f9waU9HVFa', NULL, NULL, '2024-11-03 05:59:37', '2024-11-03 05:59:37', 0, NULL, NULL, NULL),
(13, 'tri', 'tri123@gmai.com', '$2y$10$wsHbU9mQ74YxcIWS72CuS.kbi1GJUxMFIwOVWKzPcE30Ue3wDZ/cS', 'dang duc tri', NULL, '2024-11-03 13:16:41', '2024-11-03 13:36:08', 0, '00000000', '2222-02-02', 'male'),
(14, 'hiep', 'hoanghiep@gmail.com', '$2y$10$ANWV9m0feTLZloa7Y4JQt.r8PQovvi0PDe.jkQ5/BFLyAzMoS99wq', 'hoanghiep', NULL, '2024-11-03 14:09:03', '2024-11-03 14:22:58', 0, '00000', '2024-11-06', 'male'),
(15, 'trisu', 'tri1@gmail.com', '$2y$10$s7uaNdG0jknPfSF2vvtzaeVE8HK299B9wiLJZpNhuvCApZAQchKXm', 'dang duc tri', NULL, '2024-11-03 14:51:16', '2024-11-03 14:52:41', 0, '0376879420', '2003-01-20', 'male'),
(16, 'dai123', 'levodaio@gmail.com', '$2y$10$UMAF2VruFO0tzLnTbWpEtuQ9h5sD8wRy7wP1Niakkrd3H3OTUyuPO', 'levodai', NULL, '2024-11-16 13:18:32', '2024-11-30 14:05:06', 0, '0868275267', '2024-11-30', 'male');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_service_new` FOREIGN KEY (`service_id`) REFERENCES `tbl_dichvu` (`dichvu_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
