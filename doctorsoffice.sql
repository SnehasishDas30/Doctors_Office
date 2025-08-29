-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2025 at 10:09 AM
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
-- Database: `doctorsoffice`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin@admin.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(10) NOT NULL,
  `date` date NOT NULL,
  `pid` int(10) NOT NULL,
  `did` int(10) NOT NULL,
  `time` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `date`, `pid`, `did`, `time`) VALUES
(7, '2025-08-09', 6, 3, '10:00 AM to 11:00 AM'),
(8, '2025-08-29', 6, 4, '10:00 AM to 11:00 AM'),
(9, '2025-08-23', 7, 1, '10:00 AM to 11:00 AM'),
(10, '2025-08-13', 6, 5, '11:00 AM to 12:00 PM'),
(11, '2025-08-30', 7, 1, '10:00 AM to 11:00 AM'),
(12, '2025-08-22', 11, 7, '9:00 AM to 10:00 AM');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `specialist` varchar(50) NOT NULL,
  `profile` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `fees` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `email`, `password`, `specialist`, `profile`, `address`, `fees`) VALUES
(1, 'Sabyasachi Mallik', 'sabyamallik12@gmail.com', '123456', 'Pulmonology', 'uploads/68908236f066d_HTML5_logo_and_wordmark.png', 'Kolkata ', 500),
(2, 'Rounak ', 'rounakbasak12@gmail.com', '123456', 'Neurosurgery', 'uploads/689082d74140f_PHP-logo.png', 'Kolkata', 400),
(3, 'sabuj', 'sabyamallik123@gmail.com', '123456', 'Cardiology', 'uploads/6890832a25be4_hero.png', 'Kolkata', 799),
(4, 'ram sam', 'ram12@gmail.com', '123456', 'Orthopedic', 'uploads/6895fea9510d9_Pattern-Printing-in-Java.jpg', 'Kolkata, also known as Calcutta (its official name until 2001), is the capital and largest city of t', 999),
(5, 'Campa Colq', 'campa12@gmail.com', '12345678', 'Neurosurgery', 'uploads/6899bf647f583_doc1.jpg', 'Kolkata , Kestopur, Annapurna Residency near Indian Great Resturent abc, 700103, India, West Bengal', 0),
(7, 'Hello', 'hello@gmail.coom', '$2y$10$vSx.x46GFE8lfD3wc3HVWe/DVFYbUVEdKVeWb.fcGC3aEIuHviu/C', 'Gastroenterology', 'uploads/68a97585b832c_d2.jpg', 'Kolkata', 0);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `mobile` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `email`, `password`, `mobile`) VALUES
(6, 'Rounak', 'rounakbasak12@gmail.com', '123456', '8942944339'),
(7, 'simon', 'simon12@gmail.com', '123456', '1234567890'),
(8, 'XYZ', 'xyz@gmail.com', '123456', '1234567899'),
(11, 'Ironman', 'ironman12@gmail.com', '$2y$10$c93t7QujuX5ifqrr/nSXxuRYLPK2OgvbHMF883xXH..8ZeULfwxQm', '9999999999'),
(12, 'Rounak', 'g@g.com', '$2y$10$mi0XbVnJdIfb8oBsCWDmhu0sMWC6kCP97QP4MI0cUQXIIt.p3gkva', '6753298653'),
(14, 'b', 'b@b.com', '$2y$10$tPtn9pUeojiDFT3veNPaau7XAT17AjxWsFEbpvK.h1nkF0xwIxrvu', '9845257907'),
(15, 'realme', 'realme@gmail.com', '$2y$10$49/zc5WUiNqVY/HpWzwmw.skxD76zNflVe6CZ2yjtT8ZF52WdO8Oe', '5986487596');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`email`),
  ADD UNIQUE KEY `email` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
