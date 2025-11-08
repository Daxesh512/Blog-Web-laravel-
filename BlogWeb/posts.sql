-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 26, 2024 at 09:13 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `BlogWeb`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `image`, `content`, `created_at`, `updated_at`) VALUES
(14, 'Ipsum sit laborios', 'post-photos/ruZ5m8hMLWAeaTHrk7SMjeN2w0TtJgc0O7IZhVkh.jpg', 'Rerum quasi ab quisq', '2024-06-24 06:01:03', '2024-06-26 14:21:30'),
(15, 'Praesentium quasi ve', 'post-photos/bgRxGob0c5AX2MfnbZr9y5unR7blyzoFOY8EFNp4.jpg', 'Pariatur Itaque aut', '2024-06-24 06:01:31', '2024-06-26 14:20:33'),
(19, 'Sed est ipsam quo id', 'post-photos/FM0RsIH6yjr2Peov7oDzh65l4rQkTw6rdL2D9J0V.jpg', 'Non et exercitation', '2024-06-26 11:14:34', '2024-06-26 11:14:34'),
(22, 'Adipisicing dolore a', 'post-photos/cUFpQYXjNlutdhDnAUGd3Sgx6GazhTdan0lrJA8n.jpg', 'Fuga In et consequu', '2024-06-26 14:24:04', '2024-06-26 14:24:04'),
(23, 'Quis vero tempor vel', 'post-photos/z07DUJJqil1P7GnjYsBoGaQtJosI21LLU1IaP1Vu.jpg', 'Quaerat hic qui qui', '2024-06-26 14:24:22', '2024-06-26 14:24:22'),
(24, 'Pariatur Tempor pos', 'post-photos/SaWpVICkZMn1nbPJkmQJD3MzXBjFkjPorCu8OWU4.jpg', 'Occaecat quia nobis', '2024-06-26 14:24:41', '2024-06-26 14:24:41'),
(26, 'Qui inventore nemo q', 'post-photos/dcu3SYdCQrOcJDULdzcl0gg2xly2pMYEfKSszChq.webp', 'Dolore aut et labore', '2024-06-26 14:37:31', '2024-06-26 14:37:31'),
(27, 'Facere ut quasi nisi', 'post-photos/0fmQIQs8TQhT7oJYDRDFzZ6QBm3KtVPKaSQfiKJf.jpg', 'Similique ea magnam', '2024-06-26 14:38:13', '2024-06-26 14:38:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
