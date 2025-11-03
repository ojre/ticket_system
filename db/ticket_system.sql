-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 07:29 AM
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
-- Database: `ticket_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` varchar(100) NOT NULL,
  `problem_description` text NOT NULL,
  `requested_by` varchar(100) NOT NULL,
  `department` enum('HR','ENGOPS','ENGSUPP','ACCTNG&ADMIN','PURCHASING','WAREHOUSE','PDD') NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `current_status` enum('Open','Closed','In Progress','Resolved') NOT NULL,
  `subcategory` varchar(100) DEFAULT NULL,
  `priority_level` enum('Low','Medium','High','Critical') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `it_assigned_to` enum('Erjo','Josie') NOT NULL,
  `remarks` text DEFAULT NULL,
  `ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`ticket_id`, `problem_description`, `requested_by`, `department`, `category`, `current_status`, `subcategory`, `priority_level`, `created_at`, `it_assigned_to`, `remarks`, `ID`) VALUES
('IT25-0004', 'Laptop', 'Angel', 'ENGOPS', 'Laptop', 'Open', 'hardwar', 'Critical', '2025-10-26 17:27:16', 'Erjo', 'On-going', 4),
('IT25-0005', 'No internet', 'Ashra', 'ENGOPS', 'Laptop', 'Closed', 'internet', 'High', '2025-10-26 17:27:45', 'Erjo', '', 5),
('IT25-0006', 'Slow Computer', 'Elma Masula', 'ACCTNG&ADMIN', 'Desktop', 'Closed', 'Slow', 'Critical', '2025-10-26 17:28:54', 'Erjo', 'Repaired', 6),
('IT25-0007', 'Microsoft Office Expired', 'Karen', 'HR', 'Desktop', 'Closed', 'Software', 'Medium', '2025-10-26 17:58:59', 'Josie', '', 7),
('IT25-0008', 'no internet', 'Karen', 'HR', 'Internet', 'Closed', '', 'Critical', '2025-10-28 06:08:38', 'Erjo', 'may need ako ichat na order na food. Busog na.', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
