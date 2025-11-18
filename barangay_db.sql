-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2025 at 12:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `barangay_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `id` int(11) NOT NULL,
  `service` varchar(100) NOT NULL,
  `feedback` text NOT NULL,
  `sentiment` varchar(20) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`id`, `service`, `feedback`, `sentiment`, `submitted_at`) VALUES
(1, 'Peace and Order Services', 'hello', '', '2025-09-14 13:51:24'),
(2, 'Peace and Order Services', 'hello', '', '2025-09-14 14:15:55'),
(3, 'Peace and Order Services', 'hello', '', '2025-09-14 14:18:04'),
(4, 'Peace and Order Services', 'hello', '', '2025-09-14 14:18:59'),
(5, 'Peace and Order Services', 'hello', '', '2025-09-14 14:25:11'),
(6, 'Peace and Order Services', 'maayos naman', '', '2025-09-14 14:28:10'),
(7, 'Youth and Sports Services', 'may mga pa-liga', '', '2025-09-14 14:28:10'),
(8, 'Peace and Order Services', 'maayos naman', '', '2025-09-14 14:28:13'),
(9, 'Youth and Sports Services', 'may mga pa-liga', '', '2025-09-14 14:28:13'),
(10, 'Peace and Order Services', 'hello the service is bad\r\n', '', '2025-09-22 14:22:19'),
(11, 'Peace and Order Services', 'ang pangit ng daaan dito samin', 'Negative', '2025-09-30 14:13:18'),
(12, 'Peace and Order Services', 'ang pangit ng daaan dito samin', 'Negative', '2025-09-30 14:13:18'),
(13, 'Peace and Order Services', 'ang ganda ng pamamlakad', 'Positive', '2025-09-30 14:14:05'),
(14, 'Peace and Order Services', 'maayos naman sa barangay palanginan', 'Positive', '2025-10-01 02:11:07'),
(15, 'Peace and Order Services', 'maayos naman pamamalakad sa barangay palanginan', 'Positive', '2025-10-01 02:11:23'),
(16, 'Peace and Order Services', 'maayos naman pamamalakad sa barangay palanginan', 'Positive', '2025-10-01 05:22:01'),
(17, 'Peace and Order Services', 'grabe nag aaway sila palage dito pagawan po sana ng paraan', 'Neutral', '2025-10-01 05:22:34'),
(18, 'Health and Nutrition Services', 'ang pangit po ng binigay na pagkain dito ', 'Negative', '2025-10-01 05:23:53'),
(19, 'Waste Management Services', 'nagkalat mga basura dito samin', 'Negative', '2025-10-01 05:23:54'),
(20, 'Disaster Management Services', 'bumabaha dito hidi man lang gawan ng paraan', 'Neutral', '2025-10-01 05:23:56'),
(21, 'Peace and Order Services', 'ang ganda po ng pamamalakad, wala ng nag aaway', 'Positive', '2025-10-01 05:24:46'),
(22, 'Peace and Order Services', 'ang ganda po ng pamamalakad, wala ng nag aaway', 'Positive', '2025-10-02 07:15:54'),
(23, 'Peace and Order Services', 'ang tamad ng mga tanod, hindi sila kumikilos. Pero mabait naman sila', 'Neutral', '2025-10-02 07:22:01'),
(24, 'Peace and Order Services', 'Maganda pero pangit ang ugali, pero totoo maganda naman', 'Positive', '2025-10-02 07:23:11'),
(25, 'Peace and Order Services', 'ang ganda po ng pamamalakad, wala ng nag aaway', 'Positive', '2025-10-15 03:00:32'),
(26, 'Peace and Order Services', 'tahimik naman sa barangay palanginan', 'Positive', '2025-10-15 03:03:40'),
(27, 'Peace and Order Services', 'magaling sila magpanatili ng kapayapaan sa lugar', 'Neutral', '2025-10-25 01:09:37'),
(28, 'Health and Nutrition Services', 'maganda naman ang mga programa ng barangay', 'Positive', '2025-10-25 01:11:05'),
(29, 'Peace and Order Services', 'maayos naman ang pamamalakad ng barangay officers', 'Positive', '2025-10-25 01:14:54'),
(30, 'Waste Management Services', 'nakukuha naman ang mga basura namin nang maayos', 'Positive', '2025-10-25 01:14:56'),
(31, 'Youth and Sports Services', 'maraming programa ang barangay pagdating sa sports', 'Positive', '2025-10-25 01:14:57'),
(32, 'Peace and Order Services', 'payapa sa barangay palanginan', 'Positive', '2025-10-27 04:14:21'),
(33, 'Waste Management Services', 'ang daming basura nakakalat sa paligid napakadumi', 'Negative', '2025-10-27 04:14:23'),
(34, 'Peace and Order Services', 'positive', 'Positive', '2025-10-27 04:21:47'),
(35, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-10-27 04:21:48'),
(36, 'Waste Management Services', 'neutral', 'Neutral', '2025-10-27 04:21:50'),
(37, 'Peace and Order Services', 'positive', 'Positive', '2025-10-30 23:28:51'),
(38, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-10-30 23:28:53'),
(39, 'Waste Management Services', 'neutral', 'Neutral', '2025-10-30 23:28:54'),
(40, 'Disaster Management Services', 'bumabaha dito hindi man lang gawan ng paraan', 'Neutral', '2025-10-31 01:57:30'),
(41, 'Peace and Order Services', 'positive', 'Positive', '2025-10-31 06:44:09'),
(42, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-10-31 06:44:11'),
(43, 'Waste Management Services', 'neutral', 'Neutral', '2025-10-31 06:44:13'),
(44, 'Peace and Order Services', 'positive', 'Positive', '2025-10-31 06:46:14'),
(45, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-10-31 06:46:15'),
(46, 'Waste Management Services', 'neutral', 'Neutral', '2025-10-31 06:46:17'),
(47, 'Peace and Order Services', 'positive', 'Positive', '2025-11-14 11:38:16'),
(48, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-11-14 11:38:18'),
(49, 'Waste Management Services', 'neutral', 'Neutral', '2025-11-14 11:38:20'),
(50, 'Peace and Order Services', 'positive', 'Positive', '2025-11-14 11:38:33'),
(51, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-11-14 11:38:35'),
(52, 'Waste Management Services', 'neutral', 'Neutral', '2025-11-14 11:38:36'),
(53, 'Peace and Order Services', 'positive', 'Positive', '2025-11-17 10:31:47'),
(54, 'Health and Nutrition Services', 'negative', 'Neutral', '2025-11-17 10:31:49'),
(55, 'Waste Management Services', 'neutral', 'Neutral', '2025-11-17 10:31:51'),
(56, 'Peace and Order Services', 'magulo masyado sa barangay palanginan', 'Neutral', '2025-11-17 10:41:28'),
(57, 'Health and Nutrition Services', 'wala man lang pa-feeding program ang barangay', 'Neutral', '2025-11-17 10:41:30'),
(58, 'Waste Management Services', 'makaqlat, ang daming dumi ng aso', 'Negative', '2025-11-17 10:41:32'),
(59, 'Peace and Order Services', 'hi', 'Neutral', '2025-11-17 10:50:23'),
(60, 'Peace and Order Services', 'magulo masyado sa barangay palanginan', 'Neutral', '2025-11-17 10:52:22'),
(61, 'Health and Nutrition Services', 'wala man lang pa-feeding program ang barangay', 'Neutral', '2025-11-17 10:52:23'),
(62, 'Waste Management Services', 'makaqlat, ang daming dumi ng aso', 'Negative', '2025-11-17 10:52:25'),
(63, 'Peace and Order Services', 'h', 'Neutral', '2025-11-17 10:53:04'),
(64, 'Peace and Order Services', 'h', 'Neutral', '2025-11-17 10:53:05'),
(65, 'Peace and Order Services', 'hello', 'Neutral', '2025-11-17 10:58:21'),
(66, 'Peace and Order Services', 'hi', 'Neutral', '2025-11-17 10:59:21'),
(67, 'Peace and Order Services', 'payapa naman sa barangay namin', 'Positive', '2025-11-17 11:19:04'),
(68, 'Health and Nutrition Services', 'walang mga pa feeding sa barangay, ang pangit ng pangangalaga sa mga kabataan', 'Negative', '2025-11-17 11:19:05'),
(69, 'Waste Management Services', 'makalat masyado, puro tae ng aso at basura ang paligid', 'Negative', '2025-11-17 11:19:07'),
(70, 'Peace and Order Services', 'h', 'Neutral', '2025-11-17 13:04:49'),
(71, 'Peace and Order Services', 'h', 'Neutral', '2025-11-17 18:32:17'),
(72, 'Peace and Order Services', 'h', 'Neutral', '2025-11-17 18:32:22'),
(73, 'Peace and Order Services', 'maingay sa palanginan, nakakarindi sa tenga, hindi payapa ang lugar', 'Negative', '2025-11-17 22:17:17'),
(74, 'Peace and Order Services', 'maingay sa palanginan, nakakarindi sa tenga, hindi payapa ang lugar', 'Negative', '2025-11-17 22:17:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `last_login`, `reset_token`) VALUES
(4, 'admin', '', '$2y$10$JrKZ/Yazv0czYX8.uoptEevhgj6F8hw7VNha.byjvSdbys5bDngk6', '2025-11-17 23:19:23', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
