-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql-tamara.alwaysdata.net
-- Generation Time: Dec 23, 2026 at 10:14 AM
-- Server version: 11.8.10-MariaDB
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tamara_to_do_list`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `idCategory` tinyint(4) NOT NULL,
  `categoryName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`idCategory`, `categoryName`) VALUES
(1, 'Booking'),
(2, 'Transportation'),
(3, 'Sightseeing'),
(4, 'Shopping'),
(5, 'Dining');

-- --------------------------------------------------------

--
-- Table structure for table `companion`
--

CREATE TABLE `companion` (
  `idCompanion` tinyint(4) NOT NULL,
  `companionName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companion`
--

INSERT INTO `companion` (`idCompanion`, `companionName`) VALUES
(1, 'Solo'),
(2, 'Family'),
(3, 'Friends'),
(4, 'Partner'),
(5, 'Group Tour');

-- --------------------------------------------------------

--
-- Table structure for table `priority`
--

CREATE TABLE `priority` (
  `idPriority` tinyint(4) NOT NULL,
  `priorityName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `priority`
--

INSERT INTO `priority` (`idPriority`, `priorityName`) VALUES
(1, 'Low'),
(2, 'Normal'),
(3, 'High'),
(4, 'Urgent'),
(5, 'Critical');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `idStatus` tinyint(4) NOT NULL,
  `statusName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`idStatus`, `statusName`) VALUES
(1, 'Pending'),
(2, 'In Progress'),
(3, 'Completed'),
(4, 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `idTask` int(11) NOT NULL,
  `label` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `createdDate` date NOT NULL,
  `dueDate` date DEFAULT NULL,
  `idPriority` tinyint(4) NOT NULL,
  `idStatus` tinyint(4) NOT NULL,
  `idCompanion` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task`
--

INSERT INTO `task` (`idTask`, `label`, `description`, `createdDate`, `dueDate`, `idPriority`, `idStatus`, `idCompanion`) VALUES
(1, 'Book hotel in Paris', 'Reserve 3 nights near Eiffel Tower', '2026-05-01', '2026-05-10', 4, 3, 2),
(2, 'Buy flight tickets', 'Buy round trip tickets from Baku to Paris', '2026-05-01', '2026-05-08', 5, 3, 1),
(3, 'Prepare travel documents', 'Check passport, visa, insurance and printed reservations', '2026-05-02', '2026-05-07', 5, 3, 1),
(4, 'Plan Louvre visit', 'Choose date, opening hours and ticket price for Louvre Museum', '2026-05-03', '2026-05-12', 3, 1, 3),
(5, 'Create daily itinerary', 'Plan Eiffel Tower, Montmartre, Seine river and city walk', '2026-05-03', '2026-05-11', 3, 2, 3),
(6, 'Exchange money', 'Exchange AZN to EUR before departure', '2026-05-04', '2026-05-09', 4, 2, 1),
(7, 'Buy travel adapter', 'Buy European plug adapter and power bank', '2026-05-04', '2026-05-09', 2, 3, 1),
(8, 'Reserve airport transfer', 'Book taxi from airport to hotel', '2026-05-05', '2026-05-10', 3, 1, 2),
(9, 'Choose restaurants', 'Find affordable French restaurants near hotel', '2026-05-06', '2026-05-13', 2, 1, 4),
(10, 'Pack luggage', 'Prepare clothes, cosmetics, passport and medicine', '2026-05-06', '2026-05-14', 3, 2, 2),
(11, 'Cancel old hotel option', 'Cancel previous hotel reservation after choosing better hotel', '2026-05-02', '2026-05-06', 2, 4, 1),
(12, 'Book group tour to Versailles', 'Reserve guided tour for Versailles Palace', '2026-05-07', '2026-05-15', 4, 1, 5),
(13, 'Apply for VISA to the USA', 'Don\'t forget your idPasword', '2026-12-03', '2026-12-18', 2, 1, 4),
(14, 'Confirm Paris hotel reservation', 'Verify the hotel booking and check-in details.', '2026-12-20', '2026-12-24', 5, 3, 2),
(15, 'Check flight online check-in', 'Review flight details and complete online check-in.', '2026-12-20', '2026-12-24', 4, 2, 1),
(16, 'Book Louvre Museum tickets', 'Choose a suitable time slot and reserve museum tickets.', '2026-12-20', '2026-12-25', 3, 1, 3),
(17, 'Buy a European travel adapter', 'Purchase a suitable adapter for the trip.', '2026-12-20', '2026-12-26', 2, 1, 1),
(18, 'Reserve a Paris restaurant', 'Find and reserve a restaurant for dinner.', '2026-12-20', '2026-12-27', 2, 1, 4),
(19, 'Confirm airport transfer', 'Check the airport pickup time and transportation details.', '2026-12-20', '2026-12-28', 4, 1, 2),
(20, 'Prepare the daily sightseeing itinerary', 'Organize the Eiffel Tower, Louvre and Montmartre visits.', '2026-12-20', '2026-12-29', 3, 2, 3),
(21, 'Prepare the shopping checklist', 'List souvenirs and other items to purchase.', '2026-12-20', '2026-12-30', 2, 1, 2),
(22, 'Purchase travel insurance', 'Verify the insurance policy and coverage.', '2026-12-20', '2026-12-25', 5, 3, 1),
(23, 'Check public transportation passes', 'Compare metro pass options for the trip.', '2026-12-20', '2026-12-26', 1, 1, 5),
(24, 'Prepare the Louvre visit guide', 'Collect information about the museum highlights.', '2026-12-20', '2026-12-27', 1, 3, 4),
(25, 'Set a souvenir budget', 'Prepare a shopping budget for the trip.', '2026-12-20', '2026-12-28', 2, 2, 2),
(26, 'Prepare a restaurant shortlist', 'Find restaurants near the main sightseeing locations.', '2026-12-20', '2026-12-29', 3, 1, 3),
(27, 'Check hotel checkout arrangements', 'Confirm checkout time and luggage arrangements.', '2026-12-20', '2026-12-30', 4, 2, 4),
(28, 'Review group train tickets', 'Review the group transportation booking.', '2026-12-20', '2026-12-24', 5, 4, 5),
(29, 'Reserve a Seine River cruise', 'Check available cruise options and ticket details.', '2026-12-20', '2026-12-25', 3, 1, 4),
(30, 'Create a list of local cafés', 'Find cafés to visit during the Paris trip.', '2026-12-20', '2026-12-26', 1, 2, 1),
(31, 'Prepare travel essentials shopping list', 'List essential items needed before departure.', '2026-12-20', '2026-12-27', 2, 1, 5),
(32, 'Verify accommodation booking details', 'Double-check reservation information and confirmation.', '2026-12-20', '2026-12-28', 4, 3, 2),
(33, 'Plan meals for the arrival day', 'Choose a convenient place for the first meal.', '2026-12-20', '2026-12-29', 5, 1, 5),
(34, 'Test Paris Museum Visit', 'Visit the Musée d\'Orsay and explore its art collections.', '2026-12-20', '2026-12-31', 3, 3, 3),
(37, 'Testing ', 'This task is added for test', '2026-12-20', '2026-12-29', 1, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `task_category`
--

CREATE TABLE `task_category` (
  `idTask` int(11) NOT NULL,
  `idCategory` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task_category`
--

INSERT INTO `task_category` (`idTask`, `idCategory`) VALUES
(1, 1),
(3, 1),
(8, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(22, 1),
(27, 1),
(32, 1),
(37, 1),
(2, 2),
(8, 2),
(13, 2),
(15, 2),
(19, 2),
(23, 2),
(28, 2),
(4, 3),
(5, 3),
(12, 3),
(16, 3),
(20, 3),
(24, 3),
(29, 3),
(34, 3),
(6, 4),
(7, 4),
(10, 4),
(17, 4),
(21, 4),
(25, 4),
(31, 4),
(9, 5),
(18, 5),
(26, 5),
(30, 5),
(33, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`idCategory`);

--
-- Indexes for table `companion`
--
ALTER TABLE `companion`
  ADD PRIMARY KEY (`idCompanion`);

--
-- Indexes for table `priority`
--
ALTER TABLE `priority`
  ADD PRIMARY KEY (`idPriority`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`idStatus`);

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`idTask`),
  ADD KEY `idx_task_priority` (`idPriority`),
  ADD KEY `idx_task_status` (`idStatus`),
  ADD KEY `idx_task_companion` (`idCompanion`);

--
-- Indexes for table `task_category`
--
ALTER TABLE `task_category`
  ADD PRIMARY KEY (`idTask`,`idCategory`),
  ADD KEY `idx_task_category_category` (`idCategory`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `idCategory` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `companion`
--
ALTER TABLE `companion`
  MODIFY `idCompanion` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `priority`
--
ALTER TABLE `priority`
  MODIFY `idPriority` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `idStatus` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `idTask` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `task`
--
ALTER TABLE `task`
  ADD CONSTRAINT `fk_task_companion` FOREIGN KEY (`idCompanion`) REFERENCES `companion` (`idCompanion`),
  ADD CONSTRAINT `fk_task_priority` FOREIGN KEY (`idPriority`) REFERENCES `priority` (`idPriority`),
  ADD CONSTRAINT `fk_task_status` FOREIGN KEY (`idStatus`) REFERENCES `status` (`idStatus`);

--
-- Constraints for table `task_category`
--
ALTER TABLE `task_category`
  ADD CONSTRAINT `fk_task_category_category` FOREIGN KEY (`idCategory`) REFERENCES `category` (`idCategory`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_task_category_task` FOREIGN KEY (`idTask`) REFERENCES `task` (`idTask`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
