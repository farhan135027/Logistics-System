-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2021 at 11:05 PM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `logistics_system`
--
CREATE DATABASE IF NOT EXISTS `logistics_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `logistics_system`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` varchar(8) NOT NULL,
  `name` varchar(64) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
('coun6656', 'McKenna Colberta', 'nGu<53j]a'),
('hkbx7186', 'Sandra Vitalea', '^9{/>Rma'),
('mxyw2233', 'Jocasta Peak', '9vmBg\\h/');

-- --------------------------------------------------------

--
-- Table structure for table `parcel`
--

CREATE TABLE `parcel` (
  `id` int(11) NOT NULL,
  `sender_name` varchar(64) NOT NULL,
  `sender_phone_number` varchar(11) NOT NULL,
  `receiver_name` varchar(64) NOT NULL,
  `receiver_address` text NOT NULL,
  `receiver_phone_number` varchar(11) NOT NULL,
  `goods` text NOT NULL,
  `user_id` varchar(8) DEFAULT NULL,
  `rating_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `parcel`
--

INSERT INTO `parcel` (`id`, `sender_name`, `sender_phone_number`, `receiver_name`, `receiver_address`, `receiver_phone_number`, `goods`, `user_id`, `rating_id`) VALUES
(23, 'Fionn Ayers', '0138791147', 'Julian Descoteaux', '32, Jalan Tawas Baru 1, Taman Tasek Jaya, 30010 Ipoh, Perak', '0152922887', '【READY STOCK】sanitizer spray machine Blu-ray handheld disinfection spray gun-UV disinfection and mite removal disinfection gun, Baseus WM01 TWS Bluetooth Earphones Stereo Wireless 5.0', 'oajq3096', 18),
(24, 'Darden Valentini', '0138318218', 'Aspasia Jardine', '7, Jalan Putra Perdana 1/3, Taman Putra Perdana, 47100 Puchong, Selangor', '0135637764', '❤️Sunqlooee Mini Wireless Bluetooth Quiet Slim Keyboard and mouse for IOS&Android Windows Tablets 7 inch &9.7 inch', 'oajq3096', NULL),
(25, 'Popeye Jokela', '0185415923', 'Edgard Valiente', '10A, Jalan PP 1, Bandar University, 31750 Tronoh, Perak', '0153655379', 'Mini Flexible Tripod with Mobile Phone Holder', 'oajq3096', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rating`
--

INSERT INTO `rating` (`id`, `score`, `feedback`) VALUES
(18, 3, 'Average customer service. Fast delivery. Might recommend to friends and family.');

-- --------------------------------------------------------

--
-- Table structure for table `tracking_number`
--

CREATE TABLE `tracking_number` (
  `tracking_number` varchar(12) NOT NULL,
  `status` varchar(10) NOT NULL,
  `requested_on` datetime NOT NULL,
  `completed_on` datetime DEFAULT NULL,
  `parcel_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tracking_number`
--

INSERT INTO `tracking_number` (`tracking_number`, `status`, `requested_on`, `completed_on`, `parcel_id`) VALUES
('AZXF104418MY', 'Completed', '2021-07-28 04:47:28', '2021-07-28 04:48:00', 24),
('KNDV529358MY', 'Ongoing', '2021-07-28 04:49:38', NULL, 25),
('NYTV710947MY', 'Completed', '2021-07-28 04:43:00', '2021-07-28 04:43:28', 23);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` varchar(8) NOT NULL,
  `name` varchar(64) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `password`) VALUES
('oajq3096', 'Doubravka Van Middlesworth', 'Ja4uB?48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parcel`
--
ALTER TABLE `parcel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parcel_fk1` (`user_id`),
  ADD KEY `parcel_fk2` (`rating_id`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tracking_number`
--
ALTER TABLE `tracking_number`
  ADD PRIMARY KEY (`tracking_number`),
  ADD KEY `tracking_number_fk1` (`parcel_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `parcel`
--
ALTER TABLE `parcel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `parcel`
--
ALTER TABLE `parcel`
  ADD CONSTRAINT `parcel_fk1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `parcel_fk2` FOREIGN KEY (`rating_id`) REFERENCES `rating` (`id`);

--
-- Constraints for table `tracking_number`
--
ALTER TABLE `tracking_number`
  ADD CONSTRAINT `tracking_number_fk1` FOREIGN KEY (`parcel_id`) REFERENCES `parcel` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
