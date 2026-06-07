-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2026 at 08:47 AM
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
-- Database: `beadando1`
--

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `content` varchar(255) NOT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `thread_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`id`, `content`, `author_name`, `thread_id`, `created_at`) VALUES
(1, 'ez egy naon jó thread', 'valaki tuti', 1, '2026-06-05 20:48:39'),
(2, 'Én tudom miért mert skizo vagy és magaddal beszélgetsz egy kamu fórumon ahelyett, hogy dolgoznál..', 'Bernát Olivér', 2, '2026-06-06 22:55:34'),
(4, 'Én meg tudom, hogy hol laksz!4!!', 'OP', 2, '2026-06-06 23:54:59'),
(8, 'ghjghjghj', 'Anonym', 1, '2026-06-07 00:39:18'),
(9, 'dfsdcs', 'Anonym', 8, '2026-06-07 00:55:23'),
(10, 'saadsdsaads', 'Spot', 11, '2026-06-07 01:18:14'),
(11, 'Teszt komment', 'TesztelőKommentelő', 12, '2026-06-07 08:20:09');

-- --------------------------------------------------------

--
-- Table structure for table `section`
--

CREATE TABLE `section` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `section`
--

INSERT INTO `section` (`id`, `name`) VALUES
(1, 'alma'),
(2, 'Ez a section csak és kizárólag csakis azért létezik mert kell próbának. A neve azért ilyen hosszú mert megtehetem a varchar(255) miatt és mert annak ellenére, hogy már nincs sok időm befejezni a feladatot (halogattam) miért is ne húznám a saját időm.   :)');

-- --------------------------------------------------------

--
-- Table structure for table `thread`
--

CREATE TABLE `thread` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `content` varchar(1000) NOT NULL,
  `is_archived` tinyint(1) NOT NULL,
  `section_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `thread`
--

INSERT INTO `thread` (`id`, `name`, `author_name`, `content`, `is_archived`, `section_id`, `created_at`) VALUES
(1, 'valami', 'hát nem én az tuti', 'hogy legyen vmi i guess', 1, 1, '2026-06-04 00:09:02'),
(2, 'Thread a feleslegesen hosszú névvel rendelkező section-hoz..', 'Hát én, ki más lenne?', 'A probléma az, hogy az Istenért nem tudok egy feladatot elkezdeni korábban ha van rá bőven időm. Csak tudnám miért? \r\n\r\n⠀⠀⠀⠀⠀⠀⢀⣠⡾⠿⠛⠋⠉⠉⠉⠈⠉⠉⠙⠚⠫⢖⣤⡀⠀⠀⠀⠀⠀⠀\r\n⠀⠀⠀⠀⢀⡴⠟⠉⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⠛⢶⣄⠀⠀⠀⠀\r\n⠀⠀⠀⣴⠟⠁⠀⠀⠀⠀⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠹⣦⠀⠀⠀\r\n⠀⢀⡾⠃⠀⠀⠀⠀⠀⣾⣿⣿⡄⠀⠀⠀⠀⠀⣀⡀⠀⠀⠀⠀⠀⠀⠘⡷⡀⠀\r\n⢀⣾⠋⠀⠀⠀⠀⠀⠀⠿⣿⡿⠃⠀⠀⠀⠀⢸⣿⣿⣷⠀⠀⠀⠀⠀⠀⠘⢷⠀\r\n⣾⡏⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠛⠿⠋⠀⠀⠀⠀⠀⠀⠀⠈⣧\r\n⣿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⣀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿\r\n⣧⠀⠀⣴⡶⢶⣦⡀⠀⠰⣿⡿⠿⠿⠿⢿⣷⣦⣄⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿\r\n⣿⠀⠀⣿⡅⠀⢹⣷⠀⠀⠀⠀⠀⠀⠀⠀⠈⠙⢿⣷⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿\r\n⣿⠀⠀⣿⡇⠀⠘⣿⣤⣤⣤⣤⣴⣶⣶⠶⠿⢷⣦⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿\r\n⣿⠀⢰⡿⠁⠀⠀⠈⠉⠉⠉⠀⠀⠀⠀⢀⣀⣠⣿⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿\r\n⠙⢷⣼⡇⠀⠀⠀⠀⠀⠀⠀⠀⠛⣿⡟⠛⠋⠉⠀⠀⠀⠀⠀⠀⠀⠀⣀⣤⠾⠟\r\n⠀⢸⣿⣇⠀⠀⠀⠀⠀⠀⠀⠀⢰⣿⣁⣀⣀⣀⣠⣄⣤⣤⡴⠶⠾⠛⠉⠀⠀⠀\r\n⠀⠈⢿⣻⣆⡀⠀⠀⠀⠀⠀⢀⣾⣿⡏⠉⠉⠉⠉⠀⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀\r\n⠀⠀⠈⠋⣽⣿⣿⣶⣾⣷⣿⣛⣿⠟⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀', 0, 2, '2026-06-06 22:49:34'),
(7, 'Teszt', 'titok', 'első teszt a weboldalról', 1, 2, '2026-06-06 23:50:40'),
(8, 'Teszt2', 'tesz2', 'dsfv', 0, 1, '2026-06-07 00:39:37'),
(9, 'Teszt3', 'Anonym', 'wer', 1, 2, '2026-06-07 00:47:07'),
(10, 'nkjadsdnjsajadsnkjads', 'nlkads', 'nlkjdsanjdsankj', 0, 1, '2026-06-07 00:56:23'),
(11, 'nkjadsdnjsajadsnkjadsdsdsf', 'Anonym', 'sadsasaddsa', 0, 2, '2026-06-07 01:18:00'),
(12, 'TesztThread', 'TesztelőThreadKészítő', 'Teszt', 0, 2, '2026-06-07 08:19:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `thread_id` (`thread_id`) USING BTREE;

--
-- Indexes for table `section`
--
ALTER TABLE `section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `thread`
--
ALTER TABLE `thread`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `section`
--
ALTER TABLE `section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `thread`
--
ALTER TABLE `thread`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`thread_id`) REFERENCES `thread` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `thread`
--
ALTER TABLE `thread`
  ADD CONSTRAINT `thread_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `section` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
