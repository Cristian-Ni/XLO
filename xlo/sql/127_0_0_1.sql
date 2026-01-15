-- phpMyAdmin SQL Dump
-- version 5.2.0-rc1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2023 at 09:41 PM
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
CREATE DATABASE IF NOT EXISTS `xlo` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_romanian_ci;
USE `xlo`;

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
  `adr_num` varchar(5) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_floor` varchar(3) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_staircase` varchar(2) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_loc` varchar(50) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_region` varchar(30) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `adr_country` varchar(50) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT 'România',
  `telephone` varchar(10) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `role_admin` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `email`, `password`, `surname`, `firstname`, `adr_street`, `adr_num`, `adr_floor`, `adr_staircase`, `adr_loc`, `adr_region`, `adr_country`, `telephone`, `created_at`, `last_login`, `role_admin`) VALUES
(3, 'armandn@gmail.com', '123456', 'Niculescu', 'Armand', 'Chendi 12', '12A', '12', '12', 'Sibiu', 'Argeș', 'România', '0744296517', '2023-01-04 18:01:50', '2023-01-02 17:53:29', 0),
(4, 'armandn2@gmail.com', '123456', 'Niculescu', 'Armand', 'Chendi 12', '12A', '12', '12', 'Sibiu', 'Argeș', 'România', '0744296517', '2023-01-08 16:02:06', '2023-01-02 17:53:29', NULL);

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
  `status` char(1) COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT 'A' COMMENT 'A=Activ, I=Inactiv'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `account_id`, `description`, `price`, `currency`, `created_at`, `expires_at`, `status`) VALUES
(1, 'Ofer Cessna 182', 3, 'descriere cessna', '100000.00', 'EUR', '2023-01-07 14:15:46', '2023-02-06 14:15:46', 'A'),
(2, 'DJI Mini 2 Fly More Combo', 3, 'Stare excelenta, nefolosita, primită cadou.\r\nSa zburat de maxim 10 ori cu ea.\r\nToate accesoriile Combo in stare perfectă\r\n- Telecomanda\r\n- 3 Baterii\r\n- Geanta protectoare Dji\r\n- Stație de încărcat 3 sloturi', '1800.00', 'RON', '2023-01-08 14:44:39', '2023-02-08 14:42:44', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_romanian_ci NOT NULL,
  `type` char(1) COLLATE utf8mb4_romanian_ci NOT NULL COMMENT 'C=Categorie, T=Tag'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `type`) VALUES
(1, 'Electronice - Telefoane', 'C'),
(2, 'Electronice - Laptopuri', 'C'),
(3, 'Îmbrăcăminte - Bărbați', 'C'),
(4, 'Îmbrăcăminte - Femei', 'C'),
(5, 'Aparate de zbor - cu pilot', 'C'),
(6, 'Aparate de zbor - drone', 'C'),
(7, 'Nou', 'T'),
(8, 'Cu livrare', 'T'),
(9, 'Electronice - Diverse', 'C'),
(10, 'aparate casnice', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `categories_announcements`
--

CREATE TABLE `categories_announcements` (
  `id` int(10) UNSIGNED NOT NULL,
  `announcement_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `categories_announcements`
--

INSERT INTO `categories_announcements` (`id`, `announcement_id`, `category_id`) VALUES
(1, 1, 5),
(2, 2, 6),
(3, 2, 9);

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
ALTER TABLE `announcements` ADD FULLTEXT KEY `idx_search` (`title`,`description`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories_announcements`
--
ALTER TABLE `categories_announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
