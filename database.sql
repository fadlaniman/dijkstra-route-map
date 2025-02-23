-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 23, 2025 at 05:02 PM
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
-- Database: `dijkstra`
--

-- --------------------------------------------------------

--
-- Table structure for table `graphs`
--

CREATE TABLE `graphs` (
  `id` int UNSIGNED NOT NULL,
  `start_node_id` bigint UNSIGNED NOT NULL,
  `end_node_id` bigint UNSIGNED NOT NULL,
  `distance` float UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `graphs`
--

INSERT INTO `graphs` (`id`, `start_node_id`, `end_node_id`, `distance`) VALUES
(27, 48, 49, 628.49),
(28, 48, 50, 527.4),
(29, 50, 51, 170.91),
(30, 49, 51, 267.61),
(31, 50, 53, 336.15),
(32, 51, 52, 161.94),
(33, 52, 53, 132.2),
(34, 52, 54, 56.94),
(35, 53, 56, 533.92),
(36, 54, 55, 687.14),
(37, 56, 57, 235.77),
(38, 57, 58, 125.29),
(39, 57, 59, 92.55),
(40, 58, 60, 50.11),
(41, 49, 55, 1056.3),
(42, 55, 58, 441.82),
(43, 59, 62, 951.08),
(44, 60, 61, 782.45),
(45, 61, 62, 143.62),
(46, 61, 68, 174.42);

-- --------------------------------------------------------

--
-- Table structure for table `nodes`
--

CREATE TABLE `nodes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nodes`
--

INSERT INTO `nodes` (`id`, `name`, `latitude`, `longitude`) VALUES
(48, 'T1', 2.26988, 97.817613),
(49, 'T2', 2.270858, 97.812153),
(50, 'T3', 2.273082, 97.814086),
(51, 'T4', 2.273222, 97.812755),
(52, 'T5', 2.273849, 97.811417),
(53, 'T6', 2.274985, 97.811763),
(54, 'T7', 2.273951, 97.810918),
(55, 'T8', 2.274852, 97.804839),
(56, 'T9', 2.277362, 97.807992),
(57, 'T10', 2.278246, 97.806069),
(58, 'T11', 2.278702, 97.805038),
(59, 'T12', 2.279036, 97.806365),
(60, 'T13', 2.278894, 97.804581),
(61, 'T14', 2.281729, 97.798198),
(62, 'T15', 2.282855, 97.798732),
(68, 'T16', 2.282187, 97.796664),
(69, 'T17', 2.283995, 97.796412),
(70, 'T18', 2.285089, 97.793346),
(73, 'T19', 2.283307, 97.792922),
(74, 'T20', 2.282418, 97.792968),
(75, 'T21', 2.282392, 97.789279),
(76, 'T23', 2.286015, 97.791073),
(77, 'T24', 2.288426, 97.791819),
(78, 'T25', 2.291789, 97.792406),
(79, 'T26', 2.286581, 97.790019),
(80, 'T27', 2.284341, 97.789295),
(81, 'T28', 2.284631, 97.788253),
(82, 'T29', 2.287195, 97.789098),
(83, 'T30', 2.286075, 97.788704),
(84, 'T31', 2.28797, 97.787832),
(85, 'T32', 2.287232, 97.787609),
(86, 'T33', 2.282447, 97.795805),
(87, 'T34', 2.285003, 97.786949),
(88, 'T35', 2.289129, 97.785728),
(89, 'T36', 2.287642, 97.785355),
(90, 'T37', 2.286815, 97.785154),
(91, 'T38', 2.285442, 97.784802),
(92, 'T39', 2.287012, 97.784004),
(93, 'T40', 2.287097, 97.783265),
(94, 'T41', 2.289871, 97.783979),
(95, 'T42', 2.85603, 97.783043),
(96, 'T43', 2.285226, 97.775054),
(97, 'T44', 2.284568, 97.770458),
(98, 'T45', 2.285931, 97.774904),
(99, 'T46', 2.268157, 97.812604),
(100, 'T47', 2.297119, 97.406656),
(101, 'T48', 2.298011, 97.408533),
(102, 'T49', 2.299729, 97.40773);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `graphs`
--
ALTER TABLE `graphs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `node_id` (`start_node_id`),
  ADD KEY `graphs_ibfk_2` (`end_node_id`);

--
-- Indexes for table `nodes`
--
ALTER TABLE `nodes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `graphs`
--
ALTER TABLE `graphs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `nodes`
--
ALTER TABLE `nodes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `graphs`
--
ALTER TABLE `graphs`
  ADD CONSTRAINT `graphs_ibfk_1` FOREIGN KEY (`start_node_id`) REFERENCES `nodes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `graphs_ibfk_2` FOREIGN KEY (`end_node_id`) REFERENCES `nodes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
