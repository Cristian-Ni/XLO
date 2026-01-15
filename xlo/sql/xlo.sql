-- phpMyAdmin SQL Dump
-- version 5.2.0-rc1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2022 at 08:03 PM
-- Server version: 5.7.17
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `xlo`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_romanian_ci NOT NULL,
  `password` varchar(20) COLLATE utf8mb4_romanian_ci NOT NULL,
  `surname` varchar(20) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `firstname` varchar(20) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_street` varchar(50) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_num` int(5) NOT NULL,
  `adr_floor` int(3) NOT NULL,
  `adr_staircase` int(2) NOT NULL,
  `adr_loc` varchar(50) COLLATE utf8mb4_romanian_ci NOT NULL,
  `adr_region` varchar(30) COLLATE utf8mb4_romanian_ci NOT NULL,
  `adr_country` varchar(50) COLLATE utf8mb4_romanian_ci NOT NULL,
  `telephone` int(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` datetime NOT NULL,
  `role_admin` int(11) NOT NULL,
  `role_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `email`, `password`, `surname`, `firstname`, `adr_street`, `adr_num`, `adr_floor`, `adr_staircase`, `adr_loc`, `adr_region`, `adr_country`, `telephone`, `created_at`, `last_login`, `role_admin`, `role_user`) VALUES
(1, 'cristianmihainiculescu\"gmail.com', 'abc', 'Niculescu', 'Cristian', 'Ilarie Chendi ', 12, 6, 1, 'Sibiu', 'Sibiu', 'Romania', 751878868, '2022-12-20 17:45:28', '2022-12-20 19:44:58', 1, 1),
(2, 'cristianmihainiculescu@gmail.com', 'abc', 'Niculescu', 'Cristian', 'Ilarie Chendi ', 12, 6, 1, 'Sibiu', 'Sibiu', 'Romania', 751878868, '2022-12-20 17:48:51', '2022-12-20 07:19:19', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `account_id` int(10) UNSIGNED NOT NULL,
  `description` text COLLATE utf8mb4_romanian_ci,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(3) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `status` varchar(1) COLLATE utf8mb4_romanian_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `account_id`, `description`, `price`, `currency`, `created_at`, `expires_at`, `status`) VALUES
(1, 'car', 1, 'carcarcarcar', '10000.00', 'EUR', '2022-12-21 10:52:24', '0000-00-00 00:00:00', 'a'),
(2, 'car', 1, 'carcarcarcarcarcarcarcarcarcarcarcarcarcar', '10000.00', 'EUR', '2022-12-21 11:00:46', '2022-12-21 09:00:00', 'A'),
(3, 'car', 1, 'carcarcarcarcarcarcarcarcarcarcarcarcarcar', '10000.00', 'EUR', '2022-12-21 11:00:48', '2022-12-21 09:00:00', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(20) COLLATE utf8mb4_romanian_ci NOT NULL,
  `parent_cat` varchar(20) COLLATE utf8mb4_romanian_ci NOT NULL,
  `type` char(1) COLLATE utf8mb4_romanian_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories_announcements`
--

CREATE TABLE `categories_announcements` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `announcement_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci ROW_FORMAT=COMPACT;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_account_id` (`account_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories_announcements`
--
ALTER TABLE `categories_announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_announcement_id` (`announcement_id`),
  ADD KEY `fk_category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories_announcements`
--
ALTER TABLE `categories_announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `fk_account_id` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `categories_announcements`
--
ALTER TABLE `categories_announcements`
  ADD CONSTRAINT `fk_announcement_id` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
