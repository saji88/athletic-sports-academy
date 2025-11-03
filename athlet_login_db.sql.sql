-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 10:17 AM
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
-- Database: `athlet_login`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'saji', '$2y$10$FiTKCUPeP68MfI.k7tHyLega9WJtDQEOkAb6gQg37BCyKbcISpcyq', '2025-10-23 16:25:05'),
(2, 'revanth', '$2y$10$5yiunuVshWn1Tfgh9bSW/eer8NQET0w19VPTK4a6fSdUfwwEtyOCi', '2025-10-23 16:25:05');

-- --------------------------------------------------------

--
-- Table structure for table `athletes_detail`
--

CREATE TABLE `athletes_detail` (
  `id` int(11) NOT NULL,
  `chest_number` int(11) NOT NULL,
  `school_name` varchar(225) NOT NULL,
  `phonenum` int(10) NOT NULL,
  `name` varchar(225) NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` int(11) NOT NULL,
  `gender` enum('male','female','','') NOT NULL,
  `events` varchar(255) NOT NULL,
  `photo` varchar(225) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `payment_ref` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `athletes_detail`
--

INSERT INTO `athletes_detail` (`id`, `chest_number`, `school_name`, `phonenum`, `name`, `date_of_birth`, `age`, `gender`, `events`, `photo`, `amount`, `payment_status`, `payment_ref`, `created_at`) VALUES
(1, 1001, 'Greenwood High', 2147483647, 'saji', '2013-11-05', 11, 'female', '100m Sprint, Shot Put, Discus throw', 'uploads/1761297207_images (30).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:13:27'),
(2, 1002, 'Sunrise Public School', 2147483647, 'saji', '2016-10-02', 9, 'female', 'Relay Race, Hurdles, Hammer throw', 'uploads/1761297977_images (28).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:26:17'),
(3, 1003, 'St. Mary’s School', 2147483647, 'divya', '2018-10-01', 7, 'female', 'High Jump, Javelin Throw,  Long Jump', 'uploads/1761298029_images (10).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:27:09'),
(4, 1004, 'St. Mary’s School', 2147483647, 'ayesha', '2010-06-26', 15, 'female', '100m Sprint, Shot Put, Discus throw', 'uploads/1761298086_images (24).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:28:06'),
(5, 1005, 'St. Mary’s School', 2147483647, 'marry', '2009-10-29', 15, 'female', 'High Jump, Javelin Throw,  Long Jump', 'uploads/1761298133_images (15).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:28:53'),
(6, 1006, 'Hilltop Academy', 2147483647, 'mahesh', '2014-10-21', 11, 'male', 'Relay Race, Hurdles, Hammer throw', 'uploads/1761298168_images (23).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:29:28'),
(7, 1007, 'Riverdale School', 2147483647, 'ritesh', '2012-10-13', 13, 'male', 'High Jump, Javelin Throw,  Long Jump', 'uploads/1761298203_images (16).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:30:03'),
(8, 1008, 'St. Mary’s School', 2147483647, 'mahi', '2012-10-15', 13, 'female', '100m Sprint, Shot Put, Discus throw', 'uploads/1761298681_images (24).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 09:38:01'),
(9, 1009, 'Sunrise Public School', 2147483647, 'shajeetha', '2012-10-25', 12, 'female', 'Relay Race, Hurdles, Hammer throw', 'uploads/1761317262_images (15).jpeg', 300.00, 'Paid', 'upi', '2025-10-24 14:47:42'),
(10, 1010, 'Sunrise Public School', 2147483647, 'shajeetha', '2014-08-23', 11, 'male', '100m Sprint, Relay Race, Shot Put, Hurdles', 'uploads/1761319821_images (23).jpeg', 400.00, 'Paid', 'upi', '2025-10-24 15:30:21'),
(11, 1011, 'Sunrise Public School', 2147483647, 'ibbu', '2018-03-23', 7, 'male', 'Relay Race, Hurdles', 'uploads/1761321174_images (30).jpeg', 200.00, 'Paid', 'upi', '2025-10-24 15:52:54');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `chest_number` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `school_name` varchar(225) NOT NULL,
  `events` varchar(225) NOT NULL,
  `event_type` varchar(225) NOT NULL,
  `score` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `chest_number`, `name`, `school_name`, `events`, `event_type`, `score`) VALUES
(10, 1002, 'saji', 'Sunrise Public School', 'Relay Race', 'distance', 54),
(11, 1002, 'saji', 'Sunrise Public School', ' Hurdles', 'distance', 65),
(12, 1002, 'saji', 'Sunrise Public School', ' Hammer throw', 'distance', 76),
(13, 1006, 'mahesh', 'Hilltop Academy', 'Relay Race', 'distance', 45),
(14, 1006, 'mahesh', 'Hilltop Academy', ' Hurdles', 'distance', 65),
(15, 1006, 'mahesh', 'Hilltop Academy', ' Hammer throw', 'distance', 76),
(19, 1007, 'ritesh', 'Riverdale School', 'High Jump', 'distance', 65),
(20, 1007, 'ritesh', 'Riverdale School', ' Javelin Throw', 'distance', 97),
(21, 1007, 'ritesh', 'Riverdale School', '  Long Jump', 'distance', 56),
(25, 1004, 'ayesha', 'St. Mary’s School', '100m Sprint', 'distance', 54),
(26, 1004, 'ayesha', 'St. Mary’s School', ' Shot Put', 'distance', 25),
(27, 1004, 'ayesha', 'St. Mary’s School', ' Discus throw', 'distance', 45),
(28, 1001, 'saji', 'Greenwood High', '100m Sprint', 'distance', 23),
(29, 1001, 'saji', 'Greenwood High', ' Shot Put', 'distance', 34),
(30, 1001, 'saji', 'Greenwood High', ' Discus throw', 'distance', 43);

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `ticket_count` int(50) NOT NULL,
  `ticket_price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `name`, `email`, `event_name`, `ticket_count`, `ticket_price`, `total_amount`, `booking_date`) VALUES
