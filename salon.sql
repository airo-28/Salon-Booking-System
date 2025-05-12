-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 07:40 PM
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
-- Database: `salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(50) NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `created_at`, `role`) VALUES
(1, 'jdio', 'admin123', 'Jonald Duck', '2025-05-10 13:49:38', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_price` varchar(50) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(50) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `employee_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `service_name`, `service_price`, `customer_name`, `customer_email`, `customer_phone`, `appointment_date`, `appointment_time`, `status`, `completed_at`, `created_at`, `employee_id`) VALUES
(1, 'Premium Coloring', '₱2,500', 'Yosh', 'y.batula.111111@umindanao.edu.ph', '09695162882', '2025-05-26', '16:30:00', 'Approved', NULL, '2025-05-10 19:09:22', NULL),
(2, 'Premium Hair Color', '1200.00', 'Maria Santos', 'maria@example.com', '09171234567', '2023-08-20', '14:00:00', 'Completed', NULL, '2025-05-11 04:48:01', 1),
(3, 'Premium Coloring', '₱2,500', 'AIro', 'y@example.com', '123123123', '2025-05-24', '13:30:00', 'Approved', NULL, '2025-05-11 11:59:51', NULL),
(4, 'Premium Coloring', '₱2,500', 'Gwen', 'g@example.com', '2131214123', '2025-05-28', '16:30:00', 'Approved', NULL, '2025-05-11 12:00:05', NULL),
(5, 'Premium Coloring', '₱2,500', 'Annika', 'an@example.com', '2417858', '2025-05-14', '18:00:00', 'Approved', NULL, '2025-05-11 12:00:24', NULL),
(6, 'Premium Coloring', '₱2,500', 'Yeon', 'y@example.com', '31265483', '2025-05-14', '17:00:00', 'Approved', NULL, '2025-05-11 12:16:55', NULL),
(7, 'Premium Coloring', '₱2,500', 'Cheol', 'c@example.com', '9785654', '2025-05-31', '12:00:00', 'Rejected', NULL, '2025-05-11 12:17:39', NULL),
(8, 'Premium Coloring', '₱2,500', 'Jay', 'jayarzadon213@gmail.com', '534543534', '2025-07-17', '15:30:00', 'Approved', NULL, '2025-05-11 12:34:06', NULL),
(9, 'Premium Coloring', '₱2,500', 'Yosh', 'y.batula.111111@umindanao.edu.ph', '31265483', '2025-05-15', '13:00:00', 'Approved', NULL, '2025-05-11 12:34:24', NULL),
(10, 'Premium Coloring', '₱2,500', 'Ldaryaj', 'jdio@gmail.com', '09695162881', '2025-05-17', '09:30:00', 'Approved', NULL, '2025-05-11 12:34:33', NULL),
(11, 'Premium Coloring', '₱2,500', 'Dranreb Jay Arzadon', 'djarzadon@gmail.com', '09695162882', '2025-05-21', '12:30:00', 'Approved', NULL, '2025-05-11 12:34:42', NULL),
(12, 'Men&#039;s Grooming', '₱800', 'Gwem', 'd.arzadon.548554@umindanao.edu.ph', '12312', '2025-05-29', '15:00:00', 'Approved', NULL, '2025-05-11 12:54:41', NULL),
(13, 'Men&amp;#039;s Grooming', '₱800', 'Ldaryaj', 'jayarzadon213@gmail.com', '09695162881', '2025-05-27', '14:30:00', 'Approved', NULL, '2025-05-11 12:54:56', NULL),
(14, 'Men&amp;amp;#039;s Grooming', '₱800', 'Dranreb Jay Arzadon', 'djarzadon@gmail.com', '09695162882', '2025-05-15', '10:00:00', 'Approved', NULL, '2025-05-11 12:55:08', NULL),
(15, 'Underarm Wax', '₱600', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '09695162882', '2025-05-29', '15:00:00', 'Approved', NULL, '2025-05-11 13:03:40', NULL),
(16, 'Underarm Wax', '₱600', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '21312312', '2025-06-07', '09:00:00', 'Approved', NULL, '2025-05-11 13:03:54', NULL),
(17, 'Underarm Wax', '₱600', 'Gwem', 'g@example.com', '21312312', '2025-05-13', '17:30:00', 'Approved', NULL, '2025-05-11 13:05:46', NULL),
(18, 'Full Body Wax', '₱2,800', 'Dranreb Jay Arzadon', 'jdio@gmail.com', '21312312', '2025-05-16', '13:00:00', 'Approved', NULL, '2025-05-11 14:33:01', NULL),
(19, 'Full Body Wax', '₱2,800', 'Yosh', 'y.batula.111111@umindanao.edu.ph', '09695162881', '2025-05-13', '14:00:00', 'Approved', NULL, '2025-05-11 14:33:09', NULL),
(20, 'Root Touch-Up', '₱1,200', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '31265483', '2025-05-20', '13:30:00', 'Approved', NULL, '2025-05-11 15:13:19', NULL),
(21, 'Root Touch-Up', '₱1,200', 'Gwem', 'g@example.com', '2131214123', '2025-06-06', '16:00:00', 'Approved', NULL, '2025-05-11 15:13:29', NULL),
(22, 'Root Touch-Up', '₱1,200', 'Dranreb Jay Arzadon', 'd.arzadon.548554@umindanao.edu.ph', '09695162882', '2025-06-03', '16:00:00', 'Approved', NULL, '2025-05-11 15:13:39', NULL),
(23, 'Root Touch-Up', '₱1,200', 'Dranreb Jay Arzadon', 'd.arzadon.548554@umindanao.edu.ph', '31265483', '2025-06-13', '15:30:00', 'Approved', NULL, '2025-05-11 15:13:53', NULL),
(24, 'Root Touch-Up', '₱1,200', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '09695162881', '2025-05-21', '14:00:00', 'Approved', NULL, '2025-05-11 15:14:02', NULL),
(25, 'Root Touch-Up', '₱1,200', 'Ldaryaj', 'd.arzadon.548554@umindanao.edu.ph', '09695162881', '2025-05-14', '15:00:00', 'Approved', NULL, '2025-05-11 15:29:26', NULL),
(26, 'Root Touch-Up', '₱1,200', 'Yosh', 'y.batula.111111@umindanao.edu.ph', '2131214123', '2025-05-23', '16:30:00', 'Rejected', NULL, '2025-05-11 15:29:33', NULL),
(27, 'Root Touch-Up', '₱1,200', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '09695162882', '2025-05-28', '18:00:00', 'Approved', NULL, '2025-05-11 15:29:42', NULL),
(28, 'Men&#039;s Grooming', '₱800', 'Jay', 'jdio@gmail.com', '09695162882', '2025-05-22', '11:30:00', 'Completed', '2025-05-11 18:39:22', '2025-05-11 18:29:28', 1),
(29, 'Acne Solution', '₱1,800', 'Ldaryaj', 'jd@gmail.com', '09695162882', '2025-05-14', '13:00:00', 'Completed', '2025-05-11 18:46:19', '2025-05-11 18:46:02', 1),
(30, 'Acne Solution', '₱1,800', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '23543654645654', '2025-05-15', '16:00:00', 'Completed', '2025-05-11 18:51:40', '2025-05-11 18:51:21', 1),
(31, 'Acne Solution', '₱1,800', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '31265483', '2025-05-12', '14:30:00', 'Approved', NULL, '2025-05-12 01:22:35', 1),
(32, 'Acne Solution', '₱1,800', 'Gwen', 'gq@gmail.com', '21312312', '2025-05-12', '11:30:00', 'Approved', NULL, '2025-05-12 01:22:50', 1),
(33, 'Acne Solution', '₱1,800', 'Yosh', 'y.batula.111111@umindanao.edu.ph', '09695162881', '2025-05-12', '15:00:00', 'Approved', NULL, '2025-05-12 01:23:05', 1),
(34, 'Acne Solution', '₱1,800', 'Annika', 'an@example.com', '09695162882', '2025-05-12', '14:00:00', 'Approved', NULL, '2025-05-12 01:23:20', 1);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` varchar(100) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `full_name`, `role`, `contact`, `status`, `created_at`, `username`, `password`) VALUES
(1, 'Dranreb Jay', 'Hair Stylist', '09695162881', 'Active', '2025-05-10 13:48:37', 'drnrb', 'admin123'),
(2, 'Airo Parondo', 'Massage Therapist', '09171234567', 'Active', '2025-05-10 19:46:27', 'airo', 'admin123'),
(3, 'Gwen Peralta', 'Esthetician', '09182345678', 'Active', '2025-05-10 19:46:27', 'gwen', 'admin123'),
(4, 'Annika Lois', 'Hair Stylist', '09171234534', 'Active', '2025-05-12 07:45:05', 'annika', '$2y$10$HgdVw9P0BWip0OJWziBlP.nndoBf6JDtVuezAX1Txjvby2vKai70G'),
(5, 'Julie Anne', 'Massage Therapist', '09123456789', 'Active', '2025-05-12 08:02:19', 'juls', '$2y$10$4pZSFLJhCqstYnqPOzTUy.E6495A/GMdoEZ14sYNWOWLKaadIEfBy');

