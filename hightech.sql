-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 12, 2026 at 12:23 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hightech`
--

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int NOT NULL,
  `doctor_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `contact_number` varchar(15) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `doctor_id`, `full_name`, `specialization`, `contact_number`, `consultation_fee`) VALUES
(1, 'DOC001', 'Dr. Rajesh Sharma', 'General Physician', '9876543210', 100.00),
(2, 'DOC002', 'Dr. Neha Verma', 'Pathologist', '9898989898', 100.00),
(3, 'DOC003', 'Dr. Amit Kumar', 'Diabetologist', '9123456780', 100.00),
(4, 'DOC004', 'Dr. Pooja Singh', 'Cardiologist', '9812345678', 100.00),
(5, 'DOC005', 'Dr. Anil Mehta', 'Orthopedic Surgeon', '9765432109', 100.00),
(6, 'DOC006', 'Dr. Kavita Rao', 'Gynecologist', '9887766554', 100.00),
(7, 'DOC007', 'Dr. Suresh Iyer', 'Radiologist', '9900112233', 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `opd_tickets`
--

CREATE TABLE `opd_tickets` (
  `id` int NOT NULL,
  `ticket_no` varchar(50) NOT NULL,
  `patient_id` int NOT NULL,
  `doctor_id` int NOT NULL,
  `consultation_fee` decimal(10,2) NOT NULL,
  `payment_mode` enum('Cash','UPI','Bank Transfer','Card','Others') NOT NULL,
  `payment_status` enum('Paid','Unpaid') DEFAULT 'Paid',
  `payment_amount` decimal(10,2) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `symptoms` text,
  `diagnosis` text,
  `prescription` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `opd_tickets`
--

INSERT INTO `opd_tickets` (`id`, `ticket_no`, `patient_id`, `doctor_id`, `consultation_fee`, `payment_mode`, `payment_status`, `payment_amount`, `visit_date`, `visit_time`, `symptoms`, `diagnosis`, `prescription`, `created_at`) VALUES
(1, 'OPD-20260112-0001', 1, 3, 100.00, 'Cash', 'Paid', 100.00, '2026-01-12', '11:18:33', 'jhsdbfjh', NULL, NULL, '2026-01-12 11:18:33'),
(2, 'OPD-20260112-0002', 1, 5, 100.00, 'UPI', 'Paid', 100.00, '2026-01-12', '11:22:00', 'jhvjhv', 'yes', 'yes', '2026-01-12 11:22:02'),
(3, 'OPD-20260112-0003', 3, 3, 100.00, 'Cash', 'Paid', 100.00, '2026-01-12', '12:17:43', 'jhvjh', NULL, NULL, '2026-01-12 12:17:43'),
(4, 'OPD-20260112-0004', 1, 4, 100.00, 'Bank Transfer', 'Paid', 100.00, '2026-01-12', '12:20:07', '', NULL, NULL, '2026-01-12 12:20:07'),
(5, 'OPD-20260112-0005', 1, 4, 100.00, 'Bank Transfer', 'Paid', 100.00, '2026-01-12', '12:21:28', '', NULL, NULL, '2026-01-12 12:21:28'),
(6, 'OPD-20260112-0006', 1, 4, 100.00, 'Bank Transfer', 'Paid', 100.00, '2026-01-12', '12:21:43', '', NULL, NULL, '2026-01-12 12:21:43'),
(7, 'OPD-20260112-0007', 3, 4, 100.00, 'Bank Transfer', 'Paid', 100.00, '2026-01-12', '12:22:43', '', NULL, NULL, '2026-01-12 12:22:43');

-- --------------------------------------------------------

--
-- Table structure for table `opd_ticket_sequence`
--

CREATE TABLE `opd_ticket_sequence` (
  `id` int NOT NULL,
  `last_number` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `opd_ticket_sequence`
--

INSERT INTO `opd_ticket_sequence` (`id`, `last_number`, `created_at`) VALUES
(1, 7, '2026-01-12 11:12:47');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int NOT NULL,
  `uhid` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `aadhar_number` varchar(12) NOT NULL,
  `pan_number` varchar(10) DEFAULT NULL,
  `abha_number` varchar(17) DEFAULT NULL,
  `mobile_number` varchar(10) NOT NULL,
  `ration_card` varchar(20) DEFAULT NULL,
  `address` text,
  `pin_code` varchar(6) DEFAULT NULL,
  `registration_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Active','Inactive','Deleted') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `uhid`, `name`, `father_name`, `dob`, `gender`, `aadhar_number`, `pan_number`, `abha_number`, `mobile_number`, `ration_card`, `address`, `pin_code`, `registration_date`, `status`) VALUES
(1, 'HMH-bbs-000001', 'Khursid', 'rajat', '2025-12-08', 'Male', '677551127378', 'KCGPH7437M', '', '0637166438', 'gugiuguhj', 'At-kuhunda,po-kuhunda,via-kuanpal, ps-mahanga,dist-cuttack, odisha,india,pin-754204', '754204', '2026-01-12 10:48:01', 'Active'),
(2, 'HMH-BBS-000002', 'user2', 'userfather', '2017-02-01', 'Male', '688775548965', 'KFYEK7496M', '', '7777777771', '', 'At-kuhunda,po-kuhunda,via-kuanpal, ps-mahanga,dist-cuttack, odisha,india,pin-754204', '777777', '2026-01-12 10:58:14', 'Active'),
(3, 'HMH-BBS-000003', 'Khursid', 'rajat', '2025-12-24', 'Female', '677551127327', 'KCGPH7594M', '', '0637166438', '', 'At-kuhunda,po-kuhunda,via-kuanpal, ps-mahanga,dist-cuttack, odisha,india,pin-754204', '754204', '2026-01-12 12:16:55', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `uhid_sequence`
--

CREATE TABLE `uhid_sequence` (
  `id` int NOT NULL,
  `last_number` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `uhid_sequence`
--

INSERT INTO `uhid_sequence` (`id`, `last_number`, `created_at`) VALUES
(1, 3, '2026-01-12 10:45:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'admin@gmail.com', 'admin@gmail.com', '$2y$10$i7qav0e67Y6.VupTMmlmRO0liIbdt3EGls7NVVNV2yBAtglBUWx9O', '2026-01-12 10:21:51'),
(2, 'res', 'res@gmail.com', '$2y$10$hxAO.g9iIwRrYgrVefa7Au/VW6vOLCymnoL0HpKGbab2LLht3a3hu', '2026-01-12 12:08:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `opd_tickets`
--
ALTER TABLE `opd_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_no` (`ticket_no`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `idx_ticket` (`ticket_no`),
  ADD KEY `idx_visit_date` (`visit_date`),
  ADD KEY `idx_patient` (`patient_id`);

--
-- Indexes for table `opd_ticket_sequence`
--
ALTER TABLE `opd_ticket_sequence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uhid` (`uhid`),
  ADD UNIQUE KEY `aadhar_number` (`aadhar_number`),
  ADD KEY `idx_aadhar` (`aadhar_number`),
  ADD KEY `idx_mobile` (`mobile_number`),
  ADD KEY `idx_uhid` (`uhid`);

--
-- Indexes for table `uhid_sequence`
--
ALTER TABLE `uhid_sequence`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `opd_tickets`
--
ALTER TABLE `opd_tickets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `opd_ticket_sequence`
--
ALTER TABLE `opd_ticket_sequence`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `uhid_sequence`
--
ALTER TABLE `uhid_sequence`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `opd_tickets`
--
ALTER TABLE `opd_tickets`
  ADD CONSTRAINT `opd_tickets_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `opd_tickets_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
