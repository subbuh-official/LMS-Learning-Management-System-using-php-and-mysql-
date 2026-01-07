-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 09:22 AM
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
-- Database: `tms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `username`, `email`, `password`) VALUES
(1, 'Admin ', 'admin', 'admin@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `attendence`
--

CREATE TABLE `attendence` (
  `id` int(11) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `month` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `day` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `datesheets`
--

CREATE TABLE `datesheets` (
  `id` int(11) NOT NULL,
  `class` varchar(10) NOT NULL,
  `test` varchar(255) NOT NULL,
  `pdf_file` varchar(255) NOT NULL,
  `file_size` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `uploaded_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(255) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `student_name` varchar(255) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `test_name` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `total_marks` varchar(255) NOT NULL,
  `obtain_marks` varchar(255) NOT NULL DEFAULT 'PENDING'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `religion` varchar(50) NOT NULL,
  `class` varchar(10) NOT NULL,
  `group_name` varchar(50) NOT NULL,
  `subject_combination` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `student_name`, `father_name`, `gender`, `religion`, `class`, `group_name`, `subject_combination`, `email`, `password`, `photo_path`, `status`, `created_at`, `updated_at`) VALUES
(6, '01', 'Alex', 'don', 'Male', 'Islam', '9', 'Science', 'ARTS | M', '01@uniqueacademy.com', '123456', 'uploads/students/01_1764836454.png', 'active', '2025-12-04 08:20:54', '2025-12-04 08:21:42');

-- --------------------------------------------------------

--
-- Table structure for table `study_materials`
--

CREATE TABLE `study_materials` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `class` varchar(50) NOT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int(11) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `uploaded_by` varchar(100) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `class` varchar(10) NOT NULL,
  `group_name` varchar(50) NOT NULL,
  `subject_combination` varchar(100) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `subject_code`, `class`, `group_name`, `subject_combination`, `status`, `created_at`) VALUES