-- --------------------------------------------------------

--
-- Table structure for table `employee_schedules`
--

CREATE TABLE `employee_schedules` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `work_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` varchar(50) DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_schedules`
--

INSERT INTO `employee_schedules` (`id`, `employee_id`, `work_date`, `start_time`, `end_time`, `status`, `created_at`) VALUES
(1, 1, '2025-05-12', '09:00:00', '17:00:00', 'Booked', '2025-05-12 01:27:11'),
(2, 1, '2025-05-13', '10:00:00', '18:00:00', 'Available', '2025-05-12 01:27:11'),
(3, 1, '2025-05-14', '09:00:00', '17:00:00', 'Available', '2025-05-12 01:27:11'),
(4, 1, '2025-05-15', '12:00:00', '20:00:00', 'Available', '2025-05-12 01:27:11'),
(5, 1, '2025-05-16', '09:00:00', '17:00:00', 'Available', '2025-05-12 01:27:11'),
(6, 1, '2025-05-19', '09:00:00', '17:00:00', 'Available', '2025-05-12 01:27:11'),
(7, 1, '2025-05-20', '10:00:00', '18:00:00', 'Available', '2025-05-12 01:27:11'),
(8, 1, '2025-05-21', '09:00:00', '17:00:00', 'Available', '2025-05-12 01:27:11'),
(9, 1, '2025-05-22', '12:00:00', '20:00:00', 'Available', '2025-05-12 01:27:11'),
(10, 1, '2025-05-23', '09:00:00', '17:00:00', 'Available', '2025-05-12 01:27:11'),
(11, 2, '2025-05-12', '10:00:00', '18:00:00', 'Available', '2025-05-12 01:27:11'),
(12, 2, '2025-05-13', '11:00:00', '19:00:00', 'Booked', '2025-05-12 01:27:11'),
(13, 2, '2025-05-14', '13:00:00', '21:00:00', 'Available', '2025-05-12 01:27:11'),
(14, 2, '2025-05-15', '10:00:00', '18:00:00', 'Available', '2025-05-12 01:27:11'),
(15, 2, '2025-05-17', '09:00:00', '15:00:00', 'Available', '2025-05-12 01:27:11'),
(16, 2, '2025-05-19', '10:00:00', '18:00:00', 'Available', '2025-05-12 01:27:11'),
(17, 2, '2025-05-20', '11:00:00', '19:00:00', 'Available', '2025-05-12 01:27:11'),
(18, 2, '2025-05-21', '13:00:00', '21:00:00', 'Available', '2025-05-12 01:27:11'),
(19, 2, '2025-05-22', '10:00:00', '18:00:00', 'Available', '2025-05-12 01:27:11'),
(20, 2, '2025-05-24', '09:00:00', '15:00:00', 'Available', '2025-05-12 01:27:11'),
(21, 3, '2025-05-12', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(22, 3, '2025-05-13', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(23, 3, '2025-05-14', '12:00:00', '20:00:00', 'Booked', '2025-05-12 01:27:11'),
(24, 3, '2025-05-15', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(25, 3, '2025-05-16', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(26, 3, '2025-05-19', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(27, 3, '2025-05-20', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(28, 3, '2025-05-21', '12:00:00', '20:00:00', 'Available', '2025-05-12 01:27:11'),
(29, 3, '2025-05-22', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(30, 3, '2025-05-23', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `reorder_level` int(11) DEFAULT 5,
  `unit` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `supplier_id` int(11) DEFAULT NULL,
  `last_restocked_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `stock`, `reorder_level`, `unit`, `created_at`, `supplier_id`, `last_restocked_at`) VALUES
