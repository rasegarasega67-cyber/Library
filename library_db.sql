-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 06:54 AM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.2.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(150) NOT NULL,
  `author` varchar(100) NOT NULL,
  `isbn` varchar(17) NOT NULL,
  `category` varchar(50) NOT NULL,
  `publisher` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `shelf` varchar(20) NOT NULL,
  `added_on` date NOT NULL,
  `supplier_phone` varchar(10) NOT NULL,
  `removed` tinyint(4) NOT NULL DEFAULT 0,
  `fav` tinyint(4) NOT NULL DEFAULT 0,
  `rating` tinyint(4) NOT NULL DEFAULT 0,
  `img` mediumtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `publisher`, `quantity`, `shelf`, `added_on`, `supplier_phone`, `removed`, `fav`, `rating`, `img`) VALUES
(1, 'Let Us C', 'Yashavant Kanetkar', '1111111111', 'Programming', 'Demo Press', 5, 'A1', '2026-12-01', '9000000000', 0, 0, 0, ''),
(2, 'Database System Concepts', 'Silberschatz', '2222222222', 'Database', 'Demo Press', 3, 'A2', '2026-12-01', '9000000000', 0, 0, 0, ''),
(3, 'Wings of Fire', 'A.P.J. Abdul Kalam', '3333333333', 'Biography', 'Demo Press', 4, 'A3', '2026-12-01', '9000000000', 0, 0, 0, ''),
(4, 'HTML and CSS', 'Jon Duckett', '4444444444', 'Web', 'Demo Press', 2, 'A4', '2026-12-01', '9000000000', 0, 0, 0, ''),
(5, 'Introduction to Algorithms', 'Cormen', '5555555555', 'Programming', 'Demo Press', 6, 'A5', '2026-12-01', '9000000000', 0, 0, 0, ''),
(6, 'Operating System Concepts', 'Silberschatz', '6666666666', 'Computer Science', 'Demo Press', 3, 'A6', '2026-12-01', '9000000000', 0, 0, 0, ''),
(7, 'BOTANY', 'VIJAYA LAKSHMI', '56739734355729', 'Other', 'THANTHI', 2, '2', '2026-12-23', '8765431945', 0, 0, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `issues`
--

CREATE TABLE `issues` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issued` date NOT NULL,
  `due` date NOT NULL,
  `returned` date DEFAULT NULL,
  `fine_amount` int(11) GENERATED ALWAYS AS (greatest(coalesce(to_days(`returned`) - to_days(`due`),0),0) * 5) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issues`
--

INSERT INTO `issues` (`id`, `member_id`, `book_id`, `issued`, `due`, `returned`) VALUES
(1, 3, 3, '2026-12-18', '2027-01-01', NULL),
(2, 1, 1, '2026-12-15', '2026-12-29', NULL),
(3, 4, 4, '2026-12-05', '2026-12-19', NULL),
(4, 2, 2, '2026-12-02', '2026-12-16', '2026-12-24'),
(5, 5, 1, '2026-12-01', '2026-12-15', '2026-12-14');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `joined` date NOT NULL,
  `removed` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `email`, `phone`, `joined`, `removed`) VALUES
(1, 'Aarav Sharma', 'aarav@example.com', '90000 00001', '2026-07-05', 0),
(2, 'Priya Nair', 'priya@example.com', '90000 00002', '2026-07-12', 0),
(3, 'Rohan Das', 'rohan@example.com', '90000 00003', '2026-08-01', 0),
(4, 'Sneha Iyer', 'sneha@example.com', '90000 00004', '2026-09-18', 0),
(5, 'Imran Khan', 'imran@example.com', '90000 00005', '2026-10-03', 0),
(6, 'Sherlin kasturi', 'sher@gmail.com', '9875634567', '2026-12-24', 0);

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` bigint(20) NOT NULL PRIMARY KEY,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `requested` date NOT NULL,
  `state` varchar(10) NOT NULL DEFAULT 'Pending',
  `issued` date DEFAULT NULL,
  `due` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `issues`
--
ALTER TABLE `issues`
  ADD KEY `member_id` (`member_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD KEY `member_id` (`member_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `issues`
--
ALTER TABLE `issues`
  ADD CONSTRAINT `issues_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `issues_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`),
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

CREATE TABLE staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  role VARCHAR(30) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(10) NOT NULL,
  salary INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

-- Photo columns
ALTER TABLE members ADD COLUMN IF NOT EXISTS photo VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE staff ADD COLUMN IF NOT EXISTS photo VARCHAR(255) NOT NULL DEFAULT '';

-- Member login passwords (only the hash is saved)
ALTER TABLE members ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NOT NULL DEFAULT '';

-- Counts wrong passwords so login can be paused
CREATE TABLE IF NOT EXISTS login_attempts (
  id CHAR(40) NOT NULL PRIMARY KEY,
  tries INT NOT NULL,
  last_try INT NOT NULL
);
