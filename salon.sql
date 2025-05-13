-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 09:41 PM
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
(31, 'Acne Solution', '₱1,800', 'Airo Parondo', 'a.parondo.549789@umindanao.edu.ph', '31265483', '2025-05-12', '14:30:00', 'Cancelled', NULL, '2025-05-12 01:22:35', 1),
(32, 'Acne Solution', '₱1,800', 'Gwen', 'gq@gmail.com', '21312312', '2025-05-12', '11:30:00', 'Cancelled', NULL, '2025-05-12 01:22:50', 1),
(33, 'Acne Solution', '₱1,800', 'Yosh', 'y.batula.111111@umindanao.edu.ph', '09695162881', '2025-05-12', '15:00:00', 'Cancelled', NULL, '2025-05-12 01:23:05', 1),
(34, 'Acne Solution', '₱1,800', 'Annika', 'an@example.com', '09695162882', '2025-05-12', '14:00:00', 'Cancelled', NULL, '2025-05-12 01:23:20', 1),
(35, 'Hair Coloring', '2250.00', 'Airo Parondo', 'airo@gmail.com', '09695162882', '2025-05-26', '17:00:00', 'Completed', '2025-05-13 18:53:27', '2025-05-13 17:53:41', 1);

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
(5, 'Julie Anne', 'Massage Therapist', '09123456789', 'Active', '2025-05-12 08:02:19', 'juls', '$2y$10$4pZSFLJhCqstYnqPOzTUy.E6495A/GMdoEZ14sYNWOWLKaadIEfBy'),
(7, 'Yosh Batula', 'Esthetician', '09171234534', 'Active', '2025-05-12 18:14:56', 'yosh', '$2y$10$2cWAUmCI2AebRG/OZhCoJOYWVp58pRbxn0/fkJkC8GGAhqJzSTi42'),
(9, 'Ryan Jay', 'Hair Stylist', '09171234567', 'Active', '2025-05-12 18:16:46', 'ryan', '$2y$10$dN6b0SoRVb7qQ7QPG1ItyObPorRhKq6hlheaUJya0XQg0OdRH7VgC'),
(11, 'Fletcher Malazartes', 'Esthetician', '09123456783', 'Inactive', '2025-05-12 18:19:15', 'fletcher', '$2y$10$fph67SvpGd2isi9YNlvheeTzQ/O6VN2HF8Lyee5QOwQE2/0AfIXi.');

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
(30, 3, '2025-05-23', '08:00:00', '16:00:00', 'Available', '2025-05-12 01:27:11'),
(31, 4, '2025-05-14', '06:51:00', '18:05:00', 'Available', '2025-05-13 18:05:49');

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
(1, 'Hair Mousse', 'Hair', 20, 5, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(2, 'Heat Protectant Spray', 'Hair', 25, 5, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(3, 'Hair Gel', 'Hair', 15, 5, 'jar', '2025-05-13 15:37:30', NULL, NULL),
(4, 'Disinfectant Spray', 'Hair', 30, 5, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(5, 'Hair Color Cream', 'Hair', 39, 10, 'tube', '2025-05-13 15:37:30', NULL, NULL),
(6, 'Oxidizing Lotion', 'Hair', 39, 10, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(7, 'Keratin Treatment Cream', 'Hair', 20, 5, 'sachet', '2025-05-13 15:37:30', NULL, NULL),
(8, 'Clarifying Shampoo', 'Hair', 25, 5, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(9, 'Scalp Treatment Serum', 'Hair', 20, 5, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(10, 'Hair Massage Oil', 'Hair', 15, 5, 'bottle', '2025-05-13 15:37:30', NULL, NULL),
(11, 'Rebonding Cream', 'Hair', 15, 5, 'sachet', '2025-05-13 15:37:30', NULL, NULL),
(12, 'Neutralizer Cream', 'Hair', 15, 5, 'sachet', '2025-05-13 15:37:30', NULL, NULL),
(13, 'Cuticle Softener', 'Nails', 20, 5, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(14, 'Nail Polish', 'Nails', 50, 10, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(15, 'Foot Soak Salt', 'Nails', 20, 5, 'pack', '2025-05-13 15:37:52', NULL, NULL),
(16, 'Nail Polish Remover', 'Nails', 25, 5, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(17, 'Base Coat Gel', 'Nails', 15, 5, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(18, 'Top Coat Gel', 'Nails', 15, 5, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(19, 'Acrylic Powder', 'Nails', 10, 3, 'jar', '2025-05-13 15:37:52', NULL, NULL),
(20, 'Liquid Monomer', 'Nails', 10, 3, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(21, 'Nail Art Stickers', 'Nails', 30, 10, 'sheet', '2025-05-13 15:37:52', NULL, NULL),
(22, 'Nail Paint Gel', 'Nails', 20, 5, 'jar', '2025-05-13 15:37:52', NULL, NULL),
(23, 'Acetone', 'Nails', 25, 5, 'bottle', '2025-05-13 15:37:52', NULL, NULL),
(24, 'Nail Glue', 'Nails', 20, 5, 'tube', '2025-05-13 15:37:52', NULL, NULL),
(25, 'Massage Oil', 'Massage', 30, 10, 'bottle', '2025-05-13 15:38:21', NULL, NULL),
(26, 'Disposable Sheet', 'Massage', 50, 10, 'piece', '2025-05-13 15:38:21', NULL, NULL),
(27, 'Therapeutic Balm', 'Massage', 20, 5, 'jar', '2025-05-13 15:38:21', NULL, NULL),
(28, 'Essential Oils', 'Massage', 25, 5, 'bottle', '2025-05-13 15:38:21', NULL, NULL),
(29, 'Carrier Oil', 'Massage', 20, 5, 'bottle', '2025-05-13 15:38:21', NULL, NULL),
(30, 'Menthol Cream', 'Massage', 15, 5, 'tube', '2025-05-13 15:38:21', NULL, NULL),
(31, 'Exfoliating Scrub', 'Massage', 15, 5, 'jar', '2025-05-13 15:38:21', NULL, NULL),
(32, 'Body Polish Cream', 'Massage', 15, 5, 'jar', '2025-05-13 15:38:21', NULL, NULL),
(33, 'Sanitizing Spray', 'Massage', 20, 5, 'bottle', '2025-05-13 15:38:21', NULL, NULL);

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
(1, 13, 10, '2025-05-13 15:52:24', 1, 2),
(2, 14, 20, '2025-05-13 15:52:24', 2, 1),
(3, 15, 10, '2025-05-13 15:52:24', 3, 3),
(4, 16, 15, '2025-05-13 15:52:24', 1, 2),
(5, 17, 10, '2025-05-13 15:52:24', 2, 3),
(6, 18, 15, '2025-05-13 15:52:24', 3, 1),
(7, 19, 5, '2025-05-13 15:52:24', 1, 2),
(8, 20, 5, '2025-05-13 15:52:24', 2, 3),
(9, 21, 15, '2025-05-13 15:52:24', 3, 1),
(10, 22, 10, '2025-05-13 15:52:24', 1, 2),
(11, 23, 10, '2025-05-13 15:52:24', 2, 3),
(12, 24, 10, '2025-05-13 15:52:24', 3, 1);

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
(1, 'Womens Haircut & Blow-Dry', 'Hair Services', 'Precision haircut with professional blow-dry styling.', 550.00, '45 mins - 1 hr', '68237ccfe8764.jpg', '2025-05-13 15:30:56'),
(2, 'Mens Haircut', 'Hair Services', 'Clean, stylish cut tailored to your preference.', 275.00, '30 - 45 mins', '68237f88cd3c9.jpg', '2025-05-13 15:30:56'),
(3, 'Hair Coloring', 'Hair Services', 'Full hair color or highlights for a vibrant new look.', 2250.00, '2 - 3 hrs', '682380450438f.jpg', '2025-05-13 15:30:56'),
(4, 'Keratin Smoothing Treatment', 'Hair Services', 'Smooths and reduces frizz for silkier, healthier hair.', 3500.00, '2 - 3 hrs', '68237fec93c85.jpg', '2025-05-13 15:30:56'),
(5, 'Scalp Treatment & Massage', 'Hair Services', 'Nourishing treatment and relaxing scalp massage.', 750.00, '30 - 45 mins', '68237fc459e0f.jpg', '2025-05-13 15:30:56'),
(6, 'Hair Rebonding/Straightening', 'Hair Services', 'Long-lasting hair straightening for a sleek finish.', 4000.00, '3 - 4 hrs', '682380279e3b0.jpg', '2025-05-13 15:30:56'),
(7, 'Classic Manicure', 'Nail Services', 'Nail trimming, shaping, cuticle care, and polish.', 200.00, '30 - 40 mins', '682382247a0da.jpg', '2025-05-13 15:30:56'),
(8, 'Classic Pedicure', 'Nail Services', 'Foot soak, nail grooming, exfoliation, and polish.', 250.00, '40 - 50 mins', '6823823ecf0dd.jpg', '2025-05-13 15:30:56'),
(9, 'Gel Polish Application', 'Nail Services', 'Long-lasting gel polish for a glossy, chip-free finish.', 550.00, '45 mins - 1 hr', '68238255788bc.jpg', '2025-05-13 15:30:56'),
(10, 'Acrylic Nail Extensions', 'Nail Services', 'Durable and stylish nail length and shape enhancements.', 1000.00, '1.5 - 2 hrs', '682381dd21d20.jpg', '2025-05-13 15:30:56'),
(11, 'Nail Art & Design', 'Nail Services', 'Custom decorative designs to elevate your nails.', 150.00, '+15 - 30 mins', '68238305e09a6.jpg', '2025-05-13 15:30:56'),
(12, 'Nail Repair or Removal', 'Nail Services', 'Safe removal or minor fixes for damaged nails.', 200.00, '15 - 30 mins', '6823832c29302.jpg', '2025-05-13 15:30:56'),
(13, 'Swedish Full Body Massage', 'Massage & Body Care', 'Gentle massage that improves circulation and relaxation.', 750.00, '1 - 1.5 hrs', '682381c01c828.jpg', '2025-05-13 15:30:56'),
(14, 'Deep Tissue Massage', 'Massage & Body Care', 'Intense pressure to relieve muscle tension and knots.', 850.00, '1 - 1.5 hrs', '6823815daf7ae.jpg', '2025-05-13 15:30:56'),
(15, 'Aromatherapy Massage', 'Massage & Body Care', 'Essential oils combined with massage for total relaxation.', 950.00, '1 - 1.5 hrs', '682380cf09c34.jpg', '2025-05-13 15:30:56'),
(16, 'Back, Neck, and Shoulder Massage', 'Massage & Body Care', 'Targets tension-prone areas for quick relief.', 500.00, '30 - 45 mins', '682380ffb942d.jpg', '2025-05-13 15:30:56'),
(17, 'Body Scrub & Polish', 'Massage & Body Care', 'Exfoliates dead skin for smoother, glowing skin.', 1000.00, '1 - 1.5 hrs', '68238120897f4.jpg', '2025-05-13 15:30:56'),
(18, 'Hot Stone Massage', 'Massage & Body Care', 'Heated stones melt away stress and muscle tightness.', 1250.00, '1.5 hrs', '68238190de146.jpg', '2025-05-13 15:30:56');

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
(1, 1, 1, 0.10),
(2, 1, 2, 0.10),
(3, 2, 3, 0.05),
(4, 2, 4, 0.05),
(5, 3, 5, 1.00),
(6, 3, 6, 1.00),
(7, 4, 7, 2.00),
(8, 4, 8, 0.25),
(9, 5, 9, 0.15),
(10, 5, 10, 0.10),
(11, 6, 11, 2.00),
(12, 6, 12, 2.00),
(13, 7, 13, 0.10),
(14, 7, 14, 0.05),
(15, 8, 15, 0.20),
(16, 8, 16, 0.10),
(17, 9, 17, 0.05),
(18, 9, 18, 0.05),
(19, 10, 19, 0.10),
(20, 10, 20, 0.05),
(21, 11, 21, 0.10),
(22, 11, 22, 0.05),
(23, 12, 23, 0.05),
(24, 12, 24, 0.10),
(25, 13, 25, 0.20),
(26, 13, 26, 1.00),
(27, 14, 27, 0.10),
(28, 14, 25, 0.20),
(29, 15, 28, 0.10),
(30, 15, 29, 0.10),
(31, 16, 25, 0.15),
(32, 16, 26, 1.00),
(33, 17, 31, 0.10),
(34, 17, 32, 0.10),
(35, 18, 25, 0.25),
(36, 18, 26, 1.00);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `employee_schedules`
--
ALTER TABLE `employee_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `restocks`
--
ALTER TABLE `restocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `service_products`
--
ALTER TABLE `service_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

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
