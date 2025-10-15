-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 14, 2025 at 08:56 PM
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
-- Database: `barangaydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`announcement_id`, `title`, `content`, `location`, `event_date`, `event_time`, `created_at`) VALUES
(1, 'STREET SWEEPER', 'BSHGAKDEFDVAYF', 'PAG - ASA STREET', '2025-10-13', '14:35:00', '2025-10-13 06:33:42'),
(2, 'FUN RUN', 'FOR CHARITY PURPOSE', 'Arcovia', '2025-10-16', '18:00:00', '2025-10-14 04:59:57');

-- --------------------------------------------------------

--
-- Table structure for table `blotter`
--

CREATE TABLE `blotter` (
  `blotter_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `complainant` varchar(100) NOT NULL,
  `respondent` varchar(100) NOT NULL,
  `incident_type` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `status` enum('Active','Schedule','Settled') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificate_requests`
--

CREATE TABLE `certificate_requests` (
  `request_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `request_type` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `purpose` text DEFAULT NULL,
  `documents` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificate_requests`
--

INSERT INTO `certificate_requests` (`request_id`, `fullname`, `request_type`, `address`, `purpose`, `documents`, `status`, `created_at`) VALUES
(5, 'David John Donor', 'Barangay Indigency', 'Antipolo City', 'SCHOLARSHIP', '1760435471_Exercise 4  Power BI _ Pastoril-Daisyre.pdf,1760435471_EXERCISE 6.1 A - 14.1_PASTORIL.pdf', 'Rejected', '2025-10-14 09:51:11'),
(6, 'David John Donor', 'Barangay Indigency', 'Antipolo City', 'Work', '1760438046_Exercise 4  Power BI _ Pastoril-Daisyre.pdf,1760438046_EXERCISE 6.1 A - 14.1_PASTORIL.pdf', 'Rejected', '2025-10-14 10:34:06'),
(7, 'David John Donor', 'Barangay Indigency', 'kjfhigeqiFGOqgho', 'eugfiugq9PUGFP', '1760452879_webcam-toy-photo19 (1).jpg,1760452879_david.jpg', 'Approved', '2025-10-14 14:41:19'),
(8, 'David John Donor', 'Barangay Indigency', 'kjfhigeqiFGOqgho', 'eugfiugq9PUGFP', '1760453405_webcam-toy-photo19 (1).jpg,1760453405_david.jpg', 'Rejected', '2025-10-14 14:50:05'),
(9, 'David John Donor', 'Barangay Indigency', 'dsad', 'lalalallalala', '1760454185_david.jpg,1760454185_webcam-toy-photo17 (2).jpg', 'Rejected', '2025-10-14 15:03:05'),
(10, 'David John Donor', 'Barangay Indigency', 'dsad', 'lalalallalala', '1760454193_david.jpg,1760454193_webcam-toy-photo17 (2).jpg', 'Rejected', '2025-10-14 15:03:13'),
(11, 'David John Donor', 'Barangay Indigency', 'dsad', 'lalalallalala', '1760454197_david.jpg,1760454197_webcam-toy-photo17 (2).jpg', 'Rejected', '2025-10-14 15:03:17'),
(12, 'David John Donor', 'Barangay Indigency', 'dsad', 'lalalallalala', '1760454504_david.jpg,1760454504_webcam-toy-photo17 (2).jpg', 'Rejected', '2025-10-14 15:08:24'),
(13, 'David John Donor', 'Barangay Indigency', 'dsad', 'lalalallalala', '1760454516_david.jpg,1760454516_webcam-toy-photo17 (2).jpg', 'Rejected', '2025-10-14 15:08:36'),
(14, 'David John Donor', 'Barangay Indigency', 'saturn st', 'work', '1760454711_12.1 A.jpg,1760454711_14.1 A.jpg', 'Approved', '2025-10-14 15:11:51'),
(15, 'David John Donor', 'Barangay Indigency', 'saturn st', 'work', '1760454738_12.1 A.jpg,1760454738_14.1 A.jpg', 'Rejected', '2025-10-14 15:12:18'),
(16, 'David John Donor', 'Barangay Indigency', 'gsafdghsfhd', 'kUgfyQTUFGy', '1760455735_13.1 A.jpg,1760455735_13.1 B.jpg', 'Rejected', '2025-10-14 15:28:55');

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `resident_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `age` int(11) DEFAULT NULL CHECK (`age` >= 0),
  `birthday` date NOT NULL,
  `civil_status` enum('Single','Married','Widowed','Separated','Single Parent') NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `street` varchar(150) DEFAULT NULL,
  `voter_status` enum('Yes','No') NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `verify` enum('Verified','Pending') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`resident_id`, `first_name`, `middle_name`, `last_name`, `age`, `birthday`, `civil_status`, `gender`, `mobile_number`, `street`, `voter_status`, `photo`, `verify`, `created_at`) VALUES
(2, 'Daisyre', 'Masujer', 'Pastoril', 20, '2004-12-06', 'Married', 'Female', '09910190500', 'Pag-asa Street, Purok 2', 'Yes', 'https://randomuser.me/api/portraits/women/33.jpg', 'Verified', '2025-10-14 18:18:28'),
(4, 'David John', 'Lopez', 'Donor', 20, '2004-08-15', 'Single', 'Male', '09910190500', 'Pag-asa Street, Purok 2', 'Yes', '1760430966_david.jpg', 'Verified', '2025-10-14 08:36:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `profile_image` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `profile_image`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'David John', 'Donor', '', 'david_mapagmahal', '123456789@gmail.com', '$2y$10$zt/0TuXbK4AwNSNjfZYPnuyYAfd6AjQEMOUJPuqPAzrcclGcxRKBu', '2025-10-13 07:49:38'),
(2, 'Daisyre', 'Pastoril', 'https://randomuser.me/api/portraits/women/33.jpg', 'daisycute', 'pastorildaisyre@gmail.com', '$2y$10$zsljQxV6bw4TqtyUHTj59eDrp6YSeE5xyrkfGLW7tI3kcTA8Zd29C', '2025-10-14 16:05:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `blotter`
--
ALTER TABLE `blotter`
  ADD PRIMARY KEY (`blotter_id`);

--
-- Indexes for table `certificate_requests`
--
ALTER TABLE `certificate_requests`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`resident_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blotter`
--
ALTER TABLE `blotter`
  MODIFY `blotter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificate_requests`
--
ALTER TABLE `certificate_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `resident_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
