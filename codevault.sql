-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 26, 2026 at 09:44 PM
-- Server version: 8.4.9
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `codevault`
--

-- --------------------------------------------------------

--
-- Table structure for table `snippets`
--

CREATE TABLE `snippets` (
  `id` int NOT NULL,
  `title` varchar(50) DEFAULT NULL,
  `code_block` text NOT NULL,
  `language` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `snippets`
--

INSERT INTO `snippets` (`id`, `title`, `code_block`, `language`, `created_at`) VALUES
(21, 'Smooth Scroll to Top', 'const scrollToTop = () => {\n    window.scrollTo({ top: 0, behavior: \'smooth\' });\n};', 'JavaScript', '2026-06-26 21:43:47'),
(22, 'Hide Scrollbar but Keep Scrolling', '/* Hide scrollbar for Chrome, Safari and Opera */\n.no-scrollbar::-webkit-scrollbar {\n    display: none;\n}\n/* Hide scrollbar for IE, Edge and Firefox */\n.no-scrollbar {\n    -ms-overflow-style: none;  /* IE and Edge */\n    scrollbar-width: none;  /* Firefox */\n}', 'CSS', '2026-06-26 21:43:47'),
(23, 'Human Readable Date Format', '<?php\n$date = \"2026-06-27\";\necho date(\'F j, Y\', strtotime($date)); \n// Outputs: June 27, 2026\n?>', 'PHP', '2026-06-26 21:43:47'),
(24, 'Responsive Image Layout Template', '\n<img src=\"image.jpg\" alt=\"Responsive Image\" style=\"max-width: 100%; height: auto; display: block;\">', 'HTML', '2026-06-26 21:43:47'),
(25, 'Find Duplicate Rows', '-- Group by column and find items that appear more than once\nSELECT email, COUNT(email) \nFROM users \nGROUP BY email \nHAVING COUNT(email) > 1;', 'SQL', '2026-06-26 21:43:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `snippets`
--
ALTER TABLE `snippets`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `snippets`
--
ALTER TABLE `snippets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
