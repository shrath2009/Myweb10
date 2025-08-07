-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 04:26 AM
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
-- Database: `mydb10`
--

-- --------------------------------------------------------

--
-- Table structure for table `table_member`
--

CREATE TABLE `table_member` (
  `id` int(6) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัส สมาชิก',
  `name` varchar(30) NOT NULL COMMENT 'ชื่อ',
  `lastname` varchar(50) NOT NULL COMMENT 'นามสกุล',
  `tel` varchar(10) NOT NULL COMMENT 'เบอร์โทรศัพท์',
  `nickname` varchar(50) NOT NULL COMMENT 'ชื่อเล่น',
  `address` varchar(100) NOT NULL COMMENT 'ที่อยู่',
  `sex` varchar(8) NOT NULL COMMENT 'เพศ',
  `age` int(3) NOT NULL COMMENT 'อายุ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `table_member`
--

INSERT INTO `table_member` (`id`, `name`, `lastname`, `tel`, `nickname`, `address`, `sex`, `age`) VALUES
(000003, 'kanchirat', 'kitsiri', '1212312121', 'กันลิง', 'ภูเขา', 'ชาย', 99),
(000004, 'พุทธิกัน', 'ชะนาผล', '1212312123', 'ขเ้าว', 'วัด', 'อื่น ๆ', 20),
(000079, 'ds', 'กห', '214214214', 'ปลาทูแม่น้ำเจ้าพระยา', '787', 'ชาย', 0),
(000082, 'bbb', 'กห', '0647361005', 'ปลาทูแม่น้ำเจ้าพระยา', 'วัดbbb', 'ชาย', 10);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `table_member`
--
ALTER TABLE `table_member`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `table_member`
--
ALTER TABLE `table_member`
  MODIFY `id` int(6) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'รหัส สมาชิก', AUTO_INCREMENT=83;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