(1, 'ayesha', 'yassmeenb2020@gmail.com', 'Opening Ceremony', 1, 100.00, 100.00, '2025-10-24 09:01:22'),
(2, 'syed', 'ibbu@gmail.com', 'Long Jump', 1, 100.00, 100.00, '2025-10-24 09:01:51'),
(3, 'hiba', 'ibbu@gmail.com', '100m Race', 1, 100.00, 100.00, '2025-10-24 09:06:25'),
(4, 'vignesh', 'yassmeenb2020@gmail.com', 'Long Jump', 1, 100.00, 100.00, '2025-10-24 09:06:34'),
(5, 'nasreen', 'ibbu@gmail.com', '100m Race', 5, 100.00, 500.00, '2025-10-24 09:06:56'),
(6, 'hiba', 'SAJI@GMAIL.COM', 'Closing Ceremony', 2, 100.00, 200.00, '2025-10-24 09:12:14'),
(7, 'hiba', 'shajeetha.cct@gmail.com', '100m Race', 4, 100.00, 400.00, '2025-10-24 14:45:02'),
(8, 'hiba', 'shajeetha.cct@gmail.com', '100m Race', 4, 100.00, 400.00, '2025-10-24 14:45:10'),
(9, 'hiba', 'shajeetha.cct@gmail.com', '100m Race', 5, 100.00, 500.00, '2025-10-24 14:45:33'),
(10, 'hiba', 'shajeetha.cct@gmail.com', 'Opening Ceremony', 5, 100.00, 500.00, '2025-10-24 15:29:11'),
(11, 'ayesha', 'yassmeenb2020@gmail.com', '100m Race', 1, 100.00, 100.00, '2025-10-24 15:51:22'),
(12, 'ayesha', 'yassmeenb2020@gmail.com', '100m Race', 1, 100.00, 100.00, '2025-10-24 15:52:02');

-- --------------------------------------------------------

--
-- Table structure for table `training`
--

CREATE TABLE `training` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` int(11) NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(225) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training`
--

INSERT INTO `training` (`id`, `name`, `date_of_birth`, `age`, `school_name`, `photo`, `amount`, `payment_status`, `payment_date`) VALUES
(1, 'saji', '2014-10-09', 11, 'genius', 'uploads/training_photos/1761298279_images (25).jpeg', 500.00, 'Paid', '2025-10-06'),
(2, 'ayesha', '2009-10-14', 16, 'akash', 'uploads/training_photos/1761298338_images (18).jpeg', 500.00, 'Paid', '2025-10-13'),
(3, 'nasreen', '2008-10-01', 17, 'antony', 'uploads/training_photos/1761298376_images (11).jpeg', 500.00, 'Paid', '2025-10-07'),
(4, 'vignesh', '2010-10-01', 15, 'srv', 'uploads/training_photos/1761298581_images (19).jpeg', 500.00, 'Paid', '2025-10-02'),
(5, 'saji88', '2012-10-21', 13, 'chaithanya', 'uploads/training_photos/1761298714_images (28).jpeg', 500.00, 'Paid', '2025-10-01'),
(6, 'syed', '2011-10-15', 14, 'srv', 'uploads/training_photos/1761301984_images (17).jpeg', 500.00, 'Pending', '2025-07-01'),
(7, 'syed', '2018-03-23', 7, 'akash', 'uploads/training_photos/1761317503_images (30).jpeg', 500.00, 'Paid', '2025-04-23'),
(8, 'ayesha', '2017-03-20', 8, 'chaithanya', 'uploads/training_photos/1761319894_images (30).jpeg', 500.00, 'Paid', '2025-10-17'),
(9, 'hiba', '2017-03-23', 8, 'antony', 'uploads/training_photos/1761321451_images (28).jpeg', 500.00, 'Paid', '2025-10-13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `athletes_detail`
--
ALTER TABLE `athletes_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training`
--
ALTER TABLE `training`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `athletes_detail`
--
ALTER TABLE `athletes_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `training`
--
ALTER TABLE `training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