(23, 'ENGLISH', '9e', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 13:24:18'),
(24, 'ENGLISH', '9ee', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 13:24:30'),
(25, 'ENGLISH', '9eee', '9', 'Science', 'Bio | M', 'active', '2025-11-06 13:24:55'),
(26, 'ENGLISH', '9eeee', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 13:25:06'),
(27, 'ENGLISH', '9eeeee', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 13:25:34'),
(28, 'ENGLISH', '9eeeeee', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 13:25:46'),
(29, 'ENGLISH', '9eeeeeee', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 13:26:05'),
(30, 'ENGLISH', '9eeeeeeeeee', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 13:26:19'),
(31, 'ENGLISH', '9eeeeeeeeeeeee', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 13:26:43'),
(32, 'ENGLISH', '9eeeeeeeeeeeeee', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 13:26:57'),
(33, 'URDU', '9U', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 13:33:02'),
(34, 'URDU', '9US', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 13:33:19'),
(35, 'URDU', 'Rs', '9', 'Science', 'Bio | M', 'active', '2025-11-06 13:33:32'),
(36, 'URDU', 'AS', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 13:33:44'),
(37, 'URDU', 'ZSDZ', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 13:34:04'),
(38, 'URDU', 'ASD', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 13:34:21'),
(39, 'URDU', 'JLAS', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 13:34:39'),
(40, 'URDU', 'KSD', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 13:34:56'),
(41, 'URDU', 'S', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 13:35:15'),
(42, 'URDU', 'E', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 13:35:46'),
(44, 'MATHEMATICS', 'KSDR', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 13:36:30'),
(45, 'MATHEMATICS', 'FD', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 13:36:48'),
(46, 'MATHEMATICS', 'EI', '9', 'Science', 'Bio | M', 'active', '2025-11-06 13:37:03'),
(47, 'MATHEMATICS', 'JSD', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 13:37:27'),
(48, 'MATHEMATICS', 'SED', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 13:37:42'),
(49, 'MATHEMATICS', 'DZ', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 13:38:10'),
(50, 'MATHEMATICS', 'MATHE', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 13:38:33'),
(51, 'MATHEMATICS', 'MATHEMATIC', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 13:38:46'),
(52, 'MATHEMATICS', 'MATHEMATI', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 13:38:59'),
(53, 'MATHEMATICS', 'MATHEMA', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 13:39:11'),
(55, 'ETHICS', 'DJ', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 13:43:11'),
(56, 'TRANSLATION OF QURAN', 'TQ', '9', 'Science', 'Bio | M', 'active', '2025-11-06 13:43:44'),
(57, 'TRANSLATION OF QURAN', 'R', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 13:44:06'),
(58, 'TRANSLATION OF QURAN', 'D', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 13:44:30'),
(59, 'TRANSLATION OF QURAN', 'F', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 13:44:43'),
(60, 'ETHICS', 'KDS', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 13:46:13'),
(61, 'ETHICS', 'SJD', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 13:46:30'),
(62, 'ETHICS', 'JDS', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 13:46:52'),
(63, 'ETHICS', 'UX', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 13:47:10'),
(64, 'TRANSLATION OF QURAN', 'IF', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 13:49:21'),
(65, 'ISLAMIAT(comp)', 'JKD', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 13:51:00'),
(66, 'ISLAMIAT(comp)', 'IRT', '9', 'Science', 'Bio | M', 'active', '2025-11-06 13:51:08'),
(67, 'ISLAMIAT(comp)', 'OIWE', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 13:51:19'),
(68, 'ISLAMIAT(comp)', 'KJFSD', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 13:51:31'),
(69, 'ISLAMIAT(comp)', 'US', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 13:51:44'),
(70, 'RELIGIOUS EDUCATION', 'JE', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 13:52:21'),
(71, 'RELIGIOUS EDUCATION', 'Q', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 13:52:51'),
(72, 'RELIGIOUS EDUCATION', 'KJD', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 13:53:03'),
(73, 'RELIGIOUS EDUCATION', 'M', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 13:53:13'),
(74, 'RELIGIOUS EDUCATION', 'IE', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 13:53:24'),
(76, 'CHEMISTRY', 'JKDS', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 13:55:00'),
(77, 'CHEMISTRY', 'EIOU', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 13:56:05'),
(78, 'CHEMISTRY', 'J', '9', 'Science', 'Bio | M', 'active', '2025-11-06 13:56:16'),
(80, 'CHEMISTRY', 'JKDD', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 13:56:43'),
(81, 'PHYSICS', 'HE', '9', 'Science', 'Bio | M', 'active', '2025-11-06 14:03:24'),
(83, 'PHYSICS', 'FX', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 14:03:43'),
(84, 'PHYSICS', 'III', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 14:04:00'),
(85, 'PHYSICS', 'CCC', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 14:04:11'),
(86, 'COMPUTER SCIENCE', 'PPP', '9', 'Computer Science', 'CS | M', 'active', '2025-11-06 14:04:51'),
(87, 'COMPUTER SCIENCE', 'JS', '9', 'Computer Science', 'CS | NM', 'active', '2025-11-06 14:05:02'),
(88, 'COMPUTER SCIENCE', 'PO', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 14:05:43'),
(90, 'COMPUTER SCIENCE', 'JSDS', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 14:05:56'),
(91, 'ENGLISH', 'E77', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 14:28:07'),
(92, 'ENGLISH', 'io', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 14:30:46'),
(93, 'ENGLISH', 'p', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 14:30:59'),
(94, 'ENGLISH', 'DX0', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 14:31:15'),
(95, 'URDU', '0-OU', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 14:31:52'),
(96, 'URDU', 'E0909', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 14:32:19'),
(97, 'URDU', '65R', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 14:32:43'),
(98, 'URDU', 'MN0', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 14:32:56'),
(99, 'TRANSLATION OF QURAN', 'YT8', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 14:33:57'),
(100, 'TRANSLATION OF QURAN', '9e87', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 14:34:12'),
(101, 'ETHICS', '76P', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 14:35:08'),
(102, 'ETHICS', 'BH7', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 14:35:35'),
(103, 'COMPUTER SCIENCE', 'OIP', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 14:38:48'),
(104, 'COMPUTER SCIENCE', 'OIUYT', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 14:39:10'),
(105, 'CIVICS', 'CV', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 14:42:15'),
(106, 'CIVICS', 'EIO', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 14:42:31'),
(107, 'CIVICS', 'JSSS', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 14:42:45'),
(108, 'CIVICS', 'EOID', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 14:42:55'),
(109, 'CIVICS', 'CIV', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 14:43:06'),
(110, 'CIVICS', 'IUD', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 14:43:22'),
(111, 'RELIGIOUS EDUCATION', 'EOIIRODK', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 14:46:12'),
(112, 'RELIGIOUS EDUCATION', 'E8IODKX', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 14:46:25'),
(113, 'EDUCATION', 'UYT', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 14:47:10'),
(114, 'EDUCATION', 'EDUCA', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 14:47:27'),
(115, 'EDUCATION', 'EUHH', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 14:47:40'),
(116, 'EDUCATION', 'UUY', '9', 'Science', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 14:47:57'),
(117, 'EDUCATION', 'EDUCAT', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 14:48:20'),
(118, 'EDUCATION', 'UOHOL', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 14:48:31'),
(120, 'ISLAMIAT(ele)', 'ISLR', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 14:50:30'),
(122, 'ISLAMIAT(ele)', 'KSD8', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 14:51:23'),
(123, 'BIOLOGY', 'BI9', '9', 'Science', 'Bio | M', 'active', '2025-11-06 14:57:13'),
(124, 'BIOLOGY', 'KJ', '9', 'Science', 'Bio | NM', 'active', '2025-11-06 14:57:24'),
(125, 'GENERAL SCIENCE', 'JD', '9', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 15:01:17'),
(126, 'GENERAL SCIENCE', 'ICSDKL', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 15:01:33'),
(127, 'GENERAL SCIENCE', 'JDJX', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 15:01:43'),
(128, 'GENERAL SCIENCE', 'KXKS', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 15:01:54'),
(129, 'GENERAL SCIENCE', 'EIIO', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 15:02:06'),
(130, 'GENERAL SCIENCE', 'GENER', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 15:02:32'),
(131, 'GENERAL SCIENCE', 'JSJ', '9', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 15:02:43'),
(132, 'GENERAL SCIENCE', 'POPLK', '9', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 15:03:00'),
(133, 'GENERAL SCIENCE', 'POIKK', '9', 'Arts', 'ARTS | M', 'active', '2025-11-06 15:03:14'),
(134, 'GENERAL SCIENCE', 'SKSX', '9', 'Arts', 'ARTS | NM', 'active', '2025-11-06 15:03:27'),
(136, 'CIVICS', 'DJJJ', '9', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 15:05:13'),
(137, 'CIVICS', 'DKS', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 15:09:56'),
(138, 'CIVICS', 'JSKKL', '9', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 15:10:11'),
(139, 'ISLAMIAT(comp)', 'JKDSJS', '9', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 15:15:50'),
(140, 'ISLAMIAT(comp)', 'LKSL', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 15:17:11'),
(141, 'COMPUTER SCIENCE', 'DKSS', '9', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 15:17:31'),
(143, 'MATHEMATICS', 'SDS', '9', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 15:20:29'),
(144, 'ENGLISH', '368830', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(145, 'ENGLISH', '911371', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(146, 'ENGLISH', '650365', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(147, 'ENGLISH', '417711', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(148, 'ENGLISH', '937462', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(149, 'ENGLISH', '634178', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(150, 'ENGLISH', '258503', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(151, 'ENGLISH', '189982', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(152, 'ENGLISH', '974401', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(153, 'ENGLISH', '602061', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(154, 'URDU', '887101', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(155, 'URDU', '729322', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(156, 'URDU', '885306', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(157, 'URDU', '338568', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(158, 'URDU', '736920', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(159, 'URDU', '768897', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(160, 'URDU', '633725', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(161, 'URDU', '761937', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(162, 'URDU', '908507', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(163, 'URDU', '356728', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(164, 'MATHEMATICS', '758118', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(165, 'MATHEMATICS', '820406', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(166, 'MATHEMATICS', '827678', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(167, 'MATHEMATICS', '677173', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(168, 'MATHEMATICS', '802833', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(169, 'MATHEMATICS', '982644', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(170, 'MATHEMATICS', '604723', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(171, 'MATHEMATICS', '875681', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(172, 'MATHEMATICS', '664239', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(173, 'MATHEMATICS', '594152', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(174, 'ETHICS', '878044', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(175, 'TRANSLATION OF QURAN', '707766', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(176, 'TRANSLATION OF QURAN', '804696', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(177, 'TRANSLATION OF QURAN', '900183', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(178, 'TRANSLATION OF QURAN', '186826', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(179, 'ETHICS', '833583', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(180, 'ETHICS', '807436', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(181, 'ETHICS', '536431', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(182, 'ETHICS', '159847', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(183, 'TRANSLATION OF QURAN', '889944', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(184, 'ISLAMIAT(comp)', '270179', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(185, 'ISLAMIAT(comp)', '381062', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(186, 'ISLAMIAT(comp)', '994774', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(187, 'ISLAMIAT(comp)', '130687', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(188, 'ISLAMIAT(comp)', '269110', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(189, 'RELIGIOUS EDUCATION', '853492', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(190, 'RELIGIOUS EDUCATION', '660132', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(191, 'RELIGIOUS EDUCATION', '640182', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(192, 'RELIGIOUS EDUCATION', '220517', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(193, 'RELIGIOUS EDUCATION', '882038', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(194, 'CHEMISTRY', '948638', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(195, 'CHEMISTRY', '197079', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(196, 'CHEMISTRY', '739481', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(197, 'CHEMISTRY', '306166', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(198, 'PHYSICS', '112390', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(199, 'PHYSICS', '443454', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(200, 'PHYSICS', '880099', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(201, 'PHYSICS', '270133', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(202, 'COMPUTER SCIENCE', '410367', '10', 'Computer Science', 'CS | M', 'active', '2025-11-06 16:16:14'),
(203, 'COMPUTER SCIENCE', '241438', '10', 'Computer Science', 'CS | NM', 'active', '2025-11-06 16:16:14'),
(204, 'COMPUTER SCIENCE', '776091', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(205, 'COMPUTER SCIENCE', '356140', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(206, 'ENGLISH', '252429', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(207, 'ENGLISH', '993724', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(208, 'ENGLISH', '511336', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(209, 'ENGLISH', '375507', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(210, 'URDU', '243529', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(211, 'URDU', '891126', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(212, 'URDU', '925040', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(213, 'URDU', '951825', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(214, 'TRANSLATION OF QURAN', '984003', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(215, 'TRANSLATION OF QURAN', '164542', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(216, 'ETHICS', '470703', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(217, 'ETHICS', '859890', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(218, 'COMPUTER SCIENCE', '987342', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(219, 'COMPUTER SCIENCE', '457039', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(220, 'CIVICS', '123169', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(221, 'CIVICS', '944730', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(222, 'CIVICS', '654144', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(223, 'CIVICS', '336532', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(224, 'CIVICS', '520225', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(225, 'CIVICS', '591533', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(226, 'RELIGIOUS EDUCATION', '396989', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(227, 'RELIGIOUS EDUCATION', '110345', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(228, 'EDUCATION', '160758', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(229, 'EDUCATION', '372758', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(230, 'EDUCATION', '381518', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(231, 'EDUCATION', '689313', '10', 'Science', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(232, 'EDUCATION', '402015', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(233, 'EDUCATION', '742134', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(234, 'ISLAMIAT(ele)', '604626', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(235, 'ISLAMIAT(ele)', '696729', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(236, 'BIOLOGY', '669767', '10', 'Science', 'Bio | M', 'active', '2025-11-06 16:16:14'),
(237, 'BIOLOGY', '258650', '10', 'Science', 'Bio | NM', 'active', '2025-11-06 16:16:14'),
(238, 'GENERAL SCIENCE', '983947', '10', 'Arts', 'ARTS(edu) | M', 'active', '2025-11-06 16:16:14'),
(239, 'GENERAL SCIENCE', '443789', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(240, 'GENERAL SCIENCE', '967102', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(241, 'GENERAL SCIENCE', '704143', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(242, 'GENERAL SCIENCE', '519409', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(243, 'GENERAL SCIENCE', '384618', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14'),
(244, 'GENERAL SCIENCE', '264864', '10', 'Arts', 'ARTS(cs) | M', 'active', '2025-11-06 16:16:14'),
(245, 'GENERAL SCIENCE', '970467', '10', 'Arts', 'ARTS(cs) | NM', 'active', '2025-11-06 16:16:14'),
(246, 'GENERAL SCIENCE', '357741', '10', 'Arts', 'ARTS | M', 'active', '2025-11-06 16:16:14'),
(247, 'GENERAL SCIENCE', '577306', '10', 'Arts', 'ARTS | NM', 'active', '2025-11-06 16:16:14'),
(248, 'CIVICS', '813309', '10', 'Arts', 'ARTS(edu) | NM', 'active', '2025-11-06 16:16:14'),
(249, 'CIVICS', '434627', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(250, 'CIVICS', '533207', '10', 'Arts', 'ARTS(edu + cs) | NM', 'active', '2025-11-06 16:16:14'),
(251, 'ISLAMIAT(comp)', '362154', '10', 'Arts', 'ARTS(edu + cs) | M', 'active', '2025-11-06 16:16:14'),
(252, 'ISLAMIAT(comp)', '111150', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(253, 'COMPUTER SCIENCE', '269289', '10', 'Arts', 'ARTS(edu + civics) | M', 'active', '2025-11-06 16:16:14'),
(254, 'MATHEMATICS', '912995', '10', 'Arts', 'ARTS(edu + civics) | NM', 'active', '2025-11-06 16:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(255) NOT NULL,
  `test_name` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendence`
--
ALTER TABLE `attendence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `datesheets`
--
ALTER TABLE `datesheets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `study_materials`
--
ALTER TABLE `study_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendence`
--
ALTER TABLE `attendence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `datesheets`
--
ALTER TABLE `datesheets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `study_materials`
--
ALTER TABLE `study_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=255;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
