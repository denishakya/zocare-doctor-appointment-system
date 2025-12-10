-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2025 at 08:33 AM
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
-- Database: `zocare`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aemail` varchar(255) NOT NULL,
  `apassword` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aemail`, `apassword`) VALUES
('admin@zocare.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appoid` int(11) NOT NULL,
  `pid` int(10) DEFAULT NULL,
  `apponum` int(3) DEFAULT NULL,
  `scheduleid` int(10) DEFAULT NULL,
  `appodate` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appoid`, `pid`, `apponum`, `scheduleid`, `appodate`) VALUES
(1, 1, 1, 1, '2022-06-03'),
(2, 8, 1, 19, '2025-05-02'),
(3, 8, 1, 21, '2025-05-02'),
(4, 9, 2, 19, '2025-05-02'),
(5, 9, 1, 17, '2025-05-02'),
(6, 9, 1, 20, '2025-05-02'),
(7, 10, 1, 14, '2025-05-02'),
(8, 10, 1, 18, '2025-05-02'),
(9, 10, 1, 15, '2025-05-02'),
(10, 10, 1, 9, '2025-05-02'),
(11, 11, 2, 17, '2025-05-02'),
(12, 11, 1, 11, '2025-05-02'),
(13, 11, 2, 20, '2025-05-02'),
(14, 11, 1, 10, '2025-05-02'),
(15, 12, 2, 18, '2025-05-02'),
(16, 12, 2, 9, '2025-05-02'),
(17, 12, 2, 14, '2025-05-02'),
(18, 13, 3, 17, '2025-05-02'),
(19, 13, 3, 20, '2025-05-02'),
(20, 13, 2, 11, '2025-05-02'),
(21, 13, 3, 19, '2025-05-02'),
(22, 13, 4, 19, '2025-05-02'),
(23, 13, 2, 21, '2025-05-02'),
(24, 14, 1, 12, '2025-05-02'),
(25, 14, 2, 15, '2025-05-02'),
(26, 14, 3, 18, '2025-05-02'),
(27, 14, 3, 11, '2025-05-02'),
(28, 15, 3, 15, '2025-05-02'),
(29, 15, 5, 19, '2025-05-02'),
(30, 15, 3, 21, '2025-05-02'),
(31, 15, 2, 12, '2025-05-02'),
(32, 15, 3, 9, '2025-05-02'),
(33, 15, 4, 17, '2025-05-02'),
(34, 16, 4, 11, '2025-05-02'),
(35, 16, 3, 14, '2025-05-02'),
(36, 16, 1, 16, '2025-05-02'),
(37, 16, 4, 9, '2025-05-02'),
(38, 16, 4, 14, '2025-05-02'),
(39, 16, 4, 18, '2025-05-02'),
(40, 17, 5, 17, '2025-05-02'),
(41, 17, 5, 11, '2025-05-02'),
(42, 17, 3, 12, '2025-05-02'),
(43, 17, 4, 20, '2025-05-02'),
(44, 17, 5, 9, '2025-05-02'),
(45, 17, 5, 14, '2025-05-02'),
(46, 17, 2, 16, '2025-05-02'),
(47, 17, 5, 18, '2025-05-02'),
(48, 17, 2, 10, '2025-05-02'),
(49, 17, 4, 21, '2025-05-02'),
(50, 17, 6, 19, '2025-05-02'),
(51, 17, 4, 15, '2025-05-02'),
(52, 1, 6, 17, '2025-05-02'),
(53, 1, 6, 11, '2025-05-02'),
(54, 1, 4, 12, '2025-05-02'),
(131, 1, 5, 20, '2025-08-04'),
(133, 1, 7, 9, '2025-08-04'),
(57, 1, 6, 14, '2025-05-02'),
(132, 1, 4, 10, '2025-08-04'),
(67, 8, 2, 24, '2025-05-02'),
(68, 9, 2, 22, '2025-05-02'),
(69, 10, 2, 23, '2025-05-02'),
(70, 11, 3, 24, '2025-05-02'),
(71, 12, 3, 22, '2025-05-02'),
(72, 12, 3, 23, '2025-05-02'),
(73, 13, 4, 24, '2025-05-02'),
(74, 13, 4, 23, '2025-05-02'),
(75, 14, 5, 24, '2025-05-02'),
(76, 14, 4, 22, '2025-05-02'),
(77, 15, 5, 23, '2025-05-02'),
(79, 2, 4, 16, '2025-05-02'),
(80, 2, 7, 18, '2025-05-02'),
(81, 2, 4, 10, '2025-05-02'),
(82, 2, 8, 18, '2025-05-02'),
(83, 2, 8, 19, '2025-05-02'),
(84, 7, 5, 12, '2025-05-02'),
(85, 7, 7, 9, '2025-05-02'),
(86, 7, 7, 14, '2025-05-02'),
(87, 7, 5, 16, '2025-05-02'),
(88, 7, 6, 15, '2025-05-02'),
(89, 6, 7, 11, '2025-05-02'),
(90, 6, 6, 24, '2025-05-02'),
(91, 6, 9, 18, '2025-05-02'),
(92, 6, 9, 19, '2025-05-02'),
(93, 6, 6, 21, '2025-05-02'),
(94, 18, 7, 24, '2025-05-02'),
(95, 18, 10, 18, '2025-05-02'),
(96, 18, 7, 15, '2025-05-02'),
(97, 1, 1, 15, '2025-08-01'),
(98, 2, 1, 15, '2025-08-01'),
(99, 3, 2, 18, '2025-08-14'),
(100, 4, 1, 19, '2025-08-21'),
(101, 5, 3, 21, '2025-08-19'),
(102, 6, 2, 22, '2025-08-09'),
(103, 7, 1, 23, '2025-08-17'),
(104, 8, 2, 15, '2025-08-01'),
(105, 9, 3, 18, '2025-08-14'),
(106, 10, 2, 19, '2025-08-21'),
(107, 11, 1, 21, '2025-08-19'),
(108, 12, 3, 22, '2025-08-09'),
(109, 13, 1, 23, '2025-08-17'),
(110, 14, 2, 15, '2025-08-01'),
(111, 15, 1, 18, '2025-08-14'),
(112, 19, 1, 25, '2025-08-05'),
(113, 20, 1, 26, '2025-08-12'),
(114, 21, 1, 27, '2025-08-18'),
(115, 22, 2, 25, '2025-08-05'),
(116, 23, 1, 26, '2025-08-12'),
(117, 1, 8, 24, '2025-08-03'),
(130, 1, 6, 22, '2025-08-04'),
(119, 1, 3, 25, '2025-08-03');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_conflicts`
--

CREATE TABLE `appointment_conflicts` (
  `id` int(11) NOT NULL,
  `scheduleid` int(11) NOT NULL,
  `appoid` int(11) NOT NULL,
  `conflict_type` enum('time_overlap','double_booking','capacity_exceeded') NOT NULL,
  `resolved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointment_conflicts`
--

INSERT INTO `appointment_conflicts` (`id`, `scheduleid`, `appoid`, `conflict_type`, `resolved`, `created_at`) VALUES
(1, 22, 124, '', 1, '2025-08-03 08:13:58'),
(2, 22, 125, '', 1, '2025-08-03 08:14:24');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `docid` int(11) NOT NULL,
  `docemail` varchar(255) DEFAULT NULL,
  `docname` varchar(255) DEFAULT NULL,
  `docpassword` varchar(255) DEFAULT NULL,
  `docnic` varchar(15) DEFAULT NULL,
  `doctel` varchar(15) DEFAULT NULL,
  `specialties` int(2) DEFAULT NULL,
  `availability_status` enum('available','busy','offline') DEFAULT 'available',
  `avg_rating` decimal(3,2) DEFAULT 0.00,
  `total_ratings` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`docid`, `docemail`, `docname`, `docpassword`, `docnic`, `doctel`, `specialties`, `availability_status`, `avg_rating`, `total_ratings`) VALUES
(1, 'azay.s@zocare.com', 'Dr. Azay Shakya', 'Azay@123', '1225876548321', '9801000000', 1, 'available', 4.50, 12),
(2, 'aashish.s@zocare.com', 'Dr. Aashish Shrestha', 'Aashish@123', '1234567890123', '9801000001', 5, 'available', 3.83, 6),
(3, 'mira.a@zocare.com', 'Dr. Mira Adhikari', 'Mira@123', '9876543210123', '9801000002', 13, 'available', 4.45, 11),
(4, 'suman.t@zocare.com', 'Dr. Suman Thapa', 'Suman@123', '3214567890123', '9801000003', 1, 'available', 4.00, 8),
(5, 'rekha.r@zocare.com', 'Dr. Rekha Rana', 'Rekha@123', '6543210987654', '9801000004', 29, 'available', 4.44, 9),
(6, 'binod.kc@zocare.com', 'Dr. Binod KC', 'Binod@123	', '7890123456789', '9801000005', 35, 'available', 3.75, 8),
(7, 'prakash.g@zocare.com', 'Dr. Prakash Gautam	', 'Prakash@123', '1122334455667', '9801000006', 19, 'available', 4.14, 7),
(8, 'sabina.j@zocare.com', 'Dr. Sabina Joshi	', 'Sabina@123', '2233445566778', '9801000007', 11, 'available', 4.14, 7),
(9, 'roshan.k@zocare.com', 'Dr. Roshan Koirala	', 'Roshan@123', '3344556677889', '9801000008', 45, 'available', 4.00, 5),
(10, 'anita.l@zocare.com', 'Dr. Anita Lama', 'Anita@123', '4455667788990', '9801000009', 1, 'available', 4.00, 7),
(11, 'dipesh.r@zocare.com', 'Dr. Dipesh Raut', 'Dipesh@123', '5566778899001', '9801000010', 36, 'available', 4.00, 4),
(12, 'nischal.s@zocare.com', 'Dr. Nischal Sharma	', 'Nischal@123', '6677889900112', '9801000011', 5, 'available', 4.25, 8),
(13, 'kritika.b@zocare.com', 'Dr. Kritika Bista	', 'Kritika@123', '7788990011223', '9801000012', 13, 'available', 4.14, 7),
(14, 'manish.p@zocare.com', 'Dr. Manish Poudel	', 'Manish@123', '8899001122334', '9801000013', 6, 'available', 4.33, 9),
(15, 'sunita.m@zocare.com', 'Dr. Sunita Maharjan	', 'Sunita@123', '9900112233445', '9801000014', 29, 'available', 4.00, 5),
(16, 'rabin.t@zocare.com', 'Dr. Rabin Tamang	', 'Rabin@123', '1011121314151	', '9801000015', 35, 'available', 4.00, 6),
(17, 'rojina.k@zocare.com', 'Dr. Rojina Karki	', 'Rojina@123', '1213141516171', '9801000016', 19, 'available', 4.00, 6),
(18, 'milan.b@zocare.com', 'Dr. Milan Bhattarai	', 'Milan@123', '1415161718191', '9801000017', 1, 'available', 4.14, 7),
(19, 'aayusha.s@zocare.com', 'Dr. Aayusha Shrestha	', 'Aayusha@123', '1617181920212', '9801000018', 45, 'available', 4.58, 12),
(20, 'rajesh.c@zocare.com', 'Dr. Rajesh Chaulagain	', 'Rajesh@123', '1819202122232', '9801000019', 46, 'available', 4.00, 5),
(21, 'laxmi.n@zocare.com', 'Dr. Laxmi Neupane	', 'Laxmi@123', '2021222324252', '9801000020', 36, 'available', 4.44, 9),
(22, 'arjun.p@zocare.com', 'Dr. Arjun Pandey', 'Arjun@123', '9090909090909', '9801000021', 57, 'available', 4.00, 5),
(23, 'rekha.m@zocare.com', 'Dr. Rekha Maharjan', 'Rekha@123', '8181818181818', '9801000022', 60, 'available', 4.33, 6),
(24, 'suresh.b@zocare.com', 'Dr. Suresh Basnet', 'Suresh@123', '7272727272727', '9801000023', 59, 'available', 4.00, 7);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_rating`
--

CREATE TABLE `doctor_rating` (
  `id` int(11) NOT NULL,
  `docid` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctor_rating`
--

INSERT INTO `doctor_rating` (`id`, `docid`, `patient_id`, `rating`, `review`, `created_at`) VALUES
(1, 1, 1, 5, '', '2025-08-04 03:12:31'),
(2, 2, 1, 4, '', '2025-08-04 05:00:17'),
(3, 8, 1, 5, '', '2025-08-04 04:58:57'),
(4, 19, 1, 5, '', '2025-08-04 04:58:00'),
(5, 23, 1, 5, '', '2025-08-04 04:59:20'),
(6, 5, 1, 5, '', '2025-08-04 04:58:30'),
(7, 10, 1, 5, '', '2025-08-04 04:57:34'),
(8, 22, 1, 4, '', '2025-08-04 03:11:59'),
(9, 6, 1, 4, '', '2025-08-04 04:22:15'),
(10, 11, 1, 4, '', '2025-08-04 04:26:18'),
(11, 13, 1, 5, '', '2025-08-04 04:56:30'),
(12, 21, 1, 5, '', '2025-08-04 04:56:42'),
(13, 14, 1, 4, '', '2025-08-04 04:59:48'),
(14, 18, 1, 4, '', '2025-08-04 05:00:37'),
(15, 24, 1, 4, '', '2025-08-04 05:00:50'),
(16, 15, 1, 5, '', '2025-08-04 05:01:02'),
(17, 4, 1, 4, '', '2025-08-04 05:01:21'),
(18, 9, 1, 4, '', '2025-08-04 05:01:36'),
(19, 17, 1, 5, '', '2025-08-04 05:01:49'),
(20, 20, 1, 4, '', '2025-08-04 05:02:00'),
(21, 16, 1, 4, '', '2025-08-04 05:02:10'),
(22, 7, 1, 4, '', '2025-08-04 05:02:21'),
(23, 12, 1, 4, '', '2025-08-04 05:02:33'),
(24, 3, 1, 5, '', '2025-08-04 05:02:48'),
(25, 24, 3, 3, '', '2025-08-04 05:05:28'),
(26, 4, 3, 3, '', '2025-08-04 05:05:42'),
(27, 19, 3, 4, '', '2025-08-04 05:05:51'),
(28, 10, 3, 3, '', '2025-08-04 05:06:01'),
(29, 1, 3, 4, '', '2025-08-04 05:06:09'),
(30, 13, 3, 3, '', '2025-08-04 05:06:19'),
(31, 21, 3, 3, '', '2025-08-04 05:06:28'),
(32, 3, 3, 3, '', '2025-08-04 05:06:37'),
(33, 23, 3, 3, '', '2025-08-04 05:06:46'),
(34, 5, 3, 4, '', '2025-08-04 05:06:54'),
(35, 17, 3, 3, '', '2025-08-04 05:07:02'),
(36, 8, 3, 2, '', '2025-08-04 05:07:11'),
(37, 15, 3, 4, '', '2025-08-04 05:07:18'),
(38, 2, 3, 3, '', '2025-08-04 05:07:28'),
(39, 22, 3, 3, '', '2025-08-04 05:07:56'),
(40, 6, 3, 3, '', '2025-08-04 05:08:09'),
(41, 11, 3, 4, '', '2025-08-04 05:08:22'),
(42, 14, 3, 4, '', '2025-08-04 05:08:34'),
(43, 18, 3, 3, '', '2025-08-04 05:08:47'),
(44, 12, 3, 4, '', '2025-08-04 05:08:59'),
(45, 7, 3, 4, '', '2025-08-04 05:09:13'),
(46, 16, 3, 3, '', '2025-08-04 05:09:25'),
(47, 20, 3, 4, '', '2025-08-04 05:09:41'),
(48, 9, 3, 4, '', '2025-08-04 05:09:56'),
(49, 19, 2, 5, '', '2025-08-04 05:11:01'),
(50, 1, 2, 5, '', '2025-08-04 05:11:11'),
(51, 5, 2, 5, '', '2025-08-04 05:11:20'),
(52, 24, 2, 5, '', '2025-08-04 05:11:30'),
(53, 4, 2, 5, '', '2025-08-04 05:11:41'),
(54, 8, 2, 5, '', '2025-08-04 05:11:51'),
(55, 16, 2, 5, '', '2025-08-04 05:12:01'),
(56, 18, 2, 5, '', '2025-08-04 05:12:12'),
(57, 6, 2, 5, '', '2025-08-04 05:12:22'),
(58, 22, 2, 5, '', '2025-08-04 05:12:33'),
(59, 10, 2, 4, '', '2025-08-04 05:18:12'),
(60, 15, 2, 4, '', '2025-08-04 05:18:21'),
(61, 11, 2, 5, '', '2025-08-04 05:18:35'),
(62, 14, 2, 5, '', '2025-08-04 05:18:43'),
(63, 13, 2, 5, '', '2025-08-04 05:18:54'),
(64, 21, 2, 5, '', '2025-08-04 05:19:04'),
(65, 3, 2, 5, '', '2025-08-04 05:19:57'),
(66, 2, 2, 5, '', '2025-08-04 05:20:07'),
(67, 9, 2, 5, '', '2025-08-04 05:20:19'),
(68, 17, 2, 5, '', '2025-08-04 05:20:31'),
(69, 23, 2, 5, '', '2025-08-04 05:20:43'),
(70, 20, 2, 5, '', '2025-08-04 05:20:54'),
(71, 7, 2, 5, '', '2025-08-04 05:21:05'),
(72, 12, 2, 5, '', '2025-08-04 05:21:19'),
(73, 19, 6, 3, '', '2025-08-04 05:22:35'),
(74, 1, 6, 3, '', '2025-08-04 05:22:43'),
(75, 5, 6, 3, '', '2025-08-04 05:22:51'),
(76, 11, 6, 3, '', '2025-08-04 05:23:02'),
(77, 13, 6, 3, '', '2025-08-04 05:23:11'),
(78, 21, 6, 3, '', '2025-08-04 05:23:19'),
(79, 14, 6, 3, '', '2025-08-04 05:23:28'),
(80, 3, 6, 4, '', '2025-08-04 05:23:37'),
(81, 12, 6, 3, '', '2025-08-04 05:23:45'),
(82, 7, 6, 3, '', '2025-08-04 05:23:54'),
(83, 20, 6, 3, '', '2025-08-04 05:24:02'),
(84, 23, 6, 3, '', '2025-08-04 05:24:09'),
(85, 17, 6, 3, '', '2025-08-04 05:24:17'),
(86, 9, 6, 3, '', '2025-08-04 05:24:24'),
(87, 15, 6, 3, '', '2025-08-04 05:24:33'),
(88, 2, 6, 3, '', '2025-08-04 05:24:44'),
(89, 10, 6, 3, '', '2025-08-04 05:24:54'),
(90, 6, 6, 3, '', '2025-08-04 05:25:04'),
(91, 8, 6, 3, '', '2025-08-04 05:25:18'),
(92, 24, 6, 3, '', '2025-08-04 05:25:31'),
(93, 4, 6, 3, '', '2025-08-04 05:25:45'),
(94, 16, 6, 3, '', '2025-08-04 05:26:00'),
(95, 18, 6, 3, '', '2025-08-04 05:26:13'),
(96, 19, 7, 5, '', '2025-08-04 05:27:07'),
(97, 1, 7, 5, '', '2025-08-04 05:27:15'),
(98, 3, 7, 5, '', '2025-08-04 05:27:23'),
(99, 5, 7, 5, '', '2025-08-04 05:27:31'),
(100, 13, 7, 5, '', '2025-08-04 05:27:38'),
(101, 21, 7, 5, '', '2025-08-04 05:27:48'),
(102, 12, 7, 5, '', '2025-08-04 05:27:57'),
(103, 14, 7, 5, '', '2025-08-04 05:28:06'),
(104, 7, 7, 5, '', '2025-08-04 05:28:27'),
(105, 8, 7, 5, '', '2025-08-04 05:28:41'),
(106, 4, 7, 5, '', '2025-08-04 05:28:51'),
(107, 24, 7, 5, '', '2025-08-04 05:29:04'),
(108, 16, 7, 4, '', '2025-08-04 05:29:14'),
(109, 18, 7, 5, '', '2025-08-04 05:29:24'),
(110, 6, 7, 4, '', '2025-08-04 05:30:21'),
(111, 10, 7, 5, '', '2025-08-04 05:30:30'),
(112, 20, 7, 4, '', '2025-08-04 05:30:46'),
(113, 19, 8, 4, '', '2025-08-04 05:31:44'),
(114, 1, 8, 5, '', '2025-08-04 05:31:55'),
(115, 3, 8, 4, '', '2025-08-04 05:32:05'),
(116, 5, 8, 4, '', '2025-08-04 05:32:11'),
(117, 13, 8, 4, '', '2025-08-04 05:32:24'),
(118, 7, 8, 4, '', '2025-08-04 05:33:20'),
(119, 21, 8, 4, '', '2025-08-04 05:33:29'),
(120, 14, 8, 4, '', '2025-08-04 05:32:50'),
(121, 12, 8, 4, '', '2025-08-04 05:32:59'),
(122, 9, 8, 4, '', '2025-08-04 05:34:13'),
(123, 10, 8, 4, '', '2025-08-04 05:33:39'),
(124, 18, 8, 4, '', '2025-08-04 05:33:51'),
(125, 8, 8, 4, '', '2025-08-04 05:34:03'),
(126, 6, 8, 4, '', '2025-08-04 05:34:27'),
(127, 4, 8, 4, '', '2025-08-04 05:34:42'),
(128, 1, 9, 5, '', '2025-08-04 05:35:52'),
(129, 19, 9, 5, '', '2025-08-04 05:36:01'),
(130, 3, 9, 5, '', '2025-08-04 05:36:08'),
(131, 5, 9, 5, '', '2025-08-04 05:36:21'),
(132, 22, 9, 5, '', '2025-08-04 05:37:29'),
(133, 12, 9, 5, '', '2025-08-04 05:36:49'),
(134, 4, 9, 5, '', '2025-08-04 05:36:57'),
(135, 18, 9, 5, '', '2025-08-04 05:37:05'),
(136, 23, 9, 5, '', '2025-08-04 05:37:20'),
(137, 2, 9, 5, '', '2025-08-04 05:37:41'),
(138, 16, 9, 5, '', '2025-08-04 05:37:53'),
(139, 6, 9, 4, '', '2025-08-04 05:38:09'),
(140, 1, 10, 4, '', '2025-08-04 05:38:59'),
(141, 19, 10, 4, '', '2025-08-04 05:39:09'),
(142, 3, 10, 4, '', '2025-08-04 05:39:18'),
(143, 5, 10, 4, '', '2025-08-04 05:39:28'),
(144, 12, 10, 4, '', '2025-08-04 05:39:39'),
(145, 22, 10, 3, '', '2025-08-04 05:39:56'),
(146, 7, 10, 4, '', '2025-08-04 05:40:09'),
(147, 14, 10, 4, '', '2025-08-04 05:40:22'),
(148, 17, 10, 4, '', '2025-08-04 05:40:36'),
(149, 1, 11, 5, '', '2025-08-04 05:41:12'),
(150, 19, 11, 5, '', '2025-08-04 05:41:19'),
(151, 14, 11, 5, '', '2025-08-04 05:41:27'),
(152, 6, 11, 3, '', '2025-08-04 05:41:38'),
(153, 24, 11, 4, '', '2025-08-04 05:41:47'),
(154, 15, 11, 4, '', '2025-08-04 05:41:59'),
(155, 8, 11, 5, '', '2025-08-04 05:43:10'),
(156, 2, 11, 3, '', '2025-08-04 05:42:23'),
(157, 4, 11, 3, '', '2025-08-04 05:42:35'),
(158, 23, 11, 5, '', '2025-08-04 05:42:43'),
(159, 13, 11, 4, '', '2025-08-04 05:42:52'),
(160, 21, 11, 5, '', '2025-08-04 05:43:02'),
(161, 1, 12, 4, '', '2025-08-04 05:43:51'),
(162, 19, 12, 5, '', '2025-08-04 05:44:07'),
(163, 3, 12, 5, '', '2025-08-04 05:44:18'),
(164, 24, 12, 4, '', '2025-08-04 05:44:32'),
(165, 21, 12, 5, '', '2025-08-04 05:44:40'),
(166, 14, 12, 5, '', '2025-08-04 05:44:48'),
(167, 19, 13, 5, '', '2025-08-04 05:45:23'),
(168, 1, 13, 4, '', '2025-08-04 05:45:32'),
(169, 3, 13, 5, '', '2025-08-04 05:45:42'),
(170, 21, 13, 5, '', '2025-08-04 05:45:50'),
(171, 5, 13, 5, '', '2025-08-04 05:46:00'),
(172, 19, 14, 5, '', '2025-08-04 05:46:37'),
(173, 3, 14, 4, '', '2025-08-04 05:46:45'),
(174, 1, 14, 5, '', '2025-08-04 05:46:55'),
(175, 17, 14, 4, '', '2025-08-04 05:48:29'),
(176, 10, 14, 4, '', '2025-08-04 05:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_symptom_mapping`
--

CREATE TABLE `doctor_symptom_mapping` (
  `id` int(11) NOT NULL,
  `docid` int(11) NOT NULL,
  `symptom_id` int(11) NOT NULL,
  `priority` int(2) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctor_symptom_mapping`
--

INSERT INTO `doctor_symptom_mapping` (`id`, `docid`, `symptom_id`, `priority`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 1, 3, 1),
(4, 1, 4, 1),
(5, 1, 5, 1),
(6, 1, 9, 1),
(7, 1, 10, 1),
(8, 2, 4, 1),
(9, 2, 9, 1),
(10, 2, 10, 2),
(11, 2, 2, 2),
(12, 2, 12, 2),
(13, 3, 8, 1),
(14, 3, 1, 3),
(15, 3, 2, 3),
(16, 3, 12, 3),
(17, 4, 1, 1),
(18, 4, 2, 1),
(19, 4, 3, 1),
(20, 4, 4, 1),
(21, 4, 5, 1),
(22, 4, 9, 1),
(23, 4, 10, 1),
(24, 5, 1, 1),
(25, 5, 10, 1),
(26, 5, 13, 1),
(27, 5, 14, 1),
(28, 5, 15, 1),
(29, 5, 16, 2),
(30, 6, 6, 1),
(31, 6, 7, 1),
(32, 6, 1, 2),
(33, 6, 10, 2),
(34, 6, 12, 2),
(35, 7, 5, 1),
(36, 7, 6, 1),
(37, 7, 7, 1),
(38, 7, 2, 2),
(39, 7, 12, 2),
(40, 8, 5, 1),
(41, 8, 12, 1),
(42, 8, 13, 1),
(43, 8, 14, 1),
(44, 8, 15, 1),
(45, 8, 19, 1),
(46, 9, 13, 1),
(47, 9, 14, 1),
(48, 9, 15, 1),
(49, 9, 10, 2),
(50, 9, 12, 2),
(51, 10, 1, 1),
(52, 10, 2, 1),
(53, 10, 3, 1),
(54, 10, 4, 1),
(55, 10, 5, 1),
(56, 10, 9, 1),
(57, 10, 10, 1),
(58, 11, 17, 1),
(59, 11, 18, 1),
(60, 11, 3, 2),
(61, 11, 10, 2),
(62, 11, 16, 2),
(63, 12, 4, 1),
(64, 12, 9, 1),
(65, 12, 10, 2),
(66, 12, 2, 2),
(67, 12, 12, 2),
(68, 13, 8, 1),
(69, 13, 1, 3),
(70, 13, 2, 3),
(71, 13, 12, 3),
(72, 14, 13, 1),
(73, 14, 14, 1),
(74, 14, 15, 1),
(75, 14, 2, 2),
(76, 14, 12, 2),
(77, 15, 1, 1),
(78, 15, 10, 1),
(79, 15, 13, 1),
(80, 15, 14, 1),
(81, 15, 15, 1),
(82, 15, 16, 2),
(83, 16, 6, 1),
(84, 16, 7, 1),
(85, 16, 1, 2),
(86, 16, 10, 2),
(87, 16, 12, 2),
(88, 17, 5, 1),
(89, 17, 6, 1),
(90, 17, 7, 1),
(91, 17, 2, 2),
(92, 17, 12, 2),
(93, 18, 1, 1),
(94, 18, 2, 1),
(95, 18, 3, 1),
(96, 18, 4, 1),
(97, 18, 5, 1),
(98, 18, 9, 1),
(99, 18, 10, 1),
(100, 19, 13, 1),
(101, 19, 14, 1),
(102, 19, 15, 1),
(103, 19, 10, 2),
(104, 19, 12, 2),
(105, 20, 2, 1),
(106, 20, 3, 1),
(107, 20, 12, 1),
(108, 20, 1, 2),
(109, 20, 5, 2),
(110, 21, 17, 1),
(111, 21, 18, 1),
(112, 21, 3, 2),
(113, 21, 10, 2),
(114, 21, 16, 2),
(115, 22, 6, 1),
(116, 22, 7, 1),
(117, 22, 10, 1),
(118, 22, 12, 1),
(119, 22, 1, 2),
(120, 23, 5, 1),
(121, 23, 11, 1),
(122, 23, 19, 1),
(123, 23, 2, 2),
(124, 23, 12, 2),
(125, 24, 13, 1),
(126, 24, 14, 1),
(127, 24, 15, 1),
(128, 24, 10, 2),
(129, 24, 12, 2);

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `pid` int(11) NOT NULL,
  `pemail` varchar(255) DEFAULT NULL,
  `pname` varchar(255) DEFAULT NULL,
  `ppassword` varchar(255) DEFAULT NULL,
  `paddress` varchar(255) DEFAULT NULL,
  `pnic` varchar(15) DEFAULT NULL,
  `pdob` date DEFAULT NULL,
  `ptel` varchar(15) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`pid`, `pemail`, `pname`, `ppassword`, `paddress`, `pnic`, `pdob`, `ptel`) VALUES
(1, 'patient@zocare.com', 'Denish Ratna Shakya', '123', 'New Baneshwor, Kathmandu', '0000000000000', '2000-01-01', '9803456800'),
(3, 'ram.b@zocare.com', 'Ram Bahadur', 'Ram@123', 'Lagankhel, Lalitpur', '4563258741596', '1995-05-12', '9865432145'),
(2, 'nirmal.b@zocare.com', 'Nirmal Bajracharya', 'Nirmal@123', 'Kumaripati, Lalitpur', '4562898986532', '2003-07-13', '9874521325'),
(6, 'sushant.b@zocare.com', 'Sushant Bhandari', 'Sushant@123', 'Pokhari, Pokhara', '2584613796541', '2002-11-14', '9845655122'),
(7, 'bishal.b@zocare.com', 'Bishal Byanjankar', 'Bishal@123', 'Chasal, Bhaktapur', '4561237898527', '1999-06-11', '9875423153'),
(8, 'sajan.s@zocare.com', 'Sajan Shrestha', 'Sajan@123', 'Kalanki, Kathmandu', '1234567890123', '1995-04-20', '9801230001'),
(9, 'anisha.t@zocare.com', 'Anisha Thapa', 'Anisha@123', 'Lakeside, Pokhara', '2345678901234', '1998-05-13', '9801230002'),
(10, 'ramesh.a@zocare.com', 'Ramesh Adhikari', 'Ramesh@123', 'New Baneshwor, Kathmandu', '3456789012345', '1989-02-22', '9801230003'),
(11, 'smriti.l@zocare.com', 'Smriti Lama', 'Smriti@123', 'Itahari, Sunsari', '4567890123456', '2000-02-17', '9801230004'),
(12, 'bijay.k@zocare.com', 'Bijay Koirala', 'Bijay@123', 'Nayabazar, Kathmandu	', '5678901234567', '1992-08-02', '9801230005'),
(13, 'pooja.b@zocare.com', 'Pooja Bhattarai', 'Pooja@123', 'Dharan-17, Sunsari	', '6789012345678', '1996-04-05', '9801230006'),
(14, 'nabin.r@zocare.com', 'Nabin Raut', 'Nabin@123', 'Birgunj-4, Parsa	', '7890123456789', '1994-11-26', '9801230007'),
(15, 'sabina.kc@zocare.com', 'Sabina KC', 'Sabina@123', 'Kirtipur, Kathmandu	', '8901234567890	', '1997-09-15', '9801230008'),
(16, 'bikash.m@zocare.com', 'Bikash Maharjan', 'Bikash@123', 'Hetauda-10, Makwanpur	', '9012345678901	', '1993-01-18', '9801230009'),
(17, 'nisha.b@zocare.com', 'Nisha Basnet', 'Nisha@123', 'Dhangadhi-2, Kailali	', '0123456789012	', '1999-12-24', '9801230010'),
(18, 'shrijan.s@zocare.com', 'Shrijan Shakya', 'Shrijan@123', 'Lagan Tole, Kathmandu', '4569873212587', '2002-12-29', '9873652148'),
(19, 'kiran.s@zocare.com', 'Kiran Shrestha', 'Kiran@123', 'Jawalakhel, Lalitpur', '1112223334445', '1996-07-21', '9812340001'),
(20, 'sita.d@zocare.com', 'Sita Dahal', 'Sita@123', 'Balkot, Bhaktapur', '2223334445556', '1992-11-02', '9812340002'),
(21, 'anish.k@zocare.com', 'Anish Karki', 'Anish@123', 'Sundhara, Kathmandu', '3334445556667', '1998-06-18', '9812340003'),
(22, 'milan.r@zocare.com', 'Milan Rana', 'Milan@123', 'Chitwan-6', '4445556667778', '1997-03-27', '9812340004'),
(23, 'meena.g@zocare.com', 'Meena Gurung', 'Meena@123', 'Tulsipur, Dang', '5556667778889', '1995-12-30', '9812340005');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `scheduleid` int(11) NOT NULL,
  `docid` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `scheduledate` date DEFAULT NULL,
  `scheduletime` time DEFAULT NULL,
  `nop` int(4) DEFAULT NULL,
  `max_capacity` int(4) DEFAULT 20,
  `session_duration` int(3) DEFAULT 30,
  `status` enum('active','cancelled','completed') DEFAULT 'active'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`scheduleid`, `docid`, `title`, `scheduledate`, `scheduletime`, `nop`, `max_capacity`, `session_duration`, `status`) VALUES
(9, '12', 'Cardiac Health Checkup', '2025-08-04', '09:00:00', 15, 20, 30, 'active'),
(10, '13', 'Skin Consultation	', '2025-08-07', '10:30:00', 10, 20, 30, 'active'),
(11, '14', 'Child Wellness Clinic	', '2025-08-10', '08:00:00', 20, 20, 30, 'active'),
(12, '15', 'Neuro Diagnosis Session	', '2025-08-13', '11:00:00', 12, 20, 30, 'active'),
(14, '16', 'Bone & Joint Care	', '2025-08-16', '13:00:00', 18, 20, 30, 'active'),
(15, '17', 'General Surgery Follow-up	', '2025-08-19', '14:30:00', 8, 20, 30, 'active'),
(16, '19', 'Mental Health Assessment	', '2025-08-21', '11:30:00', 9, 20, 30, 'active'),
(17, '18', 'Women Health Session', '2025-08-24', '09:30:00', 16, 20, 30, 'active'),
(18, '20', 'Cancer Awareness Checkup	', '2025-08-27', '10:00:00', 14, 20, 30, 'active'),
(19, '21', 'ENT Checkup Camp	', '2025-08-30', '13:30:00', 11, 20, 30, 'active'),
(20, '8', 'Women Wellness Clinic	', '2025-09-02', '10:00:00', 20, 20, 30, 'active'),
(21, '9', 'Mental Health Awareness Day	', '2025-09-05', '11:30:00', 11, 20, 30, 'active'),
(22, '1', 'Emergency Care & Trauma Response', '2025-09-08', '09:00:00', 10, 20, 30, 'active'),
(23, '1', 'Urgent Medical Care Session', '2025-09-11', '11:00:00', 12, 20, 30, 'active'),
(24, '1', 'Emergency Room (ER) Consultation', '2025-09-14', '10:30:00', 8, 20, 30, 'active'),
(25, '22', 'Athlete Injury Clinic', '2025-08-05', '09:00:00', 8, 20, 30, 'active'),
(26, '23', 'Digestive Health Screening', '2025-08-12', '10:30:00', 10, 20, 30, 'active'),
(27, '24', 'Substance Recovery Counseling', '2025-08-18', '11:30:00', 6, 20, 30, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `specialties`
--

CREATE TABLE `specialties` (
  `id` int(2) NOT NULL,
  `sname` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `specialties`
--

INSERT INTO `specialties` (`id`, `sname`) VALUES
(1, 'Accident and emergency medicine'),
(2, 'Allergology'),
(3, 'Anaesthetics'),
(4, 'Biological hematology'),
(5, 'Cardiology'),
(6, 'Child psychiatry'),
(7, 'Clinical biology'),
(8, 'Clinical chemistry'),
(9, 'Clinical neurophysiology'),
(10, 'Clinical radiology'),
(11, 'Dental, oral and maxillo-facial surgery'),
(12, 'Dermato-venerology'),
(13, 'Dermatology'),
(14, 'Endocrinology'),
(15, 'Gastro-enterologic surgery'),
(16, 'Gastroenterology'),
(17, 'General hematology'),
(18, 'General Practice'),
(19, 'General surgery'),
(20, 'Geriatrics'),
(21, 'Immunology'),
(22, 'Infectious diseases'),
(23, 'Internal medicine'),
(24, 'Laboratory medicine'),
(25, 'Maxillo-facial surgery'),
(26, 'Microbiology'),
(27, 'Nephrology'),
(28, 'Neuro-psychiatry'),
(29, 'Neurology'),
(30, 'Neurosurgery'),
(31, 'Nuclear medicine'),
(32, 'Obstetrics and gynecology'),
(33, 'Occupational medicine'),
(34, 'Ophthalmology'),
(35, 'Orthopaedics'),
(36, 'Otorhinolaryngology'),
(37, 'Paediatric surgery'),
(38, 'Paediatrics'),
(39, 'Pathology'),
(40, 'Pharmacology'),
(41, 'Physical medicine and rehabilitation'),
(42, 'Plastic surgery'),
(43, 'Podiatric Medicine'),
(44, 'Podiatric Surgery'),
(45, 'Psychiatry'),
(46, 'Public health and Preventive Medicine'),
(47, 'Radiology'),
(48, 'Radiotherapy'),
(49, 'Respiratory medicine'),
(50, 'Rheumatology'),
(51, 'Stomatology'),
(52, 'Thoracic surgery'),
(53, 'Tropical medicine'),
(54, 'Urology'),
(55, 'Vascular surgery'),
(56, 'Venereology'),
(57, 'Sports Medicine'),
(58, 'Genetic Counseling'),
(59, 'Addiction Psychiatry'),
(60, 'Gastrointestinal Surgery'),
(61, 'Sleep Medicine');

-- --------------------------------------------------------

--
-- Table structure for table `symptoms`
--

CREATE TABLE `symptoms` (
  `symptom_id` int(11) NOT NULL,
  `symptom_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `symptoms`
--

INSERT INTO `symptoms` (`symptom_id`, `symptom_name`, `description`, `category`) VALUES
(1, 'Headache', 'Pain in the head or upper neck', 'Neurological'),
(2, 'Fever', 'Elevated body temperature', 'General'),
(3, 'Cough', 'Sudden expulsion of air from the lungs', 'Respiratory'),
(4, 'Chest Pain', 'Pain or discomfort in the chest area', 'Cardiovascular'),
(5, 'Abdominal Pain', 'Pain in the stomach or belly area', 'Gastrointestinal'),
(6, 'Back Pain', 'Pain in the back region', 'Musculoskeletal'),
(7, 'Joint Pain', 'Pain in joints like knees, elbows, wrists', 'Musculoskeletal'),
(8, 'Skin Rash', 'Red, itchy patches on the skin', 'Dermatological'),
(9, 'Shortness of Breath', 'Difficulty breathing or breathlessness', 'Respiratory'),
(10, 'Dizziness', 'Feeling lightheaded or unsteady', 'Neurological'),
(11, 'Nausea', 'Feeling sick to the stomach', 'Gastrointestinal'),
(12, 'Fatigue', 'Extreme tiredness or lack of energy', 'General'),
(13, 'Insomnia', 'Difficulty falling or staying asleep', 'Mental Health'),
(14, 'Anxiety', 'Excessive worry or fear', 'Mental Health'),
(15, 'Depression', 'Persistent sadness or loss of interest', 'Mental Health'),
(16, 'Vision Problems', 'Blurred vision or eye discomfort', 'Ophthalmological'),
(17, 'Hearing Loss', 'Reduced ability to hear', 'ENT'),
(18, 'Sore Throat', 'Pain or irritation in the throat', 'ENT'),
(19, 'Tooth Pain', 'Pain in or around teeth', 'Dental'),
(20, 'Urinary Problems', 'Frequent urination or pain during urination', 'Urological');

-- --------------------------------------------------------

--
-- Table structure for table `webuser`
--

CREATE TABLE `webuser` (
  `email` varchar(255) NOT NULL,
  `usertype` char(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `webuser`
--

INSERT INTO `webuser` (`email`, `usertype`) VALUES
('admin@zocare.com', 'a'),
('azay.s@zocare.com', 'd'),
('patient@zocare.com', 'p'),
('nirmal.b@zocare.com', 'p'),
('ram.b@zocare.com', 'p'),
('sushant.b@zocare.com', 'p'),
('bishal.b@zocare.com', 'p'),
('aashish.s@zocare.com', 'd'),
('mira.a@zocare.com', 'd'),
('suman.t@zocare.com', 'd'),
('rekha.r@zocare.com', 'd'),
('binod.kc@zocare.com', 'd'),
('prakash.g@zocare.com', 'd'),
('sabina.j@zocare.com', 'd'),
('roshan.k@zocare.com', 'd'),
('anita.l@zocare.com', 'd'),
('dipesh.r@zocare.com', 'd'),
('nischal.s@zocare.com', 'd'),
('kritika.b@zocare.com', 'd'),
('manish.p@zocare.com', 'd'),
('sunita.m@zocare.com', 'd'),
('rabin.t@zocare.com', 'd'),
('rojina.k@zocare.com', 'd'),
('milan.b@zocare.com', 'd'),
('aayusha.s@zocare.com', 'd'),
('rajesh.c@zocare.com', 'd'),
('laxmi.n@zocare.com', 'd'),
('sajan.s@zocare.com', 'p'),
('anisha.t@zocare.com', 'p'),
('ramesh.a@zocare.com', 'p'),
('smriti.l@zocare.com', 'p'),
('bijay.k@zocare.com', 'p'),
('pooja.b@zocare.com', 'p'),
('nabin.r@zocare.com', 'p'),
('sabina.kc@zocare.com', 'p'),
('bikash.m@zocare.com', 'p'),
('nisha.b@zocare.com', 'p'),
('shrijan.s@zocare.com', 'p'),
('arjun.p@zocare.com', 'd'),
('rekha.m@zocare.com', 'd'),
('suresh.b@zocare.com', 'd'),
('kiran.s@zocare.com', 'p'),
('sita.d@zocare.com', 'p'),
('anish.k@zocare.com', 'p'),
('milan.r@zocare.com', 'p'),
('meena.g@zocare.com', 'p');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aemail`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appoid`),
  ADD KEY `pid` (`pid`),
  ADD KEY `scheduleid` (`scheduleid`);

--
-- Indexes for table `appointment_conflicts`
--
ALTER TABLE `appointment_conflicts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scheduleid` (`scheduleid`),
  ADD KEY `appoid` (`appoid`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`docid`),
  ADD KEY `specialties` (`specialties`);

--
-- Indexes for table `doctor_rating`
--
ALTER TABLE `doctor_rating`
  ADD PRIMARY KEY (`id`),
  ADD KEY `docid` (`docid`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `doctor_symptom_mapping`
--
ALTER TABLE `doctor_symptom_mapping`
  ADD PRIMARY KEY (`id`),
  ADD KEY `docid` (`docid`),
  ADD KEY `symptom_id` (`symptom_id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`scheduleid`),
  ADD KEY `docid` (`docid`);

--
-- Indexes for table `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `symptoms`
--
ALTER TABLE `symptoms`
  ADD PRIMARY KEY (`symptom_id`);

--
-- Indexes for table `webuser`
--
ALTER TABLE `webuser`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appoid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `appointment_conflicts`
--
ALTER TABLE `appointment_conflicts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `docid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `doctor_rating`
--
ALTER TABLE `doctor_rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT for table `doctor_symptom_mapping`
--
ALTER TABLE `doctor_symptom_mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `scheduleid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `symptoms`
--
ALTER TABLE `symptoms`
  MODIFY `symptom_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