(1, 'Silkskin Hard Wax', 'Waxing', 100, 10, 'g', '2025-05-11 17:12:26', 1, NULL),
(2, 'Pre-wax Cleanser', 'Waxing', 50, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(3, 'Post-wax Soothing Oil', 'Waxing', 50, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(4, 'Disposable Gloves', 'Consumables', 200, 20, 'pairs', '2025-05-11 17:12:26', 2, NULL),
(5, 'Waxing Strips', 'Waxing', 300, 30, 'pieces', '2025-05-11 17:12:26', 1, NULL),
(6, 'Facial Wax (Sensitive Skin)', 'Waxing', 50, 5, 'g', '2025-05-11 17:12:26', 1, NULL),
(7, 'Wooden Applicator Sticks', 'Tools', 200, 20, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(8, 'Soothing Gel', 'Skincare', 60, 10, 'ml', '2025-05-11 17:12:26', 1, NULL),
(9, 'Alcohol Wipes', 'Sanitizer', 100, 10, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(10, 'Cotton Pads', 'Consumables', 300, 30, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(11, 'Full Body Wax', 'Waxing', 50, 5, 'g', '2025-05-11 17:12:26', 1, NULL),
(12, 'Wax Heater Cartridges', 'Equipment', 20, 5, 'units', '2025-05-11 17:12:26', 3, NULL),
(13, 'Pre-wax Oil', 'Waxing', 40, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(14, 'After-wax Lotion', 'Skincare', 50, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(15, 'Chemical Peel Solution', 'Facial', 30, 5, 'ml', '2025-05-11 17:12:26', 3, NULL),
(16, 'Neutralizer Solution', 'Facial', 30, 5, 'ml', '2025-05-11 17:12:26', 4, NULL),
(17, 'Post-peel Moisturizer', 'Facial', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(18, 'Face Towels', 'Consumables', 100, 10, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(19, 'Facial Cleanser', 'Facial', 50, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(20, 'Exfoliating Scrub', 'Facial', 40, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(21, 'Facial Mask (Luxury Line)', 'Facial', 30, 5, 'pieces', '2025-05-11 17:12:26', 1, NULL),
(22, 'Serum (Anti-aging)', 'Facial', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(23, 'Facial Massage Cream', 'Facial', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(24, 'Moisturizer', 'Facial', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(25, 'Acne Cleanser', 'Acne Treatment', 62, 5, 'ml', '2025-05-11 17:12:26', 4, '2025-05-11 18:48:11'),
(26, 'Salicylic Acid Toner', 'Acne Treatment', 26, 5, 'ml', '2025-05-11 17:12:26', 4, NULL),
(27, 'Clay Mask', 'Acne Treatment', 23, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(28, 'Extraction Tools', 'Tools', 6, 2, 'sets', '2025-05-11 17:12:26', 2, NULL),
(29, 'Hair Mousse / Texturizer', 'Hair Styling', 26, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(30, 'Hair Spray (Extra Hold)', 'Hair Styling', 26, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(31, 'Hair Pins / Clamps', 'Hair Styling', 200, 20, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(32, 'Shine Serum', 'Hair Styling', 25, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(33, 'Shampoo', 'Hair Care', 60, 10, 'ml', '2025-05-11 17:12:26', 1, NULL),
(34, 'Hair Clipper Oil', 'Tools', 10, 2, 'ml', '2025-05-11 17:12:26', 2, NULL),
(35, 'Hair Styling Gel or Wax', 'Hair Styling', 40, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(36, 'Aftershave Balm', 'Skin Care', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(37, 'Sanitizing Spray', 'Sanitizer', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(38, 'Hair Color Cream', 'Hair Coloring', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(39, 'Developer (6% or 9%)', 'Hair Coloring', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(40, 'Mixing Bowl and Brush', 'Tools', 10, 2, 'sets', '2025-05-11 17:12:26', 2, NULL),
(41, 'Color-Safe Shampoo', 'Hair Care', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(42, 'Color-Safe Conditioner', 'Hair Care', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(43, 'Microdermabrasion Crystals / Tips', 'Facial', 10, 2, 'sets', '2025-05-11 17:12:26', 3, NULL),
(44, 'Cleanser', 'Facial', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(45, 'Toner', 'Facial', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(46, 'Soothing Cream', 'Facial', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(47, 'Gauze Pads', 'Consumables', 100, 10, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(48, 'Hydrating Serum', 'Facial', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(49, 'Eye Shield Pads', 'Consumables', 50, 5, 'pairs', '2025-05-11 17:12:26', 2, NULL),
(50, 'LED Machine Gel', 'Facial', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(51, 'Brightening Serum', 'Facial', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(52, 'Face Mask (Glow Boost)', 'Facial', 20, 5, 'pieces', '2025-05-11 17:12:26', 1, NULL),
(53, 'Clarifying Shampoo', 'Hair Treatment', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(54, 'Keratin Treatment Cream', 'Hair Treatment', 20, 5, 'ml', '2025-05-11 17:12:26', 4, NULL),
(55, 'Heat Protectant Spray', 'Hair Treatment', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(56, 'Comb and Brushes', 'Tools', 10, 2, 'sets', '2025-05-11 17:12:26', 2, NULL),
(57, 'Hair Bonding Glue or Tape', 'Hair Extensions', 15, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(58, 'Scalp Cleanser', 'Hair Extensions', 10, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(59, 'Hair Serum', 'Hair Extensions', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(60, 'Heat Protector', 'Hair Extensions', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(61, 'Root Touch-up Hair Dye', 'Hair Coloring', 30, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(62, 'Hair Sectioning Clips', 'Tools', 20, 5, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(63, 'Underarm Wax (Sensitive Type)', 'Waxing', 30, 5, 'g', '2025-05-11 17:12:26', 1, NULL),
(64, 'Cleansing Wipes', 'Waxing', 50, 5, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(65, 'Back Wax (Hard or Strip Wax)', 'Waxing', 30, 5, 'g', '2025-05-11 17:12:26', 4, NULL),
(66, 'Large Wax Strips', 'Waxing', 100, 10, 'pieces', '2025-05-11 17:12:26', 2, NULL),
(67, 'Leg Wax (Strip Wax)', 'Waxing', 30, 5, 'g', '2025-05-11 17:12:26', 1, NULL),
(68, 'Wax Heater Roll-on', 'Tools', 10, 2, 'units', '2025-05-11 17:12:26', 3, NULL),
(69, 'Cleansing Lotion', 'Skincare', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(70, 'Post-wax Cream', 'Skincare', 20, 5, 'ml', '2025-05-11 17:12:26', 1, NULL),
(71, 'Waxing Strips (large)', 'Waxing', 100, 10, 'pieces', '2025-05-11 17:12:26', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `restocks`
--

CREATE TABLE `restocks` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `restocked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `restocked_by` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restocks`
--

INSERT INTO `restocks` (`id`, `product_id`, `quantity`, `restocked_at`, `restocked_by`, `supplier_id`) VALUES
(1, 1, 50, '2025-05-11 17:17:29', 1, 1),
(2, 2, 50, '2025-05-11 17:17:29', 2, 2),
(3, 3, 50, '2025-05-11 17:17:29', 3, 3),
(4, 4, 50, '2025-05-11 17:17:29', 1, 4),
(5, 5, 50, '2025-05-11 17:17:29', 2, 1),
(6, 6, 50, '2025-05-11 17:17:29', 3, 2),
(7, 7, 50, '2025-05-11 17:17:29', 1, 3),
(8, 8, 50, '2025-05-11 17:17:29', 2, 4),
(9, 9, 50, '2025-05-11 17:17:29', 3, 1),
(10, 10, 50, '2025-05-11 17:17:29', 1, 1),
(11, 11, 50, '2025-05-11 17:17:29', 2, 2),
(12, 12, 50, '2025-05-11 17:17:29', 3, 2),
(13, 13, 50, '2025-05-11 17:17:29', 1, 2),
(14, 14, 50, '2025-05-11 17:17:29', 2, 1),
(15, 15, 50, '2025-05-11 17:17:29', 3, 3),
(16, 16, 50, '2025-05-11 17:17:29', 1, 3),
(17, 17, 50, '2025-05-11 17:17:29', 2, 3),
(18, 18, 50, '2025-05-11 17:17:29', 1, 1),
(19, 19, 50, '2025-05-11 17:17:29', 3, 1),
(20, 20, 50, '2025-05-11 17:17:29', 1, 4),
(21, 21, 50, '2025-05-11 17:17:29', 2, 4),
(22, 22, 50, '2025-05-11 17:17:29', 1, 2),
(23, 23, 50, '2025-05-11 17:17:29', 3, 2),
(24, 24, 50, '2025-05-11 17:17:29', 1, 1),
(25, 25, 50, '2025-05-11 17:17:29', 3, 1),
(26, 26, 50, '2025-05-11 17:17:29', 3, 2),
(27, 27, 50, '2025-05-11 17:17:29', 2, 2),
(28, 28, 50, '2025-05-11 17:17:29', 1, 2),
(29, 29, 50, '2025-05-11 17:17:29', 1, 3),
(30, 30, 50, '2025-05-11 17:17:29', 1, 3),
(31, 31, 50, '2025-05-11 17:17:29', 2, 3),
(32, 32, 50, '2025-05-11 17:17:29', 2, 3),
(33, 33, 50, '2025-05-11 17:17:29', 2, 4),
(34, 34, 50, '2025-05-11 17:17:29', 1, 4),
(35, 35, 50, '2025-05-11 17:17:29', 1, 4),
(36, 36, 50, '2025-05-11 17:17:29', 1, 1),
(37, 37, 50, '2025-05-11 17:17:29', 3, 2),
(38, 38, 50, '2025-05-11 17:17:29', 3, 2),
(39, 39, 50, '2025-05-11 17:17:29', 2, 1),
(40, 40, 50, '2025-05-11 17:17:29', 2, 2),
(41, 41, 50, '2025-05-11 17:17:29', 3, 3),
(42, 42, 50, '2025-05-11 17:17:29', 1, 3),
(43, 43, 50, '2025-05-11 17:17:29', 2, 3),
(44, 44, 50, '2025-05-11 17:17:29', 2, 3),
(45, 45, 50, '2025-05-11 17:17:29', 1, 4),
(46, 46, 50, '2025-05-11 17:17:29', 2, 4),
(47, 47, 50, '2025-05-11 17:17:29', 2, 4),
(48, 48, 50, '2025-05-11 17:17:29', 2, 1),
(49, 49, 50, '2025-05-11 17:17:29', 2, 4),
(50, 50, 50, '2025-05-11 17:17:29', 3, 4),
(53, 25, 10, '2025-05-11 17:44:12', 1, 1),
(55, 25, 2, '2025-05-11 18:48:11', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `category`, `description`, `price`, `duration`, `image`, `created_at`) VALUES
(4, 'Brazilian Wax', 'Silkskin Waxing', 'Expert bikini waxing with attention to hygiene, comfort, and smooth results.', 1500.00, '45 mins', 'legwax.jpg', '2025-05-10 19:34:34'),
(5, 'Facial Waxing', 'Silkskin Waxing', 'Gentle, precise waxing for eyebrows, upper lip, chin, and jawline.', 2800.00, '30 mins', 'underarm.jpg', '2025-05-10 19:34:34'),
(6, 'Full Body Wax', 'Silkskin Waxing', 'Complete hair removal from head to toe for smooth, flawless skin.', 2800.00, '1.5 hours', 'bikini.jpg', '2025-05-10 19:34:34'),
(7, 'Chemical Peel', 'Dermaglow Therapy', 'Renews skin for a smoother, brighter glow.', 3000.00, '45 mins', 'facial.jpg', '2025-05-10 19:34:34'),
(8, 'Luxury Facial', 'Dermaglow Therapy', 'Firms skin and reduces fine lines.', 2500.00, '75 mins', 'acne.jpg', '2025-05-10 19:34:34'),
(9, 'Acne Solution', 'Dermaglow Therapy', 'Deep cleansing and acne-targeting formula.', 1800.00, '60 mins', 'peel.jpg', '2025-05-10 19:34:34'),
(10, 'Bridal Styling', 'Hairstyling Excellence', 'Full bridal hair prep, including trial, styling, and on-the-day touch-ups for your big moment.', 5000.00, '3 hours', 'haircut.jpg', '2025-05-10 19:42:09'),
(11, 'Mens Grooming', 'Hairstyling Excellence', 'Precision cuts and styling tailored for the modern gentleman.', 800.00, '45 mins', 'haircolor.jpg', '2025-05-10 19:42:09'),
(12, 'Premium Coloring', 'Hairstyling Excellence', 'Expert color transformation using top-tier dyes for vibrant, long-lasting results.', 2500.00, '2.5 hours', 'blowout.jpg', '2025-05-10 19:42:09'),
(18, 'Microdermabrasion', 'Dermaglow Therapy', 'Gently exfoliates to reveal fresh skin.', 2200.00, '45 mins', NULL, '2025-05-11 15:50:41'),
(19, 'LED Therapy', 'Dermaglow Therapy', 'Boosts collagen and calms inflammation.', 1500.00, '30 mins', NULL, '2025-05-11 15:53:44'),
(20, 'Bridal Glow', 'Dermaglow Therapy', ' Radiant skin prep for your big day.', 5000.00, '90 mins', NULL, '2025-05-11 15:54:23'),
(21, 'Keratin Treatment', 'Hairstyling Excellence', 'Intense smoothing therapy that eliminates frizz and restores shine and manageability.', 4500.00, '2.5 hours', NULL, '2025-05-11 16:00:36'),
(22, 'Hair Extensions', 'Hairstyling Excellence', 'Professional-grade hair extension installation for added volume and length.', 7000.00, '2 hours', NULL, '2025-05-11 16:01:20'),
(23, 'Root Touch-Up', 'Hairstyling Excellence', 'Quick and precise color retouch to maintain seamless hair color from root to tip.', 1200.00, '1 hour', NULL, '2025-05-11 16:01:48'),
(24, 'Underarm Wax', 'Silkskin Waxing', 'Quick and effective underarm hair removal with long-lasting smoothness.', 600.00, '15 mins', NULL, '2025-05-11 16:09:13'),
(25, 'Mens Back Wax', 'Silkskin Waxing', 'Targeted grooming service to remove unwanted back hair with minimal discomfort.', 1200.00, '45 mins', NULL, '2025-05-11 16:09:44'),
(26, 'Leg Wax Package', 'Silkskin Waxing', 'Full leg waxing for soft, smooth skin from thigh to ankle.', 1800.00, '45 mins', NULL, '2025-05-11 16:10:12');

-- --------------------------------------------------------

--
-- Table structure for table `service_products`
--

CREATE TABLE `service_products` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity_used` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_products`
--

INSERT INTO `service_products` (`id`, `service_id`, `product_id`, `quantity_used`) VALUES
(54, 4, 1, 10.00),
(55, 4, 2, 5.00),
(56, 4, 3, 5.00),
(57, 4, 4, 2.00),
(58, 4, 5, 10.00),
(59, 5, 6, 5.00),
(60, 5, 7, 5.00),
(61, 5, 8, 3.00),
(62, 5, 9, 3.00),
(63, 5, 10, 5.00),
(64, 6, 11, 20.00),
(65, 6, 12, 3.00),
(66, 6, 13, 3.00),
(67, 6, 14, 3.00),
(68, 6, 15, 10.00),
(69, 7, 16, 2.00),
(70, 7, 17, 1.00),
(71, 7, 18, 1.00),
(72, 7, 19, 1.00),
(73, 7, 20, 2.00),
(74, 8, 21, 1.00),
(75, 8, 22, 1.00),
(76, 8, 23, 1.00),
(77, 8, 24, 2.00),
(78, 8, 25, 1.00),
(79, 9, 26, 2.00),
(80, 9, 27, 1.00),
(81, 9, 28, 2.00),
(82, 9, 29, 2.00),
(83, 9, 30, 2.00),
(84, 10, 31, 2.00),
(85, 10, 32, 1.00),
(86, 10, 33, 1.00),
(87, 10, 34, 1.00),
(88, 10, 35, 1.00),
(89, 11, 36, 1.00),
(90, 11, 37, 1.00),
(91, 11, 38, 1.00),
(92, 11, 39, 1.00),
(93, 11, 40, 1.00),
(94, 12, 41, 2.00),
(95, 12, 42, 1.00),
(96, 12, 43, 1.00),
(97, 12, 44, 1.00),
(98, 12, 45, 1.00),
(99, 18, 46, 1.00),
(100, 18, 47, 1.00),
(101, 18, 48, 1.00),
(102, 18, 49, 1.00),
(103, 18, 50, 1.00);

-- --------------------------------------------------------

--
-- Table structure for table `service_reports`
--

CREATE TABLE `service_reports` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `service_name` varchar(255) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `service_status` varchar(50) DEFAULT NULL,
  `revenue` decimal(10,2) DEFAULT NULL,
  `report_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_reports`
--

INSERT INTO `service_reports` (`id`, `booking_id`, `service_name`, `customer_name`, `employee_name`, `service_status`, `revenue`, `report_date`) VALUES
(1, 2, 'Premium Hair Color', 'Maria Santos', 'Dranreb Jay', 'Completed', 1200.00, '2025-05-11'),
(2, 2, 'Premium Hair Color', 'Maria Santos', 'Dranreb Jay', 'Completed', 1200.00, '2025-05-11'),
(3, 2, 'Premium Hair Color', 'Maria Santos', 'Dranreb Jay', 'Completed', 1200.00, '2025-05-11');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_info` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_info`) VALUES
(1, 'Beauty Supply Co.', 'contact@beautysupply.com, (02) 8123-4567'),
(2, 'Haircare Philippines', 'sales@haircareph.com, 0917-123-4567'),
(3, 'Cosmetic Imports Inc.', 'info@cosmeticimports.ph, (02) 8234-5678'),
(4, 'Professional Salon Essentials', 'orders@salonessentials.ph, 0918-987-6543');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `employee_schedules`
--
ALTER TABLE `employee_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `restocks`
--
ALTER TABLE `restocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `restocked_by` (`restocked_by`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_products`
--
ALTER TABLE `service_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `service_products_ibfk_1` (`service_id`);

--
-- Indexes for table `service_reports`
--
ALTER TABLE `service_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employee_schedules`
--
ALTER TABLE `employee_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `restocks`
--
ALTER TABLE `restocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `service_products`
--
ALTER TABLE `service_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `service_reports`
--
ALTER TABLE `service_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `employee_schedules`
--
ALTER TABLE `employee_schedules`
  ADD CONSTRAINT `employee_schedules_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `restocks`
--
ALTER TABLE `restocks`
  ADD CONSTRAINT `restocks_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `restocks_ibfk_2` FOREIGN KEY (`restocked_by`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `restocks_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `service_products`
--
ALTER TABLE `service_products`
  ADD CONSTRAINT `service_products_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `service_reports`
--
ALTER TABLE `service_reports`
  ADD CONSTRAINT `service_reports_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
