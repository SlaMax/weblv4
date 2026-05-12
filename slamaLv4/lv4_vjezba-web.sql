-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 12:18 PM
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
-- Database: `lv4_vjezba-web`
--

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `naslov` varchar(255) NOT NULL,
  `godina` int(11) NOT NULL,
  `zanr` varchar(100) DEFAULT NULL,
  `trajanje` int(11) DEFAULT NULL,
  `drzava` varchar(100) DEFAULT NULL,
  `ocjena` decimal(3,1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `naslov`, `godina`, `zanr`, `trajanje`, `drzava`, `ocjena`) VALUES
(1, 'Bugs Bunny\'s Third Movie', 1982, 'Animacija', 76, 'SAD', 7.7),
(2, 'Diner', 1982, 'Komedija', 95, 'SAD', 7.0),
(3, 'Some Like It Hot', 1959, 'Komedija', 120, 'SAD', 9.1);

-- --------------------------------------------------------

--
-- Table structure for table `ocjene_slika`
--

CREATE TABLE `ocjene_slika` (
  `id` int(11) NOT NULL,
  `korisnik_id` int(11) NOT NULL,
  `slika_id` varchar(50) DEFAULT NULL,
  `ocjena` int(11) NOT NULL CHECK (`ocjena` between 1 and 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ocjene_slika`
--

INSERT INTO `ocjene_slika` (`id`, `korisnik_id`, `slika_id`, `ocjena`) VALUES
(1, 1, '0', 4),
(2, 1, 'p2', 5),
(3, 1, 'p1', 4),
(4, 1, 'p3', 4),
(5, 1, 'p4', 2),
(6, 2, 'p4', 5),
(7, 2, 'p3', 1),
(8, 2, 'p2', 3),
(9, 2, 'p1', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'robi', '$2y$10$wG9oGFxaxSMkeQH57mzmTO98Y5m.RvUoB24zTWQyBejNUfDpREJQq', 'user'),
(2, 'pero', '$2y$10$j2ZKomKgdQNGt6Br0TTYF.5Jn.zCpTlZwby5yiJYaR4WZhIgYt4Kq', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `zeljeni_filmovi`
--

CREATE TABLE `zeljeni_filmovi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `datum_dodavanja` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zeljeni_filmovi`
--

INSERT INTO `zeljeni_filmovi` (`id`, `user_id`, `movie_id`, `datum_dodavanja`) VALUES
(1, 1, 1, '2026-05-12 09:44:10'),
(2, 1, 2, '2026-05-12 09:44:14'),
(3, 1, 1, '2026-05-12 09:44:20'),
(4, 2, 1, '2026-05-12 10:00:58'),
(5, 2, 2, '2026-05-12 10:01:01'),
(6, 2, 3, '2026-05-12 10:01:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ocjene_slika`
--
ALTER TABLE `ocjene_slika`
  ADD PRIMARY KEY (`id`),
  ADD KEY `korisnik_id` (`korisnik_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ocjene_slika`
--
ALTER TABLE `ocjene_slika`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ocjene_slika`
--
ALTER TABLE `ocjene_slika`
  ADD CONSTRAINT `ocjene_slika_ibfk_1` FOREIGN KEY (`korisnik_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  ADD CONSTRAINT `zeljeni_filmovi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `zeljeni_filmovi_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
