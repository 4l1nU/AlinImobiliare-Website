-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 13, 2022 at 01:32 PM
-- Server version: 10.4.19-MariaDB-log
-- PHP Version: 8.0.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `alin_licenta`
--

-- --------------------------------------------------------

--
-- Table structure for table `apartment`
--

CREATE TABLE `apartment` (
  `id` varchar(64) NOT NULL,
  `title` varchar(128) NOT NULL,
  `description` text NOT NULL,
  `features` text NOT NULL,
  `price` float NOT NULL,
  `sale_type` varchar(16) NOT NULL,
  `is_reserved` tinyint(4) NOT NULL,
  `possessor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `apartment`
--

INSERT INTO `apartment` (`id`, `title`, `description`, `features`, `price`, `sale_type`, `is_reserved`, `possessor_id`) VALUES
('qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', 'asdf', 'Mare blana bomba apartament, da da da otelu e viata mea, cea mai tare din carpati este otelu galati. Lorem ipsum dolor.', 'Balcon, AC, Prize, Parchet', 12312, 'sale', 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `apartment_gallery`
--

CREATE TABLE `apartment_gallery` (
  `id` int(11) NOT NULL,
  `apartment_id` varchar(64) NOT NULL,
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `apartment_gallery`
--

INSERT INTO `apartment_gallery` (`id`, `apartment_id`, `img`) VALUES
(3, 'qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', '03.jpg'),
(4, 'qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', '03.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `apartment_id` varchar(64) NOT NULL,
  `bookee_id` int(11) NOT NULL,
  `scheduled_time` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `apartment_id`, `bookee_id`, `scheduled_time`) VALUES
(1, 'qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', 2, 'alaltaieri'),
(2, 'qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', 2, 'alaltaieri');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `apartment_id` varchar(64) NOT NULL,
  `rating` float NOT NULL,
  `message` text NOT NULL,
  `emissioner_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `apartment_id`, `rating`, `message`, `emissioner_id`) VALUES
(1, 'qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', 4.3, 'Blana bomba, tot asa patroane', 2),
(2, 'qAN4iTx6U0QwGNeGP3g0a9hnpxveZD2c', 2, 'asdf', 2);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `first_name` varchar(64) NOT NULL,
  `last_name` varchar(64) NOT NULL,
  `email` varchar(64) NOT NULL,
  `password` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `first_name`, `last_name`, `email`, `password`) VALUES
(2, 'sfd', 'asdf', 'admin@admin', 'adminadminadmin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apartment`
--
ALTER TABLE `apartment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `apartment_gallery`
--
ALTER TABLE `apartment_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apartment_gallery`
--
ALTER TABLE `apartment_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
